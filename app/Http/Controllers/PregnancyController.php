<?php

namespace App\Http\Controllers;

use App\Models\Pregnancy;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PregnancyController extends Controller
{
    public function edit(): View
    {
        $user = Auth::user();

        $pregnancy = Pregnancy::firstOrNew([
            'user_id' => $user->id,
        ]);

        return view('pregnancy.edit', [
            'pregnancy' => $pregnancy,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'last_menstruation_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'baby_name' => ['nullable', 'string', 'max:255'],
            'pre_pregnancy_weight' => ['nullable', 'numeric', 'min:30', 'max:250'],
            'pre_pregnancy_height' => ['nullable', 'numeric', 'min:120', 'max:220'],
            'emergency_phone' => ['nullable', 'string', 'max:50'],
        ]);

        // Si seule la DDR est fournie, on calcule automatiquement la DPA (DDR + 280 jours)
        if (! empty($data['last_menstruation_date']) && empty($data['due_date'])) {
            $data['due_date'] = Carbon::parse($data['last_menstruation_date'])
                ->addDays(280)
                ->toDateString();
        }

        /** @var \App\Models\Pregnancy $pregnancy */
        $pregnancy = Pregnancy::firstOrNew([
            'user_id' => $user->id,
        ]);

        $pregnancy->fill($data);
        $pregnancy->user_id = $user->id;
        $pregnancy->save();

        return redirect()
            ->route('dashboard')
            ->with('status', 'pregnancy-updated');
    }
}

