<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determine if the user can access Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    /**
     * Get all batch logs created by this user.
     */
    public function batchLogs(): HasMany
    {
        return $this->hasMany(BatchLog::class);
    }

    /**
     * Get all cut batches operated by this user.
     */
    public function cutBatches(): HasMany
    {
        return $this->hasMany(CutBatch::class, 'operator_id');
    }

    /**
     * Get all manufacturing batches operated by this user.
     */
    public function manufacturingBatches(): HasMany
    {
        return $this->hasMany(ManufacturingBatch::class, 'operator_id');
    }

    /**
     * Get all manufacturing steps performed by this user.
     */
    public function manufacturingSteps(): HasMany
    {
        return $this->hasMany(ManufacturingStep::class, 'operator_id');
    }
}
