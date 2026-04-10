<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use App\Models\Pregnancy;
use App\Support\PregnancyEducation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        /** @var \App\Models\Pregnancy|null $pregnancy */
        $pregnancy = Pregnancy::where('user_id', $user->id)->latest()->first();

        $today = now()->startOfDay();

        $todayLog = $pregnancy
            ? DailyLog::firstOrNew([
                'pregnancy_id' => $pregnancy->id,
                'date' => $today,
            ])
            : null;

        $gestationalWeeks = $pregnancy?->getGestationalAgeInWeeks();
        $daysUntilDue = $pregnancy?->getDaysUntilDueDate();

        $education = $pregnancy
            ? PregnancyEducation::forWeek($gestationalWeeks)
            : null;

        $medicalCalendar = $pregnancy
            ? PregnancyEducation::medicalCalendar($pregnancy)
            : [];

        return view('dashboard', [
            'pregnancy' => $pregnancy,
            'todayLog' => $todayLog,
            'gestationalWeeks' => $gestationalWeeks,
            'daysUntilDue' => $daysUntilDue,
            'education' => $education,
            'medicalCalendar' => $medicalCalendar,
        ]);
    }
}

