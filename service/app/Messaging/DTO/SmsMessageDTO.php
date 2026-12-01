<?php

declare(strict_types=1);

namespace App\Messaging\DTO;

/** Содержимое зарезервированной отправки MT, доступное только процессу отправителя. */
final readonly class SmsMessageDTO
{
    public function __construct(
        public int $id,
        public string $address,
        public string $message,
    ) {}
}
