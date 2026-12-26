<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'property_id',
    'room_number',
    'floor',
    'room_type',
    'area_sqm',
    'monthly_price',
    'status',
    'description',
])]
class Room extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'floor' => 'integer',
            'area_sqm' => 'decimal:2',
            'monthly_price' => 'decimal:2',
        ];
    }

    /**
     * Properti kos tempat kamar berada.
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Fasilitas yang tersedia pada kamar.
     */
    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class);
    }
}
