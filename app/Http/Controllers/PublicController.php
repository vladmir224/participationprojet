<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function index()
    {
        $participants = Participant::all();
        $totalParticipants = $participants->count();
        $totalProjects = $participants->count();
        
        $statsByCategory = Participant::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();

        return view('welcome', compact('participants', 'totalParticipants', 'totalProjects', 'statsByCategory'));
    }
}
