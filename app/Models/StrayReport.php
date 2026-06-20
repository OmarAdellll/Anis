<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StrayReport extends Model
{
    use HasFactory;

  protected $fillable = [
    'user_id',
    'shelter_id',
    'pet_id',
    'title',
    'description',
    'type',
    'animal_type',
    'condition',
    'location',
    'governorate',
    'latitude',
    'longitude',
    'image',
    'status',
];

    protected $casts = [
        'latitude'  => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

   public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

public function shelter(): BelongsTo
{
    return $this->belongsTo(Shelter::class);
}

public function pet(): BelongsTo
{
    return $this->belongsTo(Pet::class);
}

/**
 * Convenience: who reported this (user OR shelter).
 */
public function reporterName(): string
{
    if ($this->user_id && $this->user) {
        return $this->user->name;
    }
    if ($this->shelter_id && $this->shelter) {
        return $this->shelter->name;
    }
    return 'Unknown';
}

    public function rescueClaims(): HasMany
    {
        return $this->hasMany(RescueClaim::class);
    }

    // Convenience: the single approved rescue (if any)
    public function approvedClaim()
    {
        return $this->hasOne(RescueClaim::class)->where('status', 'approved');
    }

    // Convenience: the one pending claim (remember: only one pending at a time)
    public function pendingClaim()
    {
        return $this->hasOne(RescueClaim::class)->where('status', 'pending');
    }
}