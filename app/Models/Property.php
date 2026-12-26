<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'owner_id',
    'manager_id',
    'code',
    'name',
    'address',
    'city',
    'description',
    'default_electricity_rate',
    'default_water_rate',
    'is_active',
])]
class Property extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'default_electricity_rate' => 'decimal:2',
            'default_water_rate' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Pemilik kos properti.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Pengelola yang ditugaskan pada properti.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Daftar unit kamar pada properti.
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
