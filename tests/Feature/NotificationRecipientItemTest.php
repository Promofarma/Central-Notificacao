<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\NotificationRecipient;
use App\Models\Recipient;
use Tests\TestCase;

class NotificationRecipientItemTest extends TestCase
{
    /** O nome do ícone é dinâmico, então "view:cache" não detecta um ícone inexistente. */
    public function test_badge_renders_for_unread_and_read_recipients(): void
    {
        foreach (['bg-red-500' => null, 'bg-green-500' => now()] as $color => $readedAt) {
            $recipient = (new NotificationRecipient(['readed_at' => $readedAt, 'ip_address' => '127.0.0.1']))
                ->setRelation('recipient', new Recipient(['id' => 1]));

            $this->blade('<x-notification.recipient.item :recipient="$recipient" />', ['recipient' => $recipient])
                ->assertSee($color)
                ->assertSee('<svg', false);
        }
    }
}
