<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Notification;
use App\Observers\NotificationObserver;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BannerExpirationTest extends TestCase
{
    #[DataProvider('notifications')]
    public function test_only_banners_expire_one_day_after_being_sent(
        string $type,
        ?string $scheduledDate,
        ?string $expected,
    ): void {
        $this->travelTo('2026-12-30 10:00:00');

        $notification = new Notification(['type' => $type, 'scheduled_date' => $scheduledDate]);

        (new NotificationObserver())->creating($notification);

        $this->assertSame($expected, $notification->expires_at?->toDateTimeString());
    }

    public static function notifications(): array
    {
        return [
            'banner enviado agora' => ['banner', null, '2026-12-31 10:00:00'],
            'banner programado conta a partir do envio' => ['banner', '2027-01-05', '2027-01-06 07:00:00'],
            'banner com data passada conta a partir de agora' => ['banner', '2026-12-01', '2026-12-31 10:00:00'],
            'pop-up não expira' => ['toast', null, null],
        ];
    }
}
