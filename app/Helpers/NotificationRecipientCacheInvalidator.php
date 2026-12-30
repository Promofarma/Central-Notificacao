<?php

declare(strict_types=1);

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

final class NotificationRecipientCacheInvalidator
{
    /** @param  iterable<int>  $recipientIds */
    public static function invalidate(iterable $recipientIds): void
    {
        foreach ($recipientIds as $recipientId) {
            Cache::tags(['recipient:'.$recipientId])->flush();

            RecipientNotificationsCache::invalidate((int) $recipientId);
        }
    }
}
