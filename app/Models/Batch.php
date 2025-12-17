<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    protected $fillable = [
        'supplier_id',
        'expiry_date',
        'weight',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'weight' => 'decimal:2',
        ];
    }

    /**
     * Get the supplier of this batch.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get all logs for this batch.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(BatchLog::class);
    }

    /**
     * Get all cut batches from this batch.
     */
    public function cutBatches(): HasMany
    {
        return $this->hasMany(CutBatch::class);
    }

    /**
     * Get all distributions for this batch.
     */
    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    /**
     * Get all sales for this batch.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
