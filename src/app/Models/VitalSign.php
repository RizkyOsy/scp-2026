<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VitalSign extends Model
{
    protected $fillable = [
        'visit_id',
        'blood_pressure',
        'temperature',
        'pulse',
        'weight',
        'height',
        'initial_complaint',
    ];

    protected $casts = [
        'temperature' => 'decimal:1',
        'pulse' => 'integer',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }
}