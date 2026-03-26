<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalParticipants = Participant::count();
        
        // Stats par catégorie
        $statsByCategory = Participant::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get()
            ->map(function($item) {
                $item->total = (int) $item->total;
                return $item;
            });

        // Présence par jour
        $attendanceByDay = Attendance::select('day', DB::raw('count(*) as total'))
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->map(function($item) {
                $item->total = (int) $item->total;
                return $item;
            });

        return view('dashboard', compact('totalParticipants', 'statsByCategory', 'attendanceByDay'));
    }
}
