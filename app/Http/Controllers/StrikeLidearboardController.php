<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\StrikeList;
use Illuminate\Http\Request;

class StrikeLidearboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $event = Event::where('status_live', Event::STATUS_CODE_LIVE)->first();
        $leaderboard = null;
        if ($event) {
            $leaderboard = StrikeList::with('lapak')
                ->with(['ismember' => function ($query) {
                    $query->withTrashed();
                }])
                ->where('id_perlombaan', $event->id_perlombaan)
                ->orderBy('berat', 'DESC')
                ->orderBy('tanggal_waktu_input', 'ASC')
                ->take(10)
                ->get();
        }

        if ($request->ajax()) {
            return response()->json([
                'status' => 200,
                'message' => 'Berhasil',
                'data' => $leaderboard
            ]);
        }

        $pusher_app_key = env('PUSHER_APP_KEY');
        return view('strike_leaderboard.index', compact('leaderboard', 'event', 'pusher_app_key'));
    }
}
