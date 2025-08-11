<?php

namespace App\Http\Controllers;

use App\Events\StrikeSent;
use App\Models\Event;
use App\Models\Lapak;
use App\Models\StrikeList;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StrikeListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $event = Event::with('getPetugasPFC', 'getJenisLomba', 'getPendaftarans');

        if ($request->has('id_perlombaan') && !is_null($request->id_perlombaan)) {
            $event = $event->where('id_perlombaan', $request->id_perlombaan);
        } else {
            $event = $event->where('status_live', Event::STATUS_CODE_LIVE);
        }

        $event = $event->first();

        if ($request->ajax()) {


            $columns = array('rank', 'nama_member', 'no_lapak', 'berat', 'tanggal_waktu_input');

            $strikeList = StrikeList::select('*', DB::raw('ROW_NUMBER() OVER (ORDER BY berat DESC, tanggal_waktu_input ASC) AS rank'))
                ->where('id_perlombaan', $event->id_perlombaan ?? null)
                ->with('lapak')
                ->with(['ismember' => function ($query) {
                    return $query->withTrashed();
                }]);

            $totalData = $strikeList->count();
            $totalFiltered = $totalData;

            $limit = $request->input('length');
            $start = $request->input('start');

            $order = $columns[$request->input('order.0.column') ?? 0];
            $dir = $request->input('order.0.dir') ?? 'asc';

            if (!empty($request->input('search.value'))) {
                $search = $request->input('search.value');
                $strikeList = $strikeList->whereHas('ismember', function ($query) use ($search) {
                    $query->where('nama_member', 'ilike', "%{$search}%");
                    $query->withTrashed();
                })->orWhere(function ($query) use ($search) {
                    $query->whereHas('lapak', function ($query) use ($search) {
                        $query->where('no_lapak', 'ilike', "%{$search}%");
                    });
                })->orWhere(function ($query) use ($search) {
                    $query->where('berat', 'ilike', "%{$search}%");
                })->orWhere(function ($query) use ($search) {
                    $query->where('tanggal_waktu_input', 'ilike', "%{$search}%");
                });

                $totalFiltered = $strikeList->count();
            }

            $strikeList = $strikeList->join('member', 'strike_list.id_member', '=', 'member.id_member')
                ->join('penentuan_lapak', 'strike_list.id_penentuan_lapak', '=', 'penentuan_lapak.id_penentuan_lapak');

            $strikeList = $strikeList->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $json_data = array(
                "draw"            => intval($request->input('draw')),
                "recordsTotal"    => intval($totalData),
                "recordsFiltered" => intval($totalFiltered),
                "data"            => $strikeList
            );

            return response()->json($json_data);
        }

        $pusher_app_key = env('PUSHER_APP_KEY');
        return view('strike_list.index', compact('event', 'pusher_app_key'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        DB::beginTransaction();
        try {
            $list_data = json_decode($request->berat, true);
            $listData = [];
            if ($request->has('id_strike') && $request->id_strike != 'null') {
                $stikeListModel = StrikeList::where('id_strike_list', $request->id_strike)->first();
                $stikeListModel->berat = $list_data[0];
                $stikeListModel->id_penentuan_lapak = $request->id_lapak;
                $stikeListModel->save();
                array_push($listData, $stikeListModel);
            } else {
                foreach ($list_data as $value) {
                    $stikeListModel = new StrikeList();
                    $stikeListModel->id_penentuan_lapak = $request->id_lapak;
                    $stikeListModel->id_member = $request->id_member;
                    $stikeListModel->id_perlombaan = $request->id_event;
                    $stikeListModel->berat = $value;
                    $stikeListModel->tanggal_waktu_input = $request->tanggal_waktu . ' ' . date('H:i:s');
                    $stikeListModel->save();
                    array_push($listData, $stikeListModel);
                }
            }

            $lapak = Lapak::where('id_penentuan_lapak', $request->id_lapak)->first();

            if (!in_array($request->alias, ['', 'null', null])) {
                $lapak->alias = $request->alias;
                $lapak->save();
            }

            DB::commit();

            event(new StrikeSent('Strike !!!'));

            return response()->json([
                'status' => 200,
                'message' => 'Berhasil',
                'list_data' => [
                    'lapak' => $lapak,
                    'strike_list' => $listData
                ],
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
            StrikeList::where('id_strike_list', $request->id)
                ->delete();
            DB::commit();
            event(new StrikeSent('Delete Strike'));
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

    public function cetakLaporanPDF($id)
    {
        try {

            $event = Event::with('getPetugasPFC', 'getJenisLomba', 'getPendaftarans')
                ->where('id_perlombaan', $id)
                ->with(['getPendaftarans' => function ($query) {
                    $query->with(['getMember' => function ($query) {
                        $query->withTrashed();
                    }])->with('getLisNoLapak', function ($query) {
                        $query->with('getStrikeList');
                    });
                }])
                ->first();

            $sumLapakTerisi = 0;
            foreach ($event->getPendaftarans as $value) {
                $sumLapakTerisi += $value->getLisNoLapak->where('no_lapak', '!=', null)->count();
            }

            $strikeList = StrikeList::where('id_perlombaan', $event->id_perlombaan)
                ->with('lapak')
                ->with(['ismember' => function ($query) {
                    $query->withTrashed();
                }])
                ->orderBy('berat', 'desc')
                ->get();

            $jam_mulai = Carbon::parse($event->start_at)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('H:i');
            $jam_selesai = Carbon::parse(is_null($event->end_at) ? '23:59:00' : $event->end_at)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('H:i');

            $data = [
                'laporan_nama' => 'Laporan Petrokimia Fishing Club ',
                'tanggal_mulai' => Carbon::parse($event->tanggal_mulai)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('d F Y'),
                'jam_mulai_selsai' => $jam_mulai . ' - ' . $jam_selesai,
                'event' => $event,
                'strikeList' => $strikeList,
                'jumlahLapakTerisi' => $sumLapakTerisi
            ];

            $pdf = Pdf::loadView('laporan_pdf.cetak_laporan', $data);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream('document.pdf');
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }
}
