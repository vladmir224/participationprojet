<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Participant;
use App\Models\Attendance;
use Carbon\Carbon;

class ScanController extends Controller
{
    public function scan($token)
    {
        $participant = Participant::where('qr_token', $token)->first();

        if (!$participant) {
            return redirect()->route('dashboard')->with('error', 'Code QR invalide.');
        }

        // Déterminer le jour de l'événement (Base: 25 Mars 2026)
        // Note: Dans une application réelle, cette date serait configurable.
        $startDate = Carbon::create(2026, 3, 25);
        $today = Carbon::today();
        $dayNumber = $startDate->diffInDays($today) + 1;

        if ($dayNumber < 1 || $dayNumber > 3) {
             return redirect()->route('participants.show', $participant)
                ->with('error', "L'événement n'est pas en cours aujourd'hui (Calculé: Jour $dayNumber).");
        }

        // Vérifier si déjà scanné aujourd'hui (par précaution) ou pour ce jour d'événement
        $alreadyScanned = Attendance::where('participant_id', $participant->id)
            ->where('day', $dayNumber)
            ->exists();

        if ($alreadyScanned) {
            return redirect()->route('participants.show', $participant)
                ->with('error', "Présence déjà marquée pour le Jour $dayNumber.");
        }

        Attendance::create([
            'participant_id' => $participant->id,
            'day' => $dayNumber,
            'scanned_at' => now(),
        ]);

        return redirect()->route('participants.show', $participant)
            ->with('success', "Présence marquée avec succès pour le Jour $dayNumber !");
    }
}
