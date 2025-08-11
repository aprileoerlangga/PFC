<?php

namespace App\Http\Controllers;

use App\Events\LapakSent;
use App\Models\Event;
use App\Models\Lapak;
use App\Models\LapakConfiguration;
use App\Models\Member;
use App\Models\Pendaftaran;
use App\Models\StrikeList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LapakController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            // Handle edit tanpa peserta request
            if ($request->has('tanpa_peserta') && $request->tanpa_peserta && $request->has('member_id')) {
                return $this->updateTanpaPesertaMember($request);
            }

            if ($request->tipe == 1) { // individu
                $lapakModel = Lapak::where('id_pendaftaran_perlombaan', $request->id_pendaftaran)
                    ->first();
                $lapakModel->no_lapak = $request->no_lapak;
                $lapakModel->tanggal_undian = date('Y-m-d H:i:s');
                $lapakModel->save();
            } else {
                $lapak = $request->no_lapak;

                foreach ($lapak as $key => $value) {
                    $lapakModel = Lapak::where('id_penentuan_lapak', $value['id'])
                        ->first();
                    $lapakModel->no_lapak = $value['no_lapak'];
                    $lapakModel->tanggal_undian = date('Y-m-d H:i:s');
                    $lapakModel->save();
                }
            }

            event(new LapakSent('Lapak'));

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Berhasil',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Update tanpa peserta member - preserving strike list
     */
    private function updateTanpaPesertaMember(Request $request)
    {
        try {
            $lapakId = $request->lapak_id;
            $memberId = $request->member_id;

            Log::info('updateTanpaPesertaMember called:', [
                'lapak_id' => $lapakId,
                'member_id' => $memberId
            ]);

            // Find lapak
            $lapakModel = Lapak::where('id_penentuan_lapak', $lapakId)
                ->with('getPendaftarans')
                ->first();

            if (!$lapakModel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lapak tidak ditemukan',
                ]);
            }

            // Check if member exists
            $member = Member::where('id_member', $memberId)->first();
            if (!$member) {
                return response()->json([
                    'success' => false,
                    'message' => 'Member tidak ditemukan',
                ]);
            }

            // Get pendaftaran data
            $pendaftaran = $lapakModel->getPendaftarans;
            if (!$pendaftaran) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data pendaftaran tidak ditemukan',
                ]);
            }

            $oldMemberId = $pendaftaran->id_member;

            // Check if new member is already registered in this event
            if ($oldMemberId !== $memberId) {
                $existingRegistration = Pendaftaran::where('id_perlombaan', $pendaftaran->id_perlombaan)
                    ->where('id_member', $memberId)
                    ->where('id_pendaftaran_perlombaan', '!=', $pendaftaran->id_pendaftaran_perlombaan)
                    ->first();

                if ($existingRegistration) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Member ini sudah terdaftar di event yang sama',
                    ]);
                }
            }

            // PERBAIKAN: Migrate strike list to preserve data
            if ($oldMemberId !== $memberId) {
                // Migrate all strike list from old member to new member for this event
                $migratedCount = StrikeList::where('id_member', $oldMemberId)
                    ->where('id_perlombaan', $pendaftaran->id_perlombaan)
                    ->update(['id_member' => $memberId]);

                Log::info('Migrated strike list:', [
                    'count' => $migratedCount,
                    'from' => $oldMemberId,
                    'to' => $memberId,
                    'event' => $pendaftaran->id_perlombaan
                ]);
            }

            // Update pendaftaran with new member
            $pendaftaran->id_member = $memberId;
            $pendaftaran->save();

            // Update lapak status to normal if member has complete data
            $shouldConvertToNormal = (
                $member->nama_member &&
                $member->nama_member !== 'Peserta Tanpa Data' &&
                !empty($member->no_telpon) &&
                $member->no_telpon !== '0'
            );

            if ($shouldConvertToNormal) {
                $lapakModel->status_lapak = Lapak::STATUS_LAPAK['vip'];
            }
            $lapakModel->save();

            // Clean up old temp member if applicable
            if ($oldMemberId !== $memberId) {
                $this->cleanupTempMember($oldMemberId, $pendaftaran->id_pendaftaran_perlombaan);
            }

            event(new LapakSent('Lapak'));
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data peserta berhasil diperbarui' . ($shouldConvertToNormal ? ' dan status diubah ke normal' : ''),
                'data' => [
                    'converted_to_normal' => $shouldConvertToNormal,
                    'member_name' => $member->nama_member
                ]
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('updateTanpaPesertaMember error:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Clean up temporary member if safe to delete
     */
    private function cleanupTempMember($memberId, $excludePendaftaranId)
    {
        try {
            $tempMember = Member::withTrashed()->where('id_member', $memberId)->first();
            
            if (!$tempMember) {
                return;
            }

            // Check if this is a temp member
            $isTempMember = (
                strpos($tempMember->id_member, 'TEMP_') === 0 ||
                strpos($tempMember->id_member, 'TP_') === 0 ||
                $tempMember->nama_member === 'Peserta Tanpa Data' ||
                (isset($tempMember->jenis_member) && $tempMember->jenis_member == Member::JENIS_MEMBER['kusus'])
            );

            if (!$isTempMember) {
                Log::info('Not deleting member - not identified as temp member:', $memberId);
                return;
            }

            // Check for other dependencies
            $otherPendaftarans = Pendaftaran::where('id_member', $memberId)
                ->where('id_pendaftaran_perlombaan', '!=', $excludePendaftaranId)
                ->exists();

            $hasStrikeList = StrikeList::where('id_member', $memberId)->exists();

            if (!$otherPendaftarans && !$hasStrikeList) {
                $tempMember->forceDelete();
                Log::info('Successfully deleted temp member:', $memberId);
            } else {
                Log::info('Cannot delete temp member - has dependencies:', [
                    'member_id' => $memberId,
                    'other_pendaftarans' => $otherPendaftarans,
                    'has_strike_list' => $hasStrikeList
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error cleaning up temp member: ' . $e->getMessage());
        }
    }

    public function denahLapak(Request $request, string $id)
    {
        $user = auth()->user();
        $isAdmin = $user && ($user->email === 'admin@example.com' || $user->username === 'admin');        // Use dynamic configuration instead of static array
        // dd($user->hasRole('admin'), $isAdmin); // Debugging line to check user roles
        $notRandomLapak = Lapak::getNotRandomLapaks();

        // Initialize configuration if empty
        if (LapakConfiguration::count() === 0) {
            LapakConfiguration::initializeDefaultConfig();
        }

        // Get lapak configurations for sidebar
        $lapakConfigurations = LapakConfiguration::orderBy('no_lapak')->get();

        $eventModel = Event::where('id_perlombaan', $id)
            ->with('getJenisLomba', 'getPetugasPFC')
            ->with(['getPendaftarans' => function ($query) {
                $query->with(['getMember' => function ($query) {
                    $query->withTrashed();
                }])->with('getLisNoLapak', function ($query) {
                    $query->with('getStrikeList');
                });
            }])->first();

        $pusher_app_key = env('PUSHER_APP_KEY');

        if ($request->ajax()) {
            return response()->json([
                'status' => 200,
                'message' => 'Berhasil',
                'data' => $eventModel,
                'lapakConfigurations' => $lapakConfigurations
            ]);
        }

        return view('denah.denah', compact('id', 'eventModel', 'pusher_app_key', 'isAdmin', 'notRandomLapak', 'lapakConfigurations'));
    }

    public function random(Request $request)
    {
        // Handle tanpa peserta random request
        if ($request->has('action') && $request->action === 'get_random_numbers') {
            return $this->randomTanpaPeserta($request);
        }

        // Handle tanpa peserta random request with different action name
        if ($request->has('action') && $request->action === 'random_tanpa_peserta') {
            return $this->randomTanpaPeserta($request);
        }

        DB::beginTransaction();
        try {

            $randomNumber = 0;
            $min = 1;
            $max = Lapak::JUMLAH_LAPAK;
            $hasil = [];

            // Use dynamic configuration instead of static array
            $notRandomLapak = Lapak::getNotRandomLapaks();

            $id_pendaftaran = Pendaftaran::where('id_perlombaan', $request->id_event)
                ->pluck('id_pendaftaran_perlombaan');

            $exclude = Lapak::whereIn('id_pendaftaran_perlombaan', $id_pendaftaran)
                ->where('no_lapak', '!=', null)
                ->pluck('no_lapak')->toArray();

            $exclude = array_merge($notRandomLapak, $exclude);

            if (!is_null($request->noLapak)) {
                foreach ($request->noLapak as $value) {
                    $value = explode(', ', $value);
                    foreach ($value as $val) {
                        array_push($exclude, (int) $val);
                    }
                }
            }

            if ($request->tipe_pendaftaran == Pendaftaran::TIPE_PENDAFTARAN['Individu']) {
                do {
                    $randomNumber = random_int($min, $max);
                } while (in_array($randomNumber, $exclude));
                $randomNumber;
            } else {
                $loop = 0;
                do {
                    $hasil = $this->randomTim($request, $exclude);

                    // Check if result is an error response (when lapaks are not available)
                    if ($hasil instanceof \Illuminate\Http\JsonResponse) {
                        $randomNumber = 0;
                        break;
                    }

                    if (empty($hasil)) {
                        $hasil = [];
                        break;
                    }
                    $loop++;
                } while (empty($hasil) && $loop < 20);

                if (!empty($hasil) && is_array($hasil)) {
                    $randomNumber = $hasil[array_rand($hasil)];
                } else {
                    $randomNumber = 0;
                }
            }

            DB::commit();
            if ($randomNumber == 0) {
                // Calculate available lapaks for better error message
                $totalAvailableLapaks = Lapak::JUMLAH_LAPAK - count($exclude);

                if ($request->tipe_pendaftaran == Pendaftaran::TIPE_PENDAFTARAN['Individu']) {
                    $message = $totalAvailableLapaks > 0 ? 'Lapak tidak tersedia' : 'Semua lapak telah terisi atau dinonaktifkan';
                } else {
                    $requiredLapaks = $request->jumlah_anggota ?? 1;

                    // For team registration, get actual available lapak numbers
                    $availableLapakNumbers = [];
                    for ($i = 1; $i <= Lapak::JUMLAH_LAPAK; $i++) {
                        if (!in_array($i, $exclude)) {
                            $availableLapakNumbers[] = $i;
                        }
                    }

                    if (count($availableLapakNumbers) < $requiredLapaks) {
                        $message = "Lapak tidak mencukupi. Diperlukan {$requiredLapaks} lapak berurutan, tersedia " . count($availableLapakNumbers) . " lapak";
                    } else {
                        // Check if we can find consecutive sequences
                        $hasConsecutive = false;
                        sort($availableLapakNumbers);

                        for ($i = 0; $i <= (count($availableLapakNumbers) - $requiredLapaks); $i++) {
                            $sequence = array_slice($availableLapakNumbers, $i, $requiredLapaks);
                            $isConsecutive = true;

                            for ($j = 1; $j < count($sequence); $j++) {
                                if ($sequence[$j] - $sequence[$j - 1] !== 1) {
                                    $isConsecutive = false;
                                    break;
                                }
                            }

                            if ($isConsecutive) {
                                $hasConsecutive = true;
                                break;
                            }
                        }

                        if (!$hasConsecutive) {
                            $message = "Tidak dapat menemukan {$requiredLapaks} lapak berurutan yang tersedia. Lapak tersedia: " . implode(', ', $availableLapakNumbers);
                        } else {
                            $message = "Tidak dapat menemukan {$requiredLapaks} lapak berurutan yang valid (menghindari batas zona)";
                        }
                    }
                }

                return response()->json([
                    'status' => 400,
                    'message' => $message,
                ]);
            } else {
                return response()->json([
                    'status' => 200,
                    'message' => 'Berhasil',
                    'data' => $randomNumber
                ]);
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    private function randomTim($request, $exclude)
    {
        $min = 1;
        $max = Lapak::JUMLAH_LAPAK;
        $jumlah_anggota = 0;
        $hasil = [];
        $array = [];

        if ($request->jumlah_anggota > 52) {
            return []; // Return empty array instead of JSON response
        }

        $jumlah_anggota = $request->jumlah_anggota;

        // Build array of available lapaks
        for ($i = $min; $i <= $max; $i++) {
            if (!in_array($i, $exclude)) {
                $array[] = $i;
            }
        }

        // If not enough available lapaks, return empty array
        if (count($array) < $jumlah_anggota) {
            return [];
        }

        sort($array);

        // Find consecutive sequences
        for ($i = 0; $i <= (count($array) - $jumlah_anggota); $i++) {
            $urutan = array_slice($array, $i, $jumlah_anggota);
            $berurutan = true;

            // Check if numbers are consecutive
            for ($j = 1; $j < count($urutan); $j++) {
                if ($urutan[$j] - $urutan[$j - 1] !== 1) {
                    $berurutan = false;
                    break;
                }
            }

            if ($berurutan) {
                $kombinasi = array_slice($array, $i, $jumlah_anggota);
                // Check for forbidden adjacent combinations (zone boundaries)
                if (!(in_array(23, $kombinasi) && in_array(24, $kombinasi)) &&
                    !(in_array(90, $kombinasi) && in_array(91, $kombinasi)) &&
                    !(in_array(107, $kombinasi) && in_array(108, $kombinasi)) &&
                    !(in_array(62, $kombinasi) && in_array(63, $kombinasi))) {
                    $hasil[] = $kombinasi;
                }
            }
        }

        return $hasil;
    }

    /**
     * Debug helper method to analyze available lapaks for troubleshooting
     */
    private function debugAvailableLapaks($eventId, $requiredCount = 2)
    {
        // Get disabled lapaks from configuration
        $notRandomLapak = Lapak::getNotRandomLapaks();

        // Get occupied lapaks in this event
        $id_pendaftaran = Pendaftaran::where('id_perlombaan', $eventId)
            ->pluck('id_pendaftaran_perlombaan');

        $occupiedLapaks = Lapak::whereIn('id_pendaftaran_perlombaan', $id_pendaftaran)
            ->where('no_lapak', '!=', null)
            ->pluck('no_lapak')->toArray();

        $exclude = array_merge($notRandomLapak, $occupiedLapaks);

        // Get available lapaks
        $availableLapaks = [];
        for ($i = 1; $i <= Lapak::JUMLAH_LAPAK; $i++) {
            if (!in_array($i, $exclude)) {
                $availableLapaks[] = $i;
            }
        }

        sort($availableLapaks);

        // Find consecutive sequences
        $consecutiveSequences = [];
        for ($i = 0; $i <= (count($availableLapaks) - $requiredCount); $i++) {
            $sequence = array_slice($availableLapaks, $i, $requiredCount);
            $isConsecutive = true;

            for ($j = 1; $j < count($sequence); $j++) {
                if ($sequence[$j] - $sequence[$j - 1] !== 1) {
                    $isConsecutive = false;
                    break;
                }
            }

            if ($isConsecutive) {
                // Check zone boundaries
                if (!(in_array(23, $sequence) && in_array(24, $sequence)) &&
                    !(in_array(90, $sequence) && in_array(91, $sequence)) &&
                    !(in_array(107, $sequence) && in_array(108, $sequence)) &&
                    !(in_array(62, $sequence) && in_array(63, $sequence))) {
                    $consecutiveSequences[] = $sequence;
                }
            }
        }

        return [
            'disabled_lapaks' => $notRandomLapak,
            'occupied_lapaks' => $occupiedLapaks,
            'total_excluded' => $exclude,
            'available_lapaks' => $availableLapaks,
            'available_count' => count($availableLapaks),
            'consecutive_sequences' => $consecutiveSequences,
            'valid_sequences_count' => count($consecutiveSequences)
        ];
    }

    /**
     * Debug endpoint to check lapak availability for an event
     */
    public function debugLapaks($eventId)
    {
        $debug = $this->debugAvailableLapaks($eventId, 2);
        return response()->json($debug);
    }

    /**
     * Random lapak for registration without participants
     */
    public function randomTanpaPeserta(Request $request)
    {
        try {
            $eventId = $request->id_event;
            $jumlahAnggota = $request->jumlah_anggota;

            // Enhanced logging for debugging
            Log::info('randomTanpaPeserta called with:', [
                'event_id' => $eventId,
                'jumlah_anggota' => $jumlahAnggota,
                'all_request_data' => $request->all()
            ]);

            if (empty($eventId) || empty($jumlahAnggota)) {
                Log::warning('randomTanpaPeserta: Missing parameters', [
                    'event_id_empty' => empty($eventId),
                    'jumlah_anggota_empty' => empty($jumlahAnggota)
                ]);
                return response()->json([
                    'status' => 400,
                    'message' => 'Parameter tidak lengkap - ID Event dan Jumlah Anggota harus diisi',
                ]);
            }

            // Cast to integer to ensure proper type
            $jumlahAnggota = (int) $jumlahAnggota;
            if ($jumlahAnggota <= 0) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Jumlah anggota harus lebih dari 0',
                ]);
            }

            // Get available lapaks with enhanced error handling
            try {
                $notRandomLapak = Lapak::getNotRandomLapaks();
                Log::info('Not random lapaks:', ['count' => count($notRandomLapak), 'lapaks' => $notRandomLapak]);
            } catch (\Exception $e) {
                Log::error('Error getting not random lapaks: ' . $e->getMessage());
                // Fallback to static array if LapakConfiguration fails
                $notRandomLapak = Lapak::NOT_LAPAK_RANDOM;
            }

            $id_pendaftaran = Pendaftaran::where('id_perlombaan', $eventId)
                ->pluck('id_pendaftaran_perlombaan');

            $exclude = Lapak::whereIn('id_pendaftaran_perlombaan', $id_pendaftaran)
                ->where('no_lapak', '!=', null)
                ->pluck('no_lapak')->toArray();

            $exclude = array_merge($notRandomLapak, $exclude);
            
            Log::info('Excluded lapaks:', ['count' => count($exclude), 'lapaks' => $exclude]);

            // Get available lapak numbers
            $availableLapaks = [];
            for ($i = 1; $i <= Lapak::JUMLAH_LAPAK; $i++) {
                if (!in_array($i, $exclude)) {
                    $availableLapaks[] = $i;
                }
            }

            Log::info('Available lapaks:', ['count' => count($availableLapaks), 'first_10' => array_slice($availableLapaks, 0, 10)]);

            if (count($availableLapaks) < $jumlahAnggota) {
                return response()->json([
                    'status' => 400,
                    'message' => "Lapak tidak mencukupi. Diperlukan {$jumlahAnggota} lapak, tersedia " . count($availableLapaks) . " lapak",
                    'debug_info' => [
                        'available_count' => count($availableLapaks),
                        'required_count' => $jumlahAnggota,
                        'excluded_count' => count($exclude)
                    ]
                ]);
            }

            // For individual registration (1 person), just pick random available lapak
            if ($jumlahAnggota == 1) {
                $selectedLapak = $availableLapaks[array_rand($availableLapaks)];
                return response()->json([
                    'status' => 200,
                    'message' => 'Berhasil mendapatkan nomor lapak',
                    'data' => [$selectedLapak],
                    'lapak_numbers' => [$selectedLapak]
                ]);
            }

            // For team registration, find consecutive sequences
            sort($availableLapaks);
            $validSequences = [];

            for ($i = 0; $i <= (count($availableLapaks) - $jumlahAnggota); $i++) {
                $sequence = array_slice($availableLapaks, $i, $jumlahAnggota);
                $isConsecutive = true;

                for ($j = 1; $j < count($sequence); $j++) {
                    if ($sequence[$j] - $sequence[$j - 1] !== 1) {
                        $isConsecutive = false;
                        break;
                    }
                }

                if ($isConsecutive) {
                    // Check zone boundaries (avoid crossing zone limits)
                    $crossesBoundary = (
                        (in_array(23, $sequence) && in_array(24, $sequence)) ||
                        (in_array(90, $sequence) && in_array(91, $sequence)) ||
                        (in_array(107, $sequence) && in_array(108, $sequence)) ||
                        (in_array(62, $sequence) && in_array(63, $sequence))
                    );

                    if (!$crossesBoundary) {
                        $validSequences[] = $sequence;
                    }
                }
            }

            Log::info('Valid sequences found:', ['count' => count($validSequences)]);

            if (empty($validSequences)) {
                return response()->json([
                    'status' => 400,
                    'message' => "Tidak dapat menemukan {$jumlahAnggota} lapak berurutan yang valid. Coba dengan jumlah anggota yang lebih sedikit.",
                    'debug_info' => [
                        'available_lapaks_count' => count($availableLapaks),
                        'required_consecutive' => $jumlahAnggota
                    ]
                ]);
            }

            // Select random sequence
            $selectedSequence = $validSequences[array_rand($validSequences)];
            sort($selectedSequence);

            Log::info('Selected lapak sequence:', ['sequence' => $selectedSequence]);

            return response()->json([
                'status' => 200,
                'message' => 'Berhasil mendapatkan nomor lapak',
                'data' => $selectedSequence,
                'lapak_numbers' => $selectedSequence
            ]);

        } catch (\Throwable $e) {
            Log::error('randomTanpaPeserta error:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => 400,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'debug_info' => [
                    'line' => $e->getLine(),
                    'file' => basename($e->getFile())
                ]
            ]);
        }
    }

    /**
     * Store lapak registration without participants
     */
    public function storeTanpaPeserta(Request $request)
    {
        DB::beginTransaction();
        try {
            $eventId = $request->id_event;
            $lapakNumbers = $request->lapak_numbers;
            $namaPeserta = $request->nama_peserta; // Ambil nama saat simpan, bukan saat random

            if (empty($eventId) || empty($lapakNumbers)) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Parameter tidak lengkap',
                ]);
            }

            // Create temporary member for tanpa peserta
            $tempMemberId = 'TP_' . time() . '_' . rand(1000, 9999);
            $memberModel = new Member();
            $memberModel->id_member = $tempMemberId;
            $memberModel->nama_member = !empty($namaPeserta) ? $namaPeserta : 'Peserta Tanpa Data';
            $memberModel->no_telpon = '0';
            $memberModel->jenis_member = Member::JENIS_MEMBER['kusus'];
            $memberModel->status = Member::STATUS_MEMBER['aktif'];
            $memberModel->tanggal_input = date('Y-m-d H:i:s');
            $memberModel->save();

            // Create pendaftaran
            $pendaftaranModel = new Pendaftaran();
            $pendaftaranModel->id_perlombaan = $eventId;
            $pendaftaranModel->id_member = $tempMemberId;
            $pendaftaranModel->tipe = count($lapakNumbers) > 1 ? 2 : 1; // Tim jika lebih dari 1 lapak
            $pendaftaranModel->jumlah_stik_pancing = count($lapakNumbers);
            $pendaftaranModel->jumlah_kelompok = count($lapakNumbers) > 1 ? 1 : 0;
            $pendaftaranModel->status_pendaftaran = 1;
            $pendaftaranModel->tanggal_pendaftaran = date('Y-m-d H:i:s');
            $pendaftaranModel->no_pendaftaran = 'TP-' . time();
            $pendaftaranModel->save();

            // Create lapak entries
            foreach ($lapakNumbers as $index => $lapakNumber) {
                $lapakModel = new Lapak();
                $lapakModel->id_pendaftaran_perlombaan = $pendaftaranModel->id_pendaftaran_perlombaan;
                $lapakModel->no_lapak = $lapakNumber;
                $lapakModel->no_kelompok = count($lapakNumbers) > 1 ? 1 : 0;
                $lapakModel->status_lapak = Lapak::STATUS_LAPAK['tanpa_peserta'];
                $lapakModel->tanggal_undian = date('Y-m-d H:i:s');
                $lapakModel->save();
            }

            // Trigger realtime event untuk update tabel
            event(new LapakSent('Lapak'));

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Berhasil menyimpan pendaftaran tanpa peserta',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }


    /**
     * Edit participants for lapak without participants
     */
    public function editParticipants(Request $request)
    {
        try {
            $idLapak = $request->id_lapak;
            $lapakModel = Lapak::where('id_penentuan_lapak', $idLapak)
                ->with(['getPendaftarans.getMember'])
                ->first();

            if (!$lapakModel) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Lapak tidak ditemukan',
                ]);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Data lapak ditemukan',
                'data' => $lapakModel
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Update participants for lapak
     */
    public function updateParticipants(Request $request)
    {
        DB::beginTransaction();
        try {
            $idLapak = $request->id_lapak;
            $idMember = $request->id_member;

            // Check if member exists
            $member = Member::where('id_member', $idMember)
                ->orWhere('no_telpon', $idMember)
                ->orWhere('nama_member', 'ilike', "%{$idMember}%")
                ->first();

            if (!$member) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Member tidak ditemukan',
                ]);
            }

            // Get lapak data
            $lapakModel = Lapak::where('id_penentuan_lapak', $idLapak)
                ->with('getPendaftarans')
                ->first();

            if (!$lapakModel) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Lapak tidak ditemukan',
                ]);
            }

            // Check if member is already registered in this event
            $existingRegistration = Pendaftaran::where('id_perlombaan', $lapakModel->getPendaftarans->id_perlombaan)
                ->where('id_member', $member->id_member)
                ->where('id_pendaftaran_perlombaan', '!=', $lapakModel->id_pendaftaran_perlombaan)
                ->first();

            if ($existingRegistration) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Member sudah terdaftar di event ini',
                ]);
            }

            // Update registration with new member
            $pendaftaran = $lapakModel->getPendaftarans;
            $pendaftaran->id_member = $member->id_member;
            $pendaftaran->save();

            // Update lapak status
            $lapakModel->status_lapak = Lapak::STATUS_LAPAK['vip']; // Normal status after adding participant
            $lapakModel->save();

            event(new LapakSent('Lapak'));
            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Berhasil menambahkan peserta ke lapak',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Get random lapak numbers for tanpa peserta
     */
    public function getRandomLapakNumbers(Request $request)
    {
        // Handle both POST and GET requests for compatibility
        if ($request->isMethod('post')) {
            $action = $request->action;

            if ($action === 'get_random_numbers') {
                return $this->randomTanpaPeserta($request);
            }
        }

        // Default response if no valid action
        return response()->json([
            'status' => 400,
            'message' => 'Invalid request',
        ]);
    }

    /**
     * Get available lapak numbers for manual selection
     */

}
