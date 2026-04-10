<?php

namespace App\Http\Controllers;

use App\Models\KickSession;
use App\Models\Pregnancy;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KickSessionController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $user = Auth::user();

        /** @var Pregnancy|null $pregnancy */
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        if (! $pregnancy) {
            return redirect()->route('pregnancy.edit')
                ->with('status', 'pregnancy-required');
        }

        $session = KickSession::where('pregnancy_id', $pregnancy->id)
            ->whereNull('ended_at')
            ->latest()
            ->first();

        return view('kicks.session', [
            'pregnancy' => $pregnancy,
            'session' => $session,
        ]);
    }

    public function start(Request $request): RedirectResponse
    {
        $user = Auth::user();

        /** @var Pregnancy|null $pregnancy */
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        if (! $pregnancy) {
            return redirect()->route('pregnancy.edit')
                ->with('status', 'pregnancy-required');
        }

        $session = KickSession::create([
            'pregnancy_id' => $pregnancy->id,
            'started_at' => Carbon::now(),
            'kick_count' => 0,
        ]);

        return redirect()->route('kicks.show')
            ->with('status', 'kick-session-started');
    }

    public function increment(Request $request): RedirectResponse
    {
        $user = Auth::user();

        /** @var Pregnancy|null $pregnancy */
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        if (! $pregnancy) {
            return redirect()->route('pregnancy.edit')
                ->with('status', 'pregnancy-required');
        }

        /** @var KickSession|null $session */
        $session = KickSession::where('pregnancy_id', $pregnancy->id)
            ->whereNull('ended_at')
            ->latest()
            ->first();

        if (! $session) {
            return redirect()->route('kicks.show');
        }

        $session->kick_count++;
        $session->save();

        return redirect()->route('kicks.show');
    }

    public function end(Request $request): RedirectResponse
    {
        $user = Auth::user();

        /** @var Pregnancy|null $pregnancy */
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        if (! $pregnancy) {
            return redirect()->route('pregnancy.edit')
                ->with('status', 'pregnancy-required');
        }

        /** @var KickSession|null $session */
        $session = KickSession::where('pregnancy_id', $pregnancy->id)
            ->whereNull('ended_at')
            ->latest()
            ->first();

        if ($session) {
            $session->ended_at = Carbon::now();
            $session->save();
        }

        return redirect()->route('kicks.show')
            ->with('status', 'kick-session-ended');
    }
}

