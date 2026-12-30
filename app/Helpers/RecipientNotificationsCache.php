<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Notification;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

final class RecipientNotificationsCache
{
    /** Limita o atraso de mudanças que não passam pela invalidação, como SQL manual. */
    private const MAX_MINUTES = 5;

    /**
     * @param  array{type?: ?string, read_status?: ?string}  $filters
     * @param  Closure(): string  $callback
     */
    public static function remember(int $recipientId, array $filters, Closure $callback): string
    {
        try {
            // Lida antes da consulta: se houver invalidação no meio, o resultado antigo fica em uma chave que ninguém mais lê.
            $version = Cache::get(self::versionKey($recipientId), 'initial');

            $key = implode(':', [
                'recipient-notifications',
                $recipientId,
                $version,
                $filters['type'] ?? 'all',
                $filters['read_status'] ?? 'all',
            ]);

            $cached = Cache::get($key);
        } catch (Throwable $exception) {
            // Cache fora do ar: responde direto do banco.
            report($exception);

            return $callback();
        }

        if ($cached !== null) {
            return $cached;
        }

        $expiresAt = self::expiresAt($recipientId);
        $content = $callback();

        rescue(fn () => Cache::put($key, $content, $expiresAt));

        return $content;
    }

    public static function invalidate(int $recipientId): void
    {
        rescue(fn () => Cache::forever(self::versionKey($recipientId), Str::random()));
    }

    private static function versionKey(int $recipientId): string
    {
        return "recipient-notifications:{$recipientId}:version";
    }

    /** Próximo instante em que uma notificação aparece ou expira para a loja, até o limite máximo. */
    public static function expiresAt(int $recipientId): Carbon
    {
        $now = now();
        $limit = $now->copy()->addMinutes(self::MAX_MINUTES);

        return Notification::query()
            ->select(['uuid', 'scheduled_date', 'scheduled_time', 'expires_at'])
            ->whereRelation('recipients', 'recipient_id', $recipientId)
            ->where(fn (Builder $query): Builder => $query
                ->whereBetween('expires_at', [$now, $limit])
                ->orWhere(fn (Builder $query): Builder => $query
                    ->whereDate('scheduled_date', '>=', $now->toDateString())
                    ->whereDate('scheduled_date', '<=', $limit->toDateString())))
            ->get()
            ->flatMap(fn (Notification $notification): array => [
                $notification->expires_at,
                $notification->scheduled_datetime ?? $notification->scheduled_date,
            ])
            ->filter(fn (?Carbon $date): bool => $date !== null && $date->gt($now))
            ->push($limit)
            ->min();
    }
}
