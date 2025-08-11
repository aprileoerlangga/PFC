<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\JenisEvent;
use App\Models\Lapak;
use App\Models\Member;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $dateNow = date('Y-m-d') . ' 00:00:00';

        $event_status_publish = Event::STATUS_PUBLISH;

        $petugas_pfc = Member::where('jenis_member', Member::JENIS_MEMBER['petugas'])
            ->where('status', Member::STATUS_MEMBER['aktif'])
            ->orderBy('created_at', 'desc')
            ->get();

        $jenis_lomba = JenisEvent::get();
        $tipe_pendaftaran = Pendaftaran::TIPE_PENDAFTARAN;
        $map_lapak = Lapak::MAP_LAPAK;
        $map_lapak_v2 = Lapak::MAP_LAPAK_V2;

        $list_event = Event::select('*')
            ->with('getJenisLomba')
            ->with(['getPetugasPFC' => function ($query) {
                $query->withTrashed();
            }])
            ->with(['getPendaftarans' => function ($query) {
                $query->with('getLisNoLapak');
            }]);

        if ($request->ajax()) {
            $columns = array('perlombaan.created_at', 'nama_perlombaan', 'nama_member', 'tanggal_mulai', 'status_publish', 'status_live', 'get_pendaftarans_count', 'get_pendaftarans_count');
            $totalData = $list_event->count();
            $totalFiltered = $totalData;

            $limit = $request->input('length');
            $start = $request->input('start');

            $order = $columns[$request->input('order.0.column') ?? 0];
            $dir = ($order == 'perlombaan.created_at') ? 'desc' : ($request->input('order.0.dir') ?? 'asc');

            if (!empty($request->input('search.value'))) {
                $search = $request->input('search.value');
                $list_event = $list_event->where('nama_perlombaan', 'ilike', "%{$search}%")
                    ->orWhere(function ($query) use ($search) {
                        $query->whereHas('getPetugasPFC', function ($query) use ($search) {
                            $query->where('nama_member', 'ilike', "%{$search}%");
                        });
                    })
                    ->orWhere(function ($query) use ($search) {
                        $query->whereHas('getJenisLomba', function ($query) use ($search) {
                            $query->where('nama_lomba', 'ilike', "%{$search}%");
                        });
                    })
                    ->orWhere(function ($query) use ($search) {

                        if (in_array($search, ['Draft', 'draft'])) {
                            $query->where('status_publish', 1);
                        }

                        if (in_array($search, ['Publish', 'publish'])) {
                            $query->where('status_publish', 2);
                        }
                    })->orWhere(function ($query) use ($search, $dateNow) {

                        if (in_array($search, ['Menunggu', 'menunggu'])) {
                            $query->where('tanggal_mulai', '>', $dateNow);
                            $query->where('status_live', 0);
                        } elseif (in_array($search, ['Mulai', 'mulai'])) {
                            $query->where('status_live', 1);
                        } elseif (in_array($search, ['Selesai', 'selesai'])) {
                            $query->where('status_live', 2);
                        } elseif (in_array($search, ['Berhenti', 'berhenti'])) {
                            $query->where('tanggal_mulai', $dateNow);
                            $query->where('status_live', 1);
                        } elseif (in_array($search, ['Kadaluarsa', 'Kadaluarsa'])) {
                            $query->where('tanggal_mulai', '<', $dateNow);
                            $query->where('start_at', null);
                            $query->where('end_at', null);
                        }
                    });

                $totalFiltered = $list_event->count();
            }

            $list_event->join('member', 'perlombaan.id_petugas_pfc', '=', 'member.id_member')
                ->join('jenis_lomba', 'perlombaan.id_jenis_lomba', '=', 'jenis_lomba.id_jenis_lomba')
                ->withCount('getPendaftarans');

            $events = $list_event->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            foreach ($events as $key => $event) {
                $eventColor = 'primary';
                $actionEvent = 'disabled';
                if ($event->status_live == 1) {
                    $eventColor = 'success';
                    $actionEvent = '';
                } elseif ($event->status_live == 2) {
                    $eventColor = 'danger';
                    $actionEvent = 'disabled';
                }


                $tanggal_input = Carbon::parse($event->tanggal_mulai)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('d M Y');

                $statushHtml = '';
                if ($event->status_publish == 1) {
                    $statushHtml = '<span class="badge bg-light-primary">Draft</span>';
                } else {
                    $statushHtml = '<span class="badge bg-light-success">Publish</span>';
                }

                $statusLiveHtml = '';
                if ($event->status_publish === Event::STATUS_PUBLISH['Draft']) {
                    if ($event->tanggal_mulai >= $dateNow) {
                        $statusLiveHtml = '
                            <button disabled type="button" class="btn btn-sm btn-danger">
                                ' . Event::STATUS_LIVE[0] . '
                                <span class="badge bg-transparent"></span>
                            </button>
                        ';
                    } else {
                        $statusLiveHtml = '
                            <button disabled type="button" class="btn btn-sm btn-primary">
                                ' . Event::STATUS_LIVE[2] . '
                                <span class="badge bg-transparent"></span>
                            </button>
                        ';
                    }
                } else {

                    if ($event->tanggal_mulai == $dateNow) {
                        if ($event->status_live == 0) {
                            $statusLiveHtml = '
                                <button type="button" data-event="' . $this->convertData($event) . '"
                                    class="btn btn-sm btn-success btn-event-start" id="btn-event-start">
                                    ' . Event::STATUS_LIVE[1] . '
                                    <span class="badge bg-transparent"></span>
                                </button>
                            ';
                        } elseif ($event->status_live == 1) {
                            $statusLiveHtml = '
                                <button type="button" data-event="' . $this->convertData($event) . '"
                                    class="btn btn-sm btn-danger btn-event-end" id="btn-event-end">
                                    ' . Event::STATUS_LIVE[3] . '
                                    <span class="badge bg-transparent"></span>
                                </button>
                            ';
                        } else {
                            $statusLiveHtml = '
                                <button disabled type="button" class="btn btn-sm btn-primary">
                                    ' . Event::STATUS_LIVE[2] . '
                                    <span class="badge bg-transparent"></span>
                                </button>
                            ';
                        }
                    } else {
                        if ($event->tanggal_mulai >= $dateNow) {
                            $statusLiveHtml = '
                                <button disabled type="button" class="btn btn-sm btn-danger">
                                    ' . Event::STATUS_LIVE[0] . '
                                    <span class="badge bg-transparent"></span>
                                </button>
                            ';
                        } else {
                            if (is_null($event->start_at) && is_null($event->end_at)) {
                                $statusLiveHtml = '
                                    <button disabled type="button" class="btn btn-sm btn-danger">
                                        ' . Event::STATUS_LIVE[4] . '
                                        <span class="badge bg-transparent"></span>
                                    </button>
                                ';
                            } else {
                                $statusLiveHtml = '
                                    <button disabled type="button" class="btn btn-sm btn-primary">
                                        ' . Event::STATUS_LIVE[2] . '
                                        <span class="badge bg-transparent"></span>
                                    </button>
                                ';
                            }
                        }
                    }
                }

                $jumlahPesertaHtml = '<span class="badge bg-primary">' . count($event->getPendaftarans) . '</span>';

                $even_berlangsung = false;
                if ($event->tanggal_mulai == $dateNow && $event->status_live != 2) {
                    $even_berlangsung = true;
                }

                $even_selesai = false;
                if (!env('LOST_DELETE_EVENT')) {
                    if ($event->tanggal_mulai < $dateNow && !is_null($event->start_at) && (($event->status_live == 2) || is_null($event->end_at))) {
                        $even_selesai = true;
                    }
                }

                $buttonAksiHtml = '
                    <div class="d-flex">
                        <button data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Event"
                            data-event="' . $this->convertData($event) . '"
                            class="btn btn-primary btn-sm btn-update-event me-1" id="btn-update-event">
                            <span class="fa-fw select-all fas"></span>
                        </button>

                        <button data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Event"
                            data-id="' . $event->id_perlombaan . '"
                            data-jumlah-peserta="' . count($event->getPendaftarans) . '"
                            data-even-berlangsung="' . $even_berlangsung . '"
                            data-even-selesai="' . $even_selesai . '"
                            class="btn btn-danger btn-sm btn-hapus-event me-1" id="btn-hapus-event">
                            <span class="fa-fw select-all fas"></span>
                        </button>
                ';

                if ($event->status_publish === Event::STATUS_PUBLISH['Draft']) {
                    if ($event->tanggal_mulai >= $dateNow) {
                        $buttonAksiHtml .= '
                            <button data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Publish Event" data-id="' . $event->id_perlombaan . '"
                                class="btn btn-warning btn-sm btn-publish-event me-1"
                                id="btn-publish-event">
                                <span class="fa-fw select-all fas"></span>
                            </button>
                        ';
                    }
                } else {
                    if ($event->tanggal_mulai >= $dateNow && $event->status_live != 2) {
                        $buttonAksiHtml .= '
                            <button data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Pendaftaran Event" data-event="' . $this->convertData($event) . '"
                                class="btn btn-success btn-sm btn-daftar-event me-1"
                                id="btn-daftar-event">
                                <span class="fa-fw select-all fas"></span>
                            </button>
                        ';
                    }
                }

                $buttonAksiHtml .= '
                        <a href="' . route('show.event', $event->id_perlombaan) . '"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Detail Event"
                            class="btn btn-info btn-sm btn-detail-event">
                            <span class="fa-fw select-all fas"></span>
                        </a>
                    </div>
                ';

                $event['row'] = [
                    'tanggal_input' => $tanggal_input,
                    'status' => $statushHtml,
                    'status_live' => $statusLiveHtml,
                    'jumlah_peserta' => $jumlahPesertaHtml,
                    'aksi' => $buttonAksiHtml,
                ];
            }

            $json_data = array(
                "draw"            => intval($request->input('draw')),
                "recordsTotal"    => intval($totalData),
                "recordsFiltered" => intval($totalFiltered),
                "data"            => $events
            );

            return response()->json($json_data);
        }

        return view('event.index', compact('event_status_publish', 'petugas_pfc', 'jenis_lomba', 'tipe_pendaftaran', 'map_lapak', 'map_lapak_v2'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        try {
            $file_name = null;

            $eventModel = new Event();
            $eventModel->id_petugas_pfc = $request->id_petugas;
            $eventModel->id_jenis_lomba = $request->jenis_event;
            $eventModel->nama_perlombaan = $request->nama_lomba;
            $eventModel->deskripsi  = $request->deskripsi;
            $eventModel->status_publish = $request->status_publish;
            $eventModel->status_live = 0;
            $eventModel->tanggal_mulai = $request->tanggal_mulai;
            $eventModel->save();

            if ($request->file_image && $request->hasFile('file_image')) {
                $file = $request->file('file_image');
                $extension = $file->getClientOriginalExtension();
                $file_name = "file_image_event_" . $eventModel->id_perlombaan . "." . $extension;
                $file->move(public_path('assets/file_image_event'), $file_name);
                $saveImage = Event::where('id_perlombaan', $eventModel->id_perlombaan)->first();
                $saveImage->file_images = $file_name;
                $saveImage->save();
            }

            DB::beginTransaction();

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
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $eventModel = Event::where('id_perlombaan', $id)
            ->with('getJenisLomba')
            ->with(['getPetugasPFC' => function ($query) {
                $query->withTrashed();
            }])
            ->with(['getPendaftarans' => function ($query) {
                $query->with(['getMember' => function ($query) {
                    $query->withTrashed();
                }])->with('getLisNoLapak', function ($query) {
                    $query->with('getStrikeList');
                });
            }])->first();

        $map_lapak_v2 = Lapak::MAP_LAPAK_V2;
        $tipe_pendaftaran = Pendaftaran::TIPE_PENDAFTARAN;
        $dateNow = date('Y-m-d') . ' 00:00:00';

        if ($request->ajax()) {

            $columns = array('pendaftaran_perlombaan.tanggal_pendaftaran', 'row_number', 'nama_member', 'no_telpon', 'tipe', 'tanggal_pendaftaran', 'tipe', 'akumulasi', 'terberat');

            $pendaftarans = Pendaftaran::select('*', DB::raw('
                    ROW_NUMBER() OVER (ORDER BY pendaftaran_perlombaan.created_at) AS row_number,
                    (select COALESCE(sum(berat), 0) from strike_list sl where id_perlombaan = ' . $id . ' and pendaftaran_perlombaan.id_member = sl.id_member) as akumulasi,
                    (select COALESCE(max(berat), 0) as isBerat from strike_list sl where id_perlombaan = ' . $id . ' and pendaftaran_perlombaan.id_member = sl.id_member order by isBerat desc limit 1) as terberat
                '))
                ->where('pendaftaran_perlombaan.id_perlombaan', $id)
                ->with(['getMember' => function ($query) {
                    $query->withTrashed();
                }])
                ->with('getLisNoLapak', function ($query) {
                    $query->with('getStrikeList');
                });

            $totalData = $pendaftarans->count();
            $totalFiltered = $totalData;

            $limit = $request->input('length');
            $start = $request->input('start');

            $order = $columns[$request->input('order.0.column') ?? 0];
            $dir = ($order == 'pendaftaran_perlombaan.tanggal_pendaftaran') ? 'asc' : ($request->input('order.0.dir') ?? 'asc');

            if (!empty($request->input('search.value'))) {
                $search = $request->input('search.value');
                $pendaftarans = $pendaftarans->whereHas('getMember', function ($query) use ($search) {
                    $query->where('nama_member', 'ilike', "%{$search}%");
                    $query->withTrashed();
                })
                    ->orWhere(function ($query) use ($search, $id) {
                        $query->whereHas('getNoLapak', function ($qwr) use ($search, $id) {
                            $qwr->where('no_lapak', 'ilike', "%{$search}%")
                                ->where('pendaftaran_perlombaan.id_perlombaan', $id);
                        });
                    });

                $totalFiltered = $pendaftarans->count();
            }

            $pendaftarans->join('member', 'pendaftaran_perlombaan.id_member', '=', 'member.id_member');

            $pendaftarans = $pendaftarans->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            foreach ($pendaftarans as $key => $pendaftaran) {

                $tanggal_pendaftaran = Carbon::parse($pendaftaran->tanggal_pendaftaran)
                    ->locale('id')
                    ->settings(['formatFunction' => 'translatedFormat'])
                    ->format('d M Y');

                $lapakHtml = '';

                // Check if this is a tanpa peserta entry (status_lapak = 3)
                $isTanpaPeserta = false;
                if (!empty($pendaftaran->getLisNoLapak)) {
                    foreach ($pendaftaran->getLisNoLapak as $lapak) {
                        if ($lapak->status_lapak == Lapak::STATUS_LAPAK['tanpa_peserta']) {
                            $isTanpaPeserta = true;
                            break;
                        }
                    }
                }

                if ($pendaftaran->tipe == 1) {
                    if ($isTanpaPeserta) {
                        $lapakHtml = '
                            <span class="badge bg-light-secondary list-lapak text-center" data-member="' . $this->convertData($pendaftaran) . '" style="cursor: pointer">' . ($pendaftaran->getLisNoLapak[0]->no_lapak ?? '-') . '</span>
                        ';
                    } else {
                        $lapakHtml = '
                            <span class="' . ($pendaftaran->getLisNoLapak[0]->no_lapak ? 'badge bg-light-secondary text-center' : 'text-center') . '">' . $pendaftaran->getLisNoLapak[0]->no_lapak ?? '-' . '</span>
                        ';
                    }
                } else {
                    if (!is_null($pendaftaran->getLisNoLapak[0]->tanggal_undian)) {
                        $lapakHtml = '
                            <span class="badge bg-light-secondary list-lapak" data-member="' . $this->convertData($pendaftaran) . '" style="cursor: pointer">
                                List Lapak
                            </span>
                        ';
                    } else {
                        $lapakHtml = '-';
                    }
                }

                $aksiHtml = '<div class="d-flex">';
                if (is_null($pendaftaran->getLisNoLapak[0]->tanggal_undian)) {

                    if ($eventModel->status_live <= 1) {

                        $aksiHtml .= '

                            <button data-list-data="' . $this->convertData($pendaftaran) . '" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Random Lapak"
                                class="btn btn-secondary btn-sm btn-random-lapak me-1"
                                id="btn-random-lapak">
                                <span class="fa-fw select-all fas"></span>
                            </button>

                            <button data-bs-toggle="tooltip"
                                data-id="' . $pendaftaran->id_pendaftaran_perlombaan . '"
                                id="btn-hapus-peserta"
                                data-bs-placement="top" title="Hapus"
                                class="btn btn-danger btn-sm me-1 btn-hapus-peserta">
                                <span class="fa-fw select-all fas"></span>
                            </button>

                        ';
                    } else {

                        $aksiHtml .= '
                            <button disabled data-list-data="' . $this->convertData($pendaftaran) . '" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Random Lapak"
                                class="btn btn-secondary btn-sm btn-random-lapak me-1"
                                id="btn-random-lapak">
                                <span class="fa-fw select-all fas"></span>
                            </button>
                        ';
                    }
                } else {

                    $aksiHtml .= '
                        <button disabled data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Random Lapak" class="btn btn-success btn-sm me-1">
                            <span class="fa-fw select-all fas"></span>
                        </button>
                    ';

                    if ($eventModel->status_live == 1 && ($pendaftaran->getMember->deleted_at === null)) {
                        $aksiHtml .= '
                            <button data-bs-toggle="tooltip" data-bs-placement="top"
                                data-is-data="' . $this->convertData($pendaftaran) . '"
                                data-id="' . $eventModel->id_perlombaan . '"
                                data-event="' . $this->convertData($eventModel) . '"
                                title="Strike List"
                                class="btn btn-primary btn-sm btn-strike-list me-1">
                                <span class="fa-fw select-all fas"></span>
                            </button>
                        ';
                    }
                }

                // Add edit button for tanpa peserta entries
                if ($isTanpaPeserta && $eventModel->status_live <= 1) {
                    $aksiHtml .= '
                        <button data-bs-toggle="tooltip" data-bs-placement="top"
                            data-event="' . $this->convertData($eventModel) . '"
                            data-pendaftaran="' . $this->convertData($pendaftaran) . '"
                            title="Edit Tanpa Peserta"
                            class="btn btn-info btn-sm btn-edit-tanpa-peserta me-1">
                            <span class="fa-fw select-all fas fa-edit"></span>
                        </button>
                    ';
                }

                $aksiHtml .= '</div>';

                $pendaftaran['row'] = [
                    'tanggal_pendaftaran' => $tanggal_pendaftaran,
                    'lapak' => $lapakHtml,
                    'aksi' => $aksiHtml,
                ];
            }

            $json_data = array(
                "draw"            => intval($request->input('draw')),
                "recordsTotal"    => intval($totalData),
                "recordsFiltered" => intval($totalFiltered),
                "data"            => $pendaftarans
            );

            return response()->json($json_data);
        }

        return view('event.detail', compact('eventModel', 'map_lapak_v2', 'tipe_pendaftaran', 'dateNow'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $eventModel = Event::where('id_perlombaan', $request->id)->first();

            $file_name = $eventModel->file_images;
            if ($request->file_image && $request->hasFile('file_image')) {
                $file = $request->file('file_image');
                $extension = $file->getClientOriginalExtension();
                $file_name = "file_image_event_" . $eventModel->id_perlombaan . "." . $extension;
                $file->move(public_path('assets/file_image_event'), $file_name);
            }

            $eventModel->id_petugas_pfc = $request->id_petugas;
            $eventModel->id_jenis_lomba = $request->jenis_event;
            $eventModel->nama_perlombaan = $request->nama_lomba;
            $eventModel->deskripsi  = $request->deskripsi;
            $eventModel->status_publish = $request->status_publish;
            $eventModel->tanggal_mulai = $request->tanggal_mulai;
            $eventModel->file_images = $file_name;
            $eventModel->save();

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
             * Kondisi Hapus Event selain Event yang sedang berjalan.
             * Hapus Even secara Soft Delete dimana Event sudah selesai.
             * Hapus Event secara Hard Delete selain Event yang sudah selesai.
             */

            $dateNow = date('Y-m-d') . ' 00:00:00';
            $event = Event::where('id_perlombaan', $request->id)->first();

            if (
                ($event->status_publish === Event::STATUS_CODE_PUBLISH) &&
                ($event->tanggal_mulai < $dateNow) &&
                (in_array($event->status_live, [Event::STATUS_CODE_LIVE, Event::STATUS_CODE_DONE])) &&
                ($event->getStrikeList->count() > 0)
            ) {
                $event->delete();
            } else {
                $event->forceDelete();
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

    public function publish(Request $request)
    {
        DB::beginTransaction();
        try {
            $eventModel = Event::where('id_perlombaan', $request->id)->first();
            $eventModel->status_publish = Event::STATUS_PUBLISH['Publish'];
            $eventModel->save();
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

    public function startStop(Request $request)
    {
        try {

            $eventModel = Event::where('id_perlombaan', $request->id_event)->first();

            if ($request->has('start')) {
                $cekEven = Event::where('status_live', 1)
                    ->where('tanggal_mulai', date('Y-m-d'))
                    ->count();

                if ($cekEven > 0) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Masih terdapat event yang sedang berjalan',
                    ]);
                }

                $eventModel->start_at = date('Y-m-d H:i:s');
                $eventModel->status_live = 1;
            }

            if ($request->has('end')) {
                $eventModel->end_at = date('Y-m-d H:i:s');
                $eventModel->status_live = 2;
            }

            $eventModel->save();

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
     * Check available lapak for registration validation
     */
    public function cekLapakTersedia(Request $request)
    {
        try {
            $idEvent = $request->input('id_event');
            $totalMembers = $request->input('total_members', 0);

            // Get the event
            $event = Event::find($idEvent);
            if (!$event) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Event tidak ditemukan',
                ]);
            }

            // Get total active lapak from configuration
            $activeLapaks = \App\Models\LapakConfiguration::where('is_active', true)->count();
            $maxLapak = $activeLapaks > 0 ? $activeLapaks : 138; // Default fallback

            // Count already allocated lapak for this event
            $allocatedLapakNumbers = collect();
            $pendaftarans = Pendaftaran::where('id_perlombaan', $idEvent)
                ->with('getLisNoLapak')
                ->get();

            foreach ($pendaftarans as $pendaftaran) {
                foreach ($pendaftaran->getLisNoLapak as $lapak) {
                    if (!$allocatedLapakNumbers->contains($lapak->no_lapak)) {
                        $allocatedLapakNumbers->push($lapak->no_lapak);
                    }
                }
            }

            $allocatedCount = $allocatedLapakNumbers->count();
            $availableLapak = $maxLapak - $allocatedCount;

            return response()->json([
                'status' => 200,
                'available_lapak' => $availableLapak,
                'max_lapak' => $maxLapak,
                'allocated_lapak' => $allocatedCount,
                'total_members_requested' => $totalMembers,
                'is_sufficient' => $totalMembers <= $availableLapak,
                'allocated_lapak_numbers' => $allocatedLapakNumbers->toArray(),
                'message' => 'Berhasil mengecek ketersediaan lapak',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }
}
