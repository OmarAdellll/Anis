<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'recipient_type',
        'recipient_id',
        'title',
        'body',
        'link',
        'icon',
        'color',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    /**
     * Create a notification for a user or shelter.
     * One-liner usage:
     *   Notification::send('user', 5, 'Your listing was approved', 'Now public', route('adopt.mine'), 'fa-check-circle', 'green');
     */
    public static function send(
        string $recipientType,
        int $recipientId,
        string $title,
        ?string $body = null,
        ?string $link = null,
        ?string $icon = null,
        string $color = 'orange'
    ): void {
        if (! in_array($recipientType, ['user', 'shelter'])) {
            return; // silently ignore invalid type
        }

        static::create([
            'recipient_type' => $recipientType,
            'recipient_id'   => $recipientId,
            'title'          => $title,
            'body'           => $body,
            'link'           => $link,
            'icon'           => $icon,
            'color'          => $color,
        ]);
    }

    /**
     * Lazy cleanup: delete read notifications older than 30 days.
     * Called from anywhere that renders the notifications page or badge.
     */
    public static function purgeOld(): void
    {
        static::whereNotNull('read_at')
            ->where('read_at', '<', now()->subDays(30))
            ->delete();
    }

    /**
     * Scope: notifications for the currently logged-in user or shelter.
     */
    public function scopeForCurrentAuth($query)
    {
        $userId    = \Auth::guard('web')->id();
        $shelterId = \Auth::guard('shelter')->id();

        return $query->where(function ($q) use ($userId, $shelterId) {
            if ($userId) {
                $q->orWhere(function ($qq) use ($userId) {
                    $qq->where('recipient_type', 'user')->where('recipient_id', $userId);
                });
            }
            if ($shelterId) {
                $q->orWhere(function ($qq) use ($shelterId) {
                    $qq->where('recipient_type', 'shelter')->where('recipient_id', $shelterId);
                });
            }
        });
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}