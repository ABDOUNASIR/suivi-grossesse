<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use App\Models\Pregnancy;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DailyLogController extends Controller
{
    public function edit(?string $date = null): View|RedirectResponse
    {
        $user = Auth::user();

        /** @var Pregnancy|null $pregnancy */
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        if (! $pregnancy) {
            return redirect()->route('pregnancy.edit')
                ->with('status', 'pregnancy-required');
        }

        $day = $date ? Carbon::parse($date)->startOfDay() : Carbon::today();

        $log = DailyLog::firstOrNew([
            'pregnancy_id' => $pregnancy->id,
            'date' => $day->toDateString(),
        ]);

        $weightDiff = null;
        if ($log->weight && $pregnancy->pre_pregnancy_weight) {
            $weightDiff = round($log->weight - $pregnancy->pre_pregnancy_weight, 1);
        }

        return view('journal.edit', [
            'pregnancy' => $pregnancy,
            'log' => $log,
            'day' => $day,
            'weightDiff' => $weightDiff,
            'symptomOptions' => [
                'nausees' => 'Nausées',
                'contractions_precoces' => 'Contractions précoces',
                'fatigue' => 'Fatigue',
                'maux_de_tete' => 'Maux de tête',
                'douleurs_dos' => 'Douleurs de dos',
                'humeur_changeante' => 'Humeur changeante',
            ],
        ]);
    }

    public function update(Request $request, ?string $date = null): RedirectResponse
    {
        $user = Auth::user();

        /** @var Pregnancy|null $pregnancy */
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        if (! $pregnancy) {
            return redirect()->route('pregnancy.edit')
                ->with('status', 'pregnancy-required');
        }

        $day = $date ? Carbon::parse($date)->startOfDay() : Carbon::today();

        $data = $request->validate([
            'weight' => ['nullable', 'numeric', 'min:30', 'max:250'],
            'water_intake_ml' => ['nullable', 'integer', 'min:0', 'max:6000'],
            'symptoms' => ['nullable', 'array'],
            'symptoms.*' => ['string'],
            'mood' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $log = DailyLog::firstOrNew([
            'pregnancy_id' => $pregnancy->id,
            'date' => $day->toDateString(),
        ]);

        $log->fill([
            'weight' => $data['weight'] ?? null,
            'water_intake_ml' => $data['water_intake_ml'] ?? 0,
            'symptoms' => $data['symptoms'] ?? [],
            'mood' => $data['mood'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $log->save();

        return redirect()
            ->route('journal.edit', ['date' => $day->toDateString()])
            ->with('status', 'journal-saved');
    }
}

