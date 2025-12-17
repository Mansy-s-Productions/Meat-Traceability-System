<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $fillable = [
        'name',
        'location',
    ];

    /**
     * Get all distributions to this store.
     */
    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    /**
     * Get all sales from this store.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
