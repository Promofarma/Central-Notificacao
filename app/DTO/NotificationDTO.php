<?php

declare(strict_types=1);

namespace App\DTO;

use Illuminate\Support\Facades\Auth;

final class NotificationDTO extends AbstractDTO
{
    private const TYPE = 'toast';
    
    public function __construct(
        public readonly string $title,
        public readonly string $content,
        public readonly string $type,
        public readonly int $category_id,
        public readonly ?int $user_id = null,
        public readonly ?string $scheduled_date = null,
        public readonly ?string $scheduled_time = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            content: trim($data['content']),
            type: $data['type'] ?? self::TYPE,
            category_id: (int) $data['category_id'],
            user_id: isset($data['user_id']) ? (int) $data['user_id'] : Auth::id(),
            scheduled_date: $data['scheduled_date'] ?? null,
            scheduled_time: $data['scheduled_time'] ?? null,
        );
    }
}
