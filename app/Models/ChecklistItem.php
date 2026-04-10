<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChecklistItem extends Model
{
    use HasFactory;

    public const CATEGORY_MOM_BAG = 'mom_bag';
    public const CATEGORY_BABY_BAG = 'baby_bag';
    public const CATEGORY_ADMIN   = 'admin';

    protected $fillable = [
        'pregnancy_id',
        'category',
        'label',
        'is_checked',
    ];

    protected $casts = [
        'is_checked' => 'boolean',
    ];

    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class);
    }
}

