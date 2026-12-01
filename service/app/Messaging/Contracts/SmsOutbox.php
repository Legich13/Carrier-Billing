<?php

declare(strict_types=1);

namespace App\Messaging\Contracts;

/** Создаёт надёжное намерение доставки в транзакции владельца бизнес-события. */
interface SmsOutbox
{
    /** Сохраняет уникальное сообщение и публикует только ID задания после коммита. */
    public function enqueue(int $subscriberId, string $profile, string $key, string $message): void;
}
