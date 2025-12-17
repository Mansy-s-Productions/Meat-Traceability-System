<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManufacturingBatch extends Model
{
    protected $fillable = [
        'cut_batch_id',
        'process_type',
        'input_weight',
        'output_weight',
        'operator_id',
        'manufactured_at',
    ];

    protected function casts(): array
    {
        return [
            'input_weight' => 'decimal:2',
            'output_weight' => 'decimal:2',
            'manufactured_at' => 'datetime',
        ];
    }

    /**
     * Get the cut batch this manufacturing came from.
     */
    public function cutBatch(): BelongsTo
    {
        return $this->belongsTo(CutBatch::class);
    }

    /**
     * Get the operator who performed the manufacturing.
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Get all manufacturing steps for this batch.
     */
    public function steps(): HasMany
    {
        return $this->hasMany(ManufacturingStep::class);
    }

    /**
     * Get the original batch through the cut batch.
     */
    public function originalBatch()
    {
        return $this->cutBatch?->batch;
    }
}
