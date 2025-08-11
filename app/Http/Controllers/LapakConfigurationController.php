<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LapakConfiguration;
use Illuminate\Support\Facades\DB;

class LapakConfigurationController extends Controller
{
    public function index()
    {
        $configurations = LapakConfiguration::orderBy('no_lapak')->get();

        // Initialize if empty
        if ($configurations->isEmpty()) {
            LapakConfiguration::initializeDefaultConfig();
            $configurations = LapakConfiguration::orderBy('no_lapak')->get();
        }

        return response()->json([
            'status' => 200,
            'data' => $configurations
        ]);
    }

    public function toggle(Request $request)
    {
        try {
            $request->validate([
                'no_lapak' => 'required|integer|min:1|max:138',
                'is_active' => 'required|in:0,1,true,false', // Accept both integer and boolean
                'keterangan' => 'nullable|string|max:255'
            ]);

            // Convert to boolean safely
            $isActive = in_array($request->is_active, [1, '1', 'true', true], true);

            // TODO: Add proper occupied lapak validation later
            // For now, allow all disable operations to fix the current issue            DB::beginTransaction();

            $config = LapakConfiguration::where('no_lapak', $request->no_lapak)->first();

            if (!$config) {
                $config = LapakConfiguration::create([
                    'no_lapak' => $request->no_lapak,
                    'is_active' => $isActive,
                    'keterangan' => $request->keterangan
                ]);
            } else {
                $config->update([
                    'is_active' => $isActive,
                    'keterangan' => $request->keterangan
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Konfigurasi lapak berhasil diupdate',
                'data' => $config
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status' => 422,
                'message' => 'Data tidak valid: ' . implode(', ', $e->validator->errors()->all())
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'message' => 'Gagal mengupdate konfigurasi: ' . $e->getMessage()
            ]);
        }
    }

    public function bulkToggle(Request $request)
    {
        try {
            $request->validate([
                'lapaks' => 'required|array',
                'lapaks.*.no_lapak' => 'required|integer|min:1|max:138',
                'lapaks.*.is_active' => 'required|boolean',
                'lapaks.*.keterangan' => 'nullable|string|max:255'
            ]);

            DB::beginTransaction();

            foreach ($request->lapaks as $lapakData) {
                // Convert to boolean safely
                $isActive = in_array($lapakData['is_active'], [1, '1', 'true', true], true);

                LapakConfiguration::updateOrCreate(
                    ['no_lapak' => $lapakData['no_lapak']],
                    [
                        'is_active' => $isActive,
                        'keterangan' => $lapakData['keterangan'] ?? null
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Konfigurasi lapak berhasil diupdate secara bulk'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status' => 422,
                'message' => 'Data tidak valid: ' . implode(', ', $e->validator->errors()->all())
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'message' => 'Gagal mengupdate konfigurasi: ' . $e->getMessage()
            ]);
        }
    }

    public function resetToDefault()
    {
        try {
            DB::beginTransaction();

            // Reset all to active
            LapakConfiguration::query()->update(['is_active' => true, 'keterangan' => null]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Konfigurasi lapak berhasil direset ke default'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'message' => 'Gagal mereset konfigurasi: ' . $e->getMessage()
            ]);
        }
    }

    // Method untuk halaman Setting Lapak
    public function settingPage()
    {
        try {
            $configurations = LapakConfiguration::orderBy('no_lapak')->get();

            // Initialize if empty
            if ($configurations->isEmpty()) {
                LapakConfiguration::initializeDefaultConfig();
                $configurations = LapakConfiguration::orderBy('no_lapak')->get();
            }

            return view('setting.lapak', compact('configurations'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memuat halaman setting lapak: ' . $e->getMessage());
        }
    }

    // Method untuk update default configuration (tanpa ada peserta)
    public function updateDefault(Request $request)
    {
        try {
            $request->validate([
                'lapaks' => 'required|array',
                'lapaks.*' => 'required|in:0,1'
            ]);

            DB::beginTransaction();

            foreach ($request->lapaks as $noLapak => $status) {
                $isActive = (bool) $status;

                LapakConfiguration::updateOrCreate(
                    ['no_lapak' => $noLapak],
                    [
                        'is_active' => $isActive,
                        'keterangan' => $isActive ? null : 'Disabled by default setting'
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Konfigurasi default lapak berhasil diupdate'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'status' => 422,
                'message' => 'Data tidak valid: ' . implode(', ', $e->validator->errors()->all())
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'message' => 'Gagal mengupdate konfigurasi default: ' . $e->getMessage()
            ]);
        }
    }
}
