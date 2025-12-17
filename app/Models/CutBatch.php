<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CutBatch extends Model
{
    protected $fillable = [
        'batch_id',
        'type',
        'weight',
        'operator_id',
        'cut_at',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'cut_at' => 'datetime',
        ];
    }

    /**
     * Get the original batch this cut came from.
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Get the operator who performed the cut.
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Get all manufacturing batches from this cut batch.
     */
    public function manufacturingBatches(): HasMany
    {
        return $this->hasMany(ManufacturingBatch::class);
    }
}
