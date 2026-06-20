<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RescueClaim extends Model
{
    use HasFactory;

    protected $fillable = [
        'stray_report_id',
        'user_id',
        'shelter_id',
        'proof_image',
        'message',
        'status',
        'deadline',
        'proof_uploaded_at',
    ];

    protected $casts = [
        'deadline'          => 'datetime',
        'proof_uploaded_at' => 'datetime',
    ];

    public function strayReport(): BelongsTo
    {
        return $this->belongsTo(StrayReport::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }

    // Is this claim past its deadline without proof?
    public function isExpired(): bool
    {
        return $this->proof_image === null
            && $this->deadline !== null
            && $this->deadline->isPast();
    }

    // Has the user already uploaded proof?
    public function hasProof(): bool
    {
        return $this->proof_image !== null;
    }

    // Convenience: who claimed this (user OR shelter)
    public function claimerName(): string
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
     * Delete all claims whose deadline has passed without proof being uploaded.
     * Called lazily from anywhere that displays claims or reports.
     */
    public static function purgeExpired(): void
    {
        static::whereNull('proof_image')
              ->where('deadline', '<', now())
              ->delete();
    }
}