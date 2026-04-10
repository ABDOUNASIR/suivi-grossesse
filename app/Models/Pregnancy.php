<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pregnancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'last_menstruation_date',
        'due_date',
        'baby_name',
        'pre_pregnancy_weight',
        'pre_pregnancy_height',
        'emergency_phone',
    ];

    protected $casts = [
        'last_menstruation_date' => 'date',
        'due_date' => 'date',
        'pre_pregnancy_weight' => 'float',
        'pre_pregnancy_height' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dailyLogs(): HasMany
    {
        return $this->hasMany(DailyLog::class);
    }

    public function kickSessions(): HasMany
    {
        return $this->hasMany(KickSession::class);
    }

    public function contractionSessions(): HasMany
    {
        return $this->hasMany(ContractionSession::class);
    }

    public function checklistItems(): HasMany
    {
        return $this->hasMany(ChecklistItem::class);
    }

    public function getGestationalAgeInDays(): ?int
    {
        if (! $this->last_menstruation_date) {
            return null;
        }

        return $this->last_menstruation_date->diffInDays(Carbon::today());
    }

    public function getGestationalAgeInWeeks(): ?int
    {
        $days = $this->getGestationalAgeInDays();

        return $days !== null ? intdiv($days, 7) : null;
    }

    public function getDaysUntilDueDate(): ?int
    {
        if (! $this->due_date) {
            return null;
        }

        return Carbon::today()->diffInDays($this->due_date, false);
    }
}

