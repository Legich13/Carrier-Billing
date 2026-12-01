<?php

declare(strict_types=1);

namespace App\Subscriptions\Contracts;

use App\Subscriptions\DTO\SubscriptionResultDTO;

/** Проверяет входящие сообщения профиля и отправляет регистрации оператору. */
interface CarrierSubscriptionGateway
{
    /** Сопоставляет applicationId входящего callback с выбранным окружением. */
    public function accepts(string $applicationId): bool;

    /** Передаёт ровно одно изменение подписки и проверяет подтверждённое состояние оператора. */
    public function change(string $address, bool $activate): SubscriptionResultDTO;
}
