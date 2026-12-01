<?php

declare(strict_types=1);

namespace App\Subscriptions\Infrastructure\Persistence;

use App\Models\Subscriber;
use App\Subscriptions\DTO\SubscriberStatusDTO;

/** Читает состояние из локальной базы, сохраняя границу профиля оператора. */
final readonly class SubscriberStatusReadRepository
{
    public function __construct(private string $profile, private SubscriberRepository $subscribers) {}

    /** Возвращает null при отсутствии согласия с таким адресом в данном профиле. */
    public function find(string $address): ?SubscriberStatusDTO
    {
        $row = Subscriber::query()->where('profile', $this->profile)->where('address', $address)->first();

        return $row === null ? null : $this->subscribers->view($row);
    }
}
