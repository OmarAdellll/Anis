<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdoptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'adoption_listing_id',
        'user_id',
        'shelter_id',
        'message',
        'status',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    // ── Relationships ───────────────────────────────────────────

    public function listing(): BelongsTo
    {
        return $this->belongsTo(AdoptionListing::class, 'adoption_listing_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }

    // ── Helpers ─────────────────────────────────────────────────

    /**
     * Display name of the requester (user OR shelter).
     */
    public function requesterName(): string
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
    public function requesterKind(): string
    {
        if ($this->user_id) return 'User';
        if ($this->shelter_id) return 'Shelter';
        return '—';
    }

    /**
     * Requester's email — pulled from the user/shelter profile.
     */
    public function requesterEmail(): ?string
    {
        if ($this->user_id && $this->user)       return $this->user->email;
        if ($this->shelter_id && $this->shelter) return $this->shelter->email;
        return null;
    }

    /**
     * Requester's phone — only shelters have phone in their profile,
     * so users won't have one to share unless we add it later.
     */
   public function requesterPhone(): ?string
{
    if ($this->user_id && $this->user)       return $this->user->phone;
    if ($this->shelter_id && $this->shelter) return $this->shelter->phone;
    return null;
}

    /**
     * Is the given auth context the one who made this request?
     */
    public function isMadeBy(?int $userId, ?int $shelterId): bool
    {
        return ($userId && $this->user_id === $userId)
            || ($shelterId && $this->shelter_id === $shelterId);
    }
}