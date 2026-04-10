<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'pregnancy_id',
        'date',
        'weight',
        'water_intake_ml',
        'symptoms',
        'mood',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'weight' => 'float',
        'water_intake_ml' => 'integer',
        'symptoms' => 'array',
    ];

    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class);
    }
}

