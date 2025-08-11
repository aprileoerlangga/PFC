<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Member;
use App\Models\StrikeList;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $member = new Member();
        $event = new Event();
        $countMember = $member->where('jenis_member', $member::JENIS_MEMBER['umum'])->count();
        $countPetugas = $member->where('jenis_member', $member::JENIS_MEMBER['petugas'])->count();
        $countEvent = $event->count();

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


        // Get latest 3 completed events with winner data
        // In DashboardController.php

        $latestCompletedEvents = Event::where('status_live', Event::STATUS_CODE_DONE)
            ->with('winner.ismember') // Jauh lebih bersih dan andal!
            ->orderBy('end_at', 'DESC')
            ->take(3)
            ->get();

        $pusher_app_key = env('PUSHER_APP_KEY');

        $data = [
            'countMember' => $countMember,
            'countPetugas' => $countPetugas,
            'countEvent' => $countEvent
        ];

        return view('dashboard.index', compact('data', 'leaderboard', 'event', 'pusher_app_key', 'latestCompletedEvents'));
    }

    /**
     * Get leaderboard data for AJAX request
     */
    public function leaderboard(Request $request)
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

        return response()->json([
            'status' => 200,
            'message' => 'Berhasil',
            'data' => $leaderboard ?? []
        ]);
    }
}
