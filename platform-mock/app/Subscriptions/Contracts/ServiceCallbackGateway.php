<?php

declare(strict_types=1);

namespace App\Subscriptions\Contracts;

/** Определяет отправку уведомлений и входящих SMS из имитатора на согласованный адрес подписного сервиса. */
interface ServiceCallbackGateway
{
    /** Доставляет §B с исходной отметкой времени. Повтор команды создаёт идентичное уведомление. */
    public function notify(string $subscriberId, string $status, string $timeStamp): bool;

    /** Передаёт MO §C с исходным адресом, не преобразуя его в телефонный номер. */
    public function message(string $sourceAddress, string $message): bool;
}
