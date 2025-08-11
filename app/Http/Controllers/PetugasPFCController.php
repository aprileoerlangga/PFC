<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasPFCController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $list_petugas = Member::where('jenis_member', Member::JENIS_MEMBER['petugas']);

            if ($request->ajax()) {

                $columns = array('created_at', 'id_member', 'nama_member', 'no_telpon', 'tanggal_input', 'status');
                $totalData = $list_petugas->count();
                $totalFiltered = $totalData;

                $limit = $request->input('length');
                $start = $request->input('start');

                $order = $columns[$request->input('order.0.column') ?? 0];
                $dir = ($order == 'created_at') ? 'desc' : ($request->input('order.0.dir') ?? 'asc');

                if (!empty($request->input('search.value'))) {
                    $search = $request->input('search.value');
                    $list_petugas = $list_petugas->where('id_member', 'ilike', "%{$search}%")
                        ->orWhere(function ($query) use ($search) {
                            $query->where('nama_member', 'ilike', "%{$search}%");
                            $query->where('jenis_member', Member::JENIS_MEMBER['petugas']);
                        })
                        ->orWhere(function ($query) use ($search) {
                            $query->where('no_telpon', 'ilike', "%{$search}%");
                            $query->where('jenis_member', Member::JENIS_MEMBER['petugas']);
                        })
                        ->orWhere(function ($query) use ($search) {

                            if ($search == 'aktif') {
                                $query->where('status', 1);
                                $query->where('jenis_member', Member::JENIS_MEMBER['petugas']);
                            }

                            if ($search == 'tidak aktif') {
                                $query->where('status', 2);
                                $query->where('jenis_member', Member::JENIS_MEMBER['petugas']);
                            }
                        });

                    $totalFiltered = $list_petugas->count();
                }

                $list_petugas = $list_petugas->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();

                foreach ($list_petugas as $key => $petugas) {

                    $isEvent = Event::where('status_live', Event::STATUS_CODE_LIVE)
                        ->whereDate('tanggal_mulai', '=', date('Y-m-d'))
                        ->where('start_at', '!=', null)
                        ->where('id_petugas_pfc', $petugas->id_member)
                        ->count();

                    $eventBerlangsung = false;
                    if ($isEvent > 0) {
                        $eventBerlangsung = true;
                    }

                    $htmlAksi = '
                            <div class="d-flex">
                                <button data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"
                                    class="btn btn-primary btn-sm btn-edit-petugas mx-1"
                                    data-petugas="' . $this->convertData($petugas) . '">
                                    <span class="fa-fw select-all fas"></span>
                                </button>
                                <button data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus"
                                    class="btn btn-danger btn-sm btn-hapus-petugas"
                                    data-event-berlangsung="' . $eventBerlangsung . '"
                                    data-id="' . $petugas->id_member . '">
                                    <span class="fa-fw select-all fas"></span>
                                </button>
                            </div>
                        ';

                    $htmlStatus = '
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="status_petugas"
                                    data-petugas="' . $this->convertData($petugas) . '" name="status_petugas"
                                    ' . ($petugas->status == 1 ? "checked" : "") . '>
                                <label class="form-check-label text-label-status"
                                    for="flexSwitchCheckDefault">' . ($petugas->status == 1 ? "Aktif" : "Tidak Aktif") . '</label>
                            </div>
                        ';

                    $tanggal_input = Carbon::parse($petugas->tanggal_input)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('d M Y');

                    $petugas['row'] = [
                        'aksi' => $htmlAksi,
                        'status' => $htmlStatus,
                        'tanggal_input' => $tanggal_input,
                    ];
                }

                $json_data = array(
                    "draw"            => intval($request->input('draw')),
                    "recordsTotal"    => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data"            => $list_petugas
                );

                return response()->json($json_data);
            }

            return view('member.petugas.index', compact('list_petugas'));
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        DB::beginTransaction();
        try {
            // cek no telepon
            $member = Member::where('no_telpon', $request->no_telpon)->first();
            if ($member) {
                return response()->json([
                    'status' => 400,
                    'message' => 'No Telepon sudah terdaftar',
                ]);
            }
            $memberModel = new Member();
            $memberModel->id_member = $request->id_petugas;
            $memberModel->nama_member = $request->nama_petugas;
            $memberModel->no_telpon = $request->no_telpon;
            $memberModel->jenis_member = Member::JENIS_MEMBER['petugas'];
            $memberModel->status = Member::STATUS_MEMBER['aktif'];
            $memberModel->tanggal_input = $request->tanggal_input . ' ' . date(' H:i:s');
            $memberModel->save();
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
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $member = Member::where('no_telpon', $request->no_telpon)
                ->where('id_member', '!=', $request->id_petugas)
                ->first();
            if ($member) {
                return response()->json([
                    'status' => 400,
                    'message' => 'No Telepon sudah digunakan',
                ]);
            }

            $memberModel = Member::where('id_member', $request->id_petugas)->first();
            $memberModel->nama_member = $request->nama_petugas;
            $memberModel->no_telpon = $request->no_telpon;
            $memberModel->tanggal_input = $request->tanggal_input . ' ' . date(' H:i:s');
            $memberModel->save();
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
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {

            /**
             * Kondisi Hapus Petugas
             * Hapus Petugas secara Soft Delete dimana Petugas sudah terdaftar di berbagai Event.
             * Hapus Petugas secara Hard Delete dimana Petugas tidak terdaftar di berbagai Event.
             * 
             */

            $petugas = Member::where('id_member', $request->id_petugas)->first();

            if ($petugas->getPendaftarans->count() > 0) {
                $petugas->delete();
            } else {
                $petugas->forceDelete();
            }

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

    public function updateStatus(Request $request)
    {
        DB::beginTransaction();
        try {
            $member = Member::where('id_member', $request->id_petugas)
                ->first();
            $member->status = (int) $request->status;
            $member->save();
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
}
