<?php

declare(strict_types=1);

namespace App\Messaging\DTO;

/** Передаёт список непрозрачных адресатов и текст одного валидированного MT. */
final readonly class SendSmsDTO
{
    /** @param list<string> $destinations */
    public function __construct(
        public array $destinations,
        public string $message,
    ) {}
}
