<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdoptionListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shelter_id',
        'name',
        'animal_type',
        'breed',
        'gender',
        'age_months',
        'description',
        'image',
        'contact_phone',
        'contact_email',
        'status',
    ];

    // ── Relationships ───────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function pendingRequests(): HasMany
    {
        return $this->hasMany(AdoptionRequest::class)->where('status', 'pending');
    }

    public function approvedRequest()
    {
        return $this->hasOne(AdoptionRequest::class)->where('status', 'approved');
    }

    // ── Helpers ─────────────────────────────────────────────────

    /**
     * Display name of the owner (user OR shelter).
     */
    public function ownerName(): string
    {
        if ($this->user_id && $this->user) {
            return $this->user->name;
        }
        if ($this->shelter_id && $this->shelter) {
            return $this->shelter->name;
        }
        return 'Unknown';
    }

    /**
     * 'User' or 'Shelter' label.
     */
    public function ownerKind(): string
    {
        if ($this->user_id) return 'User';
        if ($this->shelter_id) return 'Shelter';
        return '—';
    }

    /**
     * Is the given auth context the owner of this listing?
     */
    public function isOwnedBy(?int $userId, ?int $shelterId): bool
    {
        return ($userId && $this->user_id === $userId)
            || ($shelterId && $this->shelter_id === $shelterId);
    }

    /**
     * Should this listing be visible to the public?
     * (approved + not from a banned user)
     */
    public function isPubliclyVisible(): bool
    {
        if (! in_array($this->status, ['available', 'adoption_in_progress'])) {
            return false;
        }
        if ($this->user_id && $this->user && $this->user->status === 'banned') {
            return false;
        }
        return true;
    }
}