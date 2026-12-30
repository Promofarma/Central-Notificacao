<?php

declare(strict_types=1);

namespace App\Observers;

use App\Helpers\NotificationRecipientCacheInvalidator;
use App\Models\Notification;
use Illuminate\Support\Str;

final class NotificationObserver
{
    public function creating(Notification $notification): void
    {
        $notification->uuid = Str::orderedUuid()->toString();
        $notification->scheduled_time = ($notification->scheduled_date ? config('notification-schedule.default_time') : null);
        $notification->expires_at = $notification->type?->isBanner()
            ? now()->max($notification->scheduled_datetime)->copy()->addDay()
            : null;
    }

    public function updated(Notification $notification): void
    {
        NotificationRecipientCacheInvalidator::invalidate($notification->recipients()->pluck('recipient_id'));
    }

    /** Guarda os destinatários em memória: a exclusão em cascata os apaga antes do evento "deleted". */
    public function deleting(Notification $notification): void
    {
        $notification->load('recipients');
    }

    public function deleted(Notification $notification): void
    {
        NotificationRecipientCacheInvalidator::invalidate($notification->recipients->pluck('recipient_id'));
    }
}
