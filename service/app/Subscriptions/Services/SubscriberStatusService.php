<?php

declare(strict_types=1);

namespace App\Subscriptions\Services;

use App\Subscriptions\DTO\SubscriberStatusDTO;
use App\Subscriptions\Infrastructure\Persistence\SubscriberStatusReadRepository;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/** Предоставляет текущее состояние подписки без обращения к оператору. */
final readonly class SubscriberStatusService
{
    public function __construct(private SubscriberStatusReadRepository $subscribers) {}

    /** Находит абонента по непрозрачному идентификатору в выбранном профиле. */
    public function find(string $address): ?SubscriberStatusDTO
    {
        $subscriber = $this->subscribers->find($address);
        if ($subscriber instanceof SubscriberStatusDTO && ! $subscriber->currentScope) {
            throw new ConflictHttpException('Согласие принадлежит другому операторскому аккаунту.');
        }

        return $subscriber;
    }
}
