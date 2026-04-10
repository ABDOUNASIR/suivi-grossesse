<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'contraction_session_id',
        'started_at',
        'ended_at',
        'duration_seconds',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_seconds' => 'integer',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ContractionSession::class, 'contraction_session_id');
    }
}

