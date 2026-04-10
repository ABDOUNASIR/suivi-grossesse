<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractionSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'pregnancy_id',
        'started_at',
        'ended_at',
        'alert_511_triggered',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'alert_511_triggered' => 'boolean',
    ];

    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class);
    }

    public function contractions(): HasMany
    {
        return $this->hasMany(Contraction::class);
    }
}

