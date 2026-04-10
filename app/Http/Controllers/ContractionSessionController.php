<?php

namespace App\Http\Controllers;

use App\Models\Contraction;
use App\Models\ContractionSession;
use App\Models\Pregnancy;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContractionSessionController extends Controller
{
    public function show(): View|RedirectResponse
{
    $user = Auth::user();
    $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

    if (!$pregnancy) {
        return redirect()->route('pregnancy.edit');
    }

    // ON RÉCUPÈRE LA DERNIÈRE SESSION (qu'elle soit finie ou non)
    $session = ContractionSession::where('pregnancy_id', $pregnancy->id)
        ->latest()
        ->first();

    // On vérifie si CETTE session est encore active
    $isSessionActive = $session && is_null($session->ended_at);
    
    $currentContraction = null;
    $averageInterval = null;
    $averageDuration = null;

    if ($session) {
        // Contraction en cours seulement si la session est active
        $currentContraction = $session->contractions()->whereNull('ended_at')->first();

        $completed = $session->contractions()
            ->whereNotNull('ended_at')
            ->orderBy('started_at', 'desc')
            ->get();
        
        if ($completed->count() > 0) {
            $averageDuration = round($completed->avg('duration_seconds'));
            if ($completed->count() > 1) {
                $last = $completed->first()->started_at;
                $first = $completed->last()->started_at;
                $averageInterval = round($first->diffInMinutes($last) / ($completed->count() - 1), 1);
            }
        }
    }

    return view('contractions.session', [
        'pregnancy' => $pregnancy,
        'session' => $session,
        'isSessionActive' => $isSessionActive, // Nouvelle variable
        'currentContraction' => $currentContraction,
        'averageInterval' => $averageInterval,
        'averageDuration' => $averageDuration,
        'alert511' => $session?->alert_511_triggered ?? false,
    ]);
}
    public function record(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        if (!$pregnancy) return redirect()->route('pregnancy.edit');

        // Récupérer ou créer la session
        $session = ContractionSession::where('pregnancy_id', $pregnancy->id)
            ->whereNull('ended_at')
            ->latest()
            ->first();

        if (!$session) {
            $session = ContractionSession::create([
                'pregnancy_id' => $pregnancy->id,
                'started_at' => Carbon::now(),
                'alert_511_triggered' => false,
            ]);
        }

        $activeContraction = $session->contractions()->whereNull('ended_at')->first();

        if ($activeContraction) {
            // ARRÊT : On calcule la durée
            $endTime = Carbon::now();
            $duration = $activeContraction->started_at->diffInSeconds($endTime);
            
            $activeContraction->update([
                'ended_at' => $endTime,
                'duration_seconds' => $duration
            ]);
            
            $this->evaluate511Rule($session);
        } else {
            // DÉBUT : Nouvelle contraction
            $session->contractions()->create([
                'started_at' => Carbon::now(),
            ]);
        }

        return redirect()->route('contractions.show');
    }

    public function end(): RedirectResponse
    {
        $user = Auth::user();
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        $session = ContractionSession::where('pregnancy_id', $pregnancy->id)
            ->whereNull('ended_at')
            ->first();

        if ($session) {
            // On ferme aussi toute contraction restée ouverte
            $session->contractions()->whereNull('ended_at')->update([
                'ended_at' => Carbon::now(),
                'duration_seconds' => 0 
            ]);
            $session->update(['ended_at' => Carbon::now()]);
        }

        return redirect()->route('contractions.show');
    }

    protected function evaluate511Rule(ContractionSession $session): void
    {
        $recent = $session->contractions()
            ->whereNotNull('ended_at')
            ->where('started_at', '>=', Carbon::now()->subHour())
            ->orderBy('started_at', 'asc')
            ->get();

        if ($recent->count() < 3) return;

        $durationsOk = $recent->avg('duration_seconds') >= 45;

        $intervalsOk = true;
        for ($i = 1; $i < $recent->count(); $i++) {
            $gap = $recent[$i-1]->started_at->diffInMinutes($recent[$i]->started_at);
            if ($gap < 3 || $gap > 6) {
                $intervalsOk = false;
                break;
            }
        }

        if ($durationsOk && $intervalsOk) {
            $session->update(['alert_511_triggered' => true]);
        }
    }
}