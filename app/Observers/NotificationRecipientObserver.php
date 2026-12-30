<?php

declare(strict_types=1);

namespace App\Observers;

use App\Helpers\RecipientNotificationsCache;
use App\Models\NotificationRecipient;

final class NotificationRecipientObserver
{
    public function updated(NotificationRecipient $notificationRecipient): void
    {
        RecipientNotificationsCache::invalidate($notificationRecipient->recipient_id);
    }
}
