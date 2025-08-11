<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Member;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $members = Member::where('jenis_member', Member::JENIS_MEMBER['umum']);

            if ($request->ajax()) {

                $columns = array('created_at', 'id_member', 'nama_member', 'no_telpon', 'tanggal_input', 'status');
                $totalData = $members->count();
                $totalFiltered = $totalData;

                $limit = $request->input('length');
                $start = $request->input('start');

                $order = $columns[$request->input('order.0.column') ?? 0];
                $dir = ($order == 'created_at') ? 'desc' : ($request->input('order.0.dir') ?? 'asc');

                if (!empty($request->input('search.value'))) {
                    $search = $request->input('search.value');
                    $members = $members->where('id_member', 'ilike', "%{$search}%")
                        ->orWhere(function ($query) use ($search) {
                            $query->where('nama_member', 'ilike', "%{$search}%");
                            $query->where('jenis_member', Member::JENIS_MEMBER['umum']);
                        })
                        ->orWhere(function ($query) use ($search) {
                            $query->where('no_telpon', 'ilike', "%{$search}%");
                            $query->where('jenis_member', Member::JENIS_MEMBER['umum']);
                        })
                        ->orWhere(function ($query) use ($search) {
                            if ($search == 'aktif') {
                                $query->where('status', 1);
                                $query->where('jenis_member', Member::JENIS_MEMBER['umum']);
                            }

                            if ($search == 'tidak aktif') {
                                $query->where('status', 2);
                                $query->where('jenis_member', Member::JENIS_MEMBER['umum']);
                            }
                        });

                    $totalFiltered = $members->count();
                }

                $members = $members->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();

                $event = Event::where('status_live', Event::STATUS_CODE_LIVE)->whereDate('tanggal_mulai', '=', date('Y-m-d'))->first();
                $isNewMessage = false;
                $countLapak = [];
                foreach ($members as $key => $member) {

                    if ($event) {
                        $pendaftaran = Pendaftaran::where('id_member', $member->id_member)
                            ->where('id_perlombaan', $event->id_perlombaan)
                            ->with('getLisNoLapak')
                            ->first();
                        $countLapak = $pendaftaran ? $pendaftaran->getLisNoLapak : [];
                    }

                    if (count($countLapak) > 0) {
                        $isNewMessage = true;
                    }

                    $htmlAksi = '
                        <div class="d-flex">
                            <button data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"
                                class="btn btn-primary btn-sm btn-edit-peserta mx-1"
                                data-member="' . $this->convertData($member) . '">
                                <span class="fa-fw select-all fas"></span>
                            </button>
                            <button data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus"
                                class="btn btn-danger btn-sm btn-hapus-peserta"
                                data-is-new-message="' . $isNewMessage . '"
                                data-id="' . $member->id_member . '">
                                <span class="fa-fw select-all fas"></span>
                            </button>
                        </div>
                    ';

                    $htmlStatus = '
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="status_member"
                                data-member="' . $this->convertData($member) . '" name="status_member"
                                ' . ($member->status == 1 ? 'checked' : '') . '>
                            <label class="form-check-label text-label-status"
                                for="flexSwitchCheckDefault">' . ($member->status == 1 ? "Aktif" : "Tidak Aktif") . '</label>
                        </div>
                    ';

                    $tanggal_input = Carbon::parse($member->tanggal_input)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('d M Y');

                    $member['row'] = [
                        'aksi' => $htmlAksi,
                        'status' => $htmlStatus,
                        'tanggal_input' => $tanggal_input,
                    ];
                }

                $json_data = array(
                    "draw"            => intval($request->input('draw')),
                    "recordsTotal"    => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data"            => $members
                );

                return response()->json($json_data);
            }

            return view('member.peserta.index', compact('members'));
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
            $memberModel->id_member = $request->id_peserta;
            $memberModel->nama_member = $request->nama_peserta;
            $memberModel->no_telpon = $request->no_telpon;
            $memberModel->jenis_member = Member::JENIS_MEMBER['umum'];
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
            // cek no telepon
            $member = Member::where('no_telpon', $request->no_telpon)
                ->where('id_member', '!=', $request->id_peserta)
                ->first();
            if ($member) {
                return response()->json([
                    'status' => 400,
                    'message' => 'No Telepon sudah digunakan',
                ]);
            }

            $memberModel = Member::where('id_member', $request->id_peserta)->first();
            $memberModel->nama_member = $request->nama_peserta;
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
             * Kondisi Hapus Member
             * Hapus Member secara Soft Delete dimana Member sudah terdaftar di berbagai Event.
             * Hapus Member secara Hard Delete dimana Member tidak terdaftar di berbagai Event.
             *
             */

            $getMember = Member::where('id_member', $request->id_member)->first();

            if ($getMember->getPendaftarans->count() > 0) {
                $getMember->delete();
            } else {
                $getMember->forceDelete();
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
            $member = Member::where('id_member', $request->id_member)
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

    public function cariMember(Request $request)
    {
        DB::beginTransaction();
        try {

            if (!$request->has('id_member')) {
                return response()->json([
                    'status' => 200,
                    'message' => 'Member tidak ditemukan',
                    'data' => []
                ]);
            } else {
                if ($request->id_member == null || $request->id_member == '') {
                    return response()->json([
                        'status' => 200,
                        'message' => 'Member tidak ditemukan',
                        'data' => []
                    ]);
                }
            }

            $member = Member::where('id_member', $request->id_member)
                ->where('status', Member::STATUS_MEMBER['aktif'])
                ->orWhere(function ($query) use ($request) {
                    $query->where('no_telpon', $request->id_member);
                    $query->where('status', Member::STATUS_MEMBER['aktif']);
                })->orWhere(function ($query) use ($request) {
                    $query->where('nama_member', 'ilike', "%{$request->id_member}%");
                    $query->where('status', Member::STATUS_MEMBER['aktif']);
                });

            if ($request->has('vip')) {
                $member = Member::where('nama_member', 'ilike', "%{$request->id_member}%");
            }

            $member = $member->get();

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Member ditemukan',
                'data' => $member
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    public function cekPendaftaran(Request $request)
    {
        DB::beginTransaction();
        try {

            $member = Member::where('id_member', $request->id_member)
                ->where('status', Member::STATUS_MEMBER['aktif'])
                ->first();

            DB::commit();

            if ($member) {

                $isDaftar = $member->getPendaftarans
                    ->where('id_perlombaan', $request->id_event)
                    ->first();

                if (!is_null($isDaftar)) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Member sudah terdaftar',
                    ]);
                }
            }

            return response()->json([
                'status' => 200,
                'message' => 'Member ditemukan',
                'data' => $member
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    public function import(Request $request)
    {
        DB::beginTransaction();
        try {

            if (!$request->has('type')) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Harap input type import file',
                ]);
            }

            if (!$request->hasFile('file')) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Harap input file import',
                ]);
            }

            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();

            if (!in_array($extension, ['xls', 'xlsx'])) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Harap periksa file excel anda',
                ]);
            }

            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestRow();
            $array_datas = [];
            $array_fails = [];
            $isTypeID = 'MEM-';
            $jenis_member = Member::UMUM;

            if ($request->type == Member::UMUM) {
                $isTypeID = 'MEM-';
                $jenis_member = Member::UMUM;
                for ($row = 2; $row <= $highestRow; ++$row) {

                    $Timestamp = $sheet->getCellByColumnAndRow(1, $row)->getValue();
                    $NamaLengkap = $sheet->getCellByColumnAndRow(2, $row)->getValue();
                    $NoHP = $sheet->getCellByColumnAndRow(3, $row)->getValue();

                    $isMemberCheck = Member::where('no_telpon', $NoHP)
                        ->first();

                    if ($isMemberCheck || $NamaLengkap == '' || $NoHP == '') {

                        $array_fails[] = [
                            'Timestamp' => $Timestamp,
                            'NamaLengkap' => $NamaLengkap,
                            'NoHP' => $NoHP,
                            'Row' => $row,
                        ];
                    } else {

                        $foundValues = array_filter($array_datas, function ($value) use ($NoHP) {
                            return $value['NoHP'] == $NoHP;
                        });

                        if (!empty($foundValues)) {
                            $array_fails[] = [
                                'Timestamp' => $Timestamp,
                                'NamaLengkap' => $NamaLengkap,
                                'NoHP' => $NoHP,
                                'Row' => $row,
                            ];
                        } else {
                            $array_datas[] = [
                                'Timestamp' => $Timestamp,
                                'NamaLengkap' => $NamaLengkap,
                                'NoHP' => $NoHP
                            ];
                        }
                    }
                }
            } elseif ($request->type == Member::PETUGAS) {
                $isTypeID = 'PTGS-';
                $jenis_member = Member::PETUGAS;
                for ($row = 2; $row <= $highestRow; ++$row) {

                    $Timestamp = $sheet->getCellByColumnAndRow(1, $row)->getValue();
                    $NamaLengkap = $sheet->getCellByColumnAndRow(2, $row)->getValue();
                    $NoHP = $sheet->getCellByColumnAndRow(3, $row)->getValue();

                    $isMemberCheck = Member::where('no_telpon', $NoHP)
                        ->first();

                    if ($isMemberCheck || $NamaLengkap == '' || $NoHP == '') {

                        $array_fails[] = [
                            'Timestamp' => $Timestamp,
                            'NamaLengkap' => $NamaLengkap,
                            'NoHP' => $NoHP,
                            'Row' => $row,
                        ];
                    } else {

                        $foundValues = array_filter($array_datas, function ($value) use ($NoHP) {
                            return $value['NoHP'] == $NoHP;
                        });

                        if (!empty($foundValues)) {
                            $array_fails[] = [
                                'Timestamp' => $Timestamp,
                                'NamaLengkap' => $NamaLengkap,
                                'NoHP' => $NoHP,
                                'Row' => $row,
                            ];
                        } else {
                            $array_datas[] = [
                                'Timestamp' => $Timestamp,
                                'NamaLengkap' => $NamaLengkap,
                                'NoHP' => $NoHP
                            ];
                        }
                    }
                }
            } else {
                return response()->json([
                    'status' => 400,
                    'message' => 'type member tidak ditemukan',
                ]);
            }

            foreach ($array_datas as $value) {
                $memberID = $this->generateUniqueId(4, $isTypeID);
                $memberModel = new Member();
                $memberModel->id_member = $memberID;
                $memberModel->nama_member = $value['NamaLengkap'];
                $memberModel->no_telpon = $value['NoHP'];
                $memberModel->jenis_member = $jenis_member;
                $memberModel->status = Member::STATUS_MEMBER['aktif'];
                $memberModel->tanggal_input = date('Y-m-d H:i:s');
                $memberModel->save();
            }

            DB::commit();
            return response()->json([
                'status' => 200,
                'message' => 'Berhasil',
                'data' => [
                    'success-import' => $array_datas,
                    'fails-import' => $array_fails
                ]
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    public static function generateUniqueId($length = 8, $type = 'MEM-')
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $result = $type;
        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[mt_rand(0, strlen($chars) - 1)];
        }
        return $result . '-' . date('y');
    }

    /**
     * Search members for AJAX select2
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        $members = Member::where('status', Member::STATUS_MEMBER['aktif'])
            ->where(function ($q) use ($query) {
                $q->where('id_member', 'ilike', "%{$query}%")
                  ->orWhere('nama_member', 'ilike', "%{$query}%")
                  ->orWhere('no_telpon', 'ilike', "%{$query}%");
            })
            ->where('jenis_member', '!=', Member::JENIS_MEMBER['kusus'])
            ->limit(10)
            ->get(['id_member', 'nama_member', 'no_telpon']);

        return response()->json($members);
    }
}
