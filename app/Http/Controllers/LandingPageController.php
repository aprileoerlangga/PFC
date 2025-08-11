<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\StrikeList;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Get currently running events (status_live = 1) regardless of date
        $event = Event::where('status_live', Event::STATUS_CODE_LIVE)->first();
        $upcomingEvent = Event::where('status_publish', Event::STATUS_CODE_PUBLISH)->whereDate('tanggal_mulai', '>', date('Y-m-d'))->orderBy('tanggal_mulai', 'ASC')->take(3)->get();
        $pusher_app_key = env('PUSHER_APP_KEY');
        return view('landingpage.index', compact('pusher_app_key', 'event', 'upcomingEvent'));
    }

    public function detailKlasemen($id)
{
    // Gunakan $id untuk mencari event dan semua data klasemennya
    $event = Event::findOrFail($id);
    $leaderboard = StrikeList::where('id_perlombaan', $id)
                              ->orderBy('berat', 'DESC')
                              ->orderBy('tanggal_waktu_input', 'ASC')
                              ->get();

    // Kirim data ke view halaman detail klasemen
    return view('landingpage.detail_klasemen', compact('event', 'leaderboard'));
}

    public function getLeaderboard(Request $request)
    {
        $leaderboard = StrikeList::where('id_perlombaan', request('id_perlombaan'))
            ->with(['ismember' => function ($query) {
                $query->withTrashed();
            }])
            ->orderBy('berat', 'DESC')
            ->orderBy('tanggal_waktu_input', 'ASC');

        if (isset($request->is_detail)) {
            $leaderboard = $leaderboard->get();
        } else {
            $leaderboard = $leaderboard->take(10)->get();
        }

        $noLapak = $request->no_lapak;
        return view('landingpage.table_leaderboard', compact('leaderboard', 'noLapak'));
    }

    public function incomingEvent(Request $request)
    {
        $upcomingEvent = Event::where('status_publish', Event::STATUS_CODE_PUBLISH)->whereDate('tanggal_mulai', '>', date('Y-m-d'))->orderBy('tanggal_mulai', 'ASC')->get();

        return view('landingpage.incoming_event.index', compact('upcomingEvent'));
    }

    public function detailIncomingEvent(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        return view('landingpage.incoming_event.detail', compact('event'));
    }

    public static function currentEvent()
    {
        // Get currently running events (status_live = 1) regardless of date
        $event = Event::where('status_live', Event::STATUS_CODE_LIVE)->first();
        return $event;
    }
}
