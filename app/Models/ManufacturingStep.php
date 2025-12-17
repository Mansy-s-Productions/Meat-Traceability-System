<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManufacturingStep extends Model
{
    protected $fillable = [
        'manufacturing_batch_id',
        'step_name',
        'step_order',
        'duration_minutes',
        'notes',
        'operator_id',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the manufacturing batch this step belongs to.
     */
    public function manufacturingBatch(): BelongsTo
    {
        return $this->belongsTo(ManufacturingBatch::class);
    }

    /**
     * Get the operator who performed this step.
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
}
