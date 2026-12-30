<?php

declare(strict_types=1);

use App\Enums\NotificationType;
use App\Models\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /** Corrige banners sem expiração (criados pela API) ou que expirariam antes da data de envio. */
    public function up(): void
    {
        Notification::query()
            ->where('type', NotificationType::Banner)
            ->where(fn (Builder $query): Builder => $query
                ->whereNull('expires_at')
                ->orWhereColumn('expires_at', '<', 'scheduled_date'))
            ->get(['uuid', 'created_at', 'scheduled_date', 'scheduled_time', 'expires_at'])
            ->each(function (Notification $notification): void {
                $notification->expires_at = $notification->created_at
                    ->max($notification->scheduled_datetime ?? $notification->created_at)
                    ->copy()
                    ->addDay();
                $notification->timestamps = false;
                $notification->save();
            });
    }

    public function down(): void
    {
        // Os valores anteriores estavam incorretos e não são restaurados.
    }
};
