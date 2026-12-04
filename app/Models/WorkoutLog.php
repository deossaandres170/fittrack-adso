<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'routine_id',
        'exercise_name',
        'sets',
        'reps',
        'weight_kg',
        'performed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'performed_at' => 'date',
        ];
    }

    public function routine(): BelongsTo
    {
        return $this->belongsTo(Routine::class);
    }

    public function getVolumeAttribute(): float
    {
        return round((float) $this->sets * (int) $this->reps * (float) $this->weight_kg, 2);
    }
}
