<?php

declare(strict_types=1);

namespace App\Subscriptions\DTO;

use Carbon\CarbonImmutable;

/** Операторское событие хранит исходную точность времени при сопоставлении переходов. */
final readonly class SubscriptionNotificationDTO
{
    public string $at;

    public string $orderAt;

    public function __construct(
        public string $address,
        public string $status,
        string $timestamp,
        public string $frequency,
        public string $version,
    ) {
        $utc = CarbonImmutable::parse($timestamp)->utc();
        $this->at = $utc->format('Y-m-d H:i:s.uP');
        preg_match('/\.(\d{1,6})/', $timestamp, $fraction);
        $precision = strlen($fraction[1] ?? '');
        // В пересекающихся интервалах отзыв выигрывает у регистрации.
        $this->orderAt = $status === 'UNREGISTERED' ? $this->upperBound($utc, $precision) : $this->at;
    }

    /** Верхняя граница наиболее широкого возможного интервала, если сохранено только начало. */
    public function legacyWithdrawalUpperBound(): string
    {
        $utc = CarbonImmutable::parse($this->at);
        $precision = strlen(rtrim($utc->format('u'), '0'));

        return $this->upperBound($utc, $precision);
    }

    private function upperBound(CarbonImmutable $utc, int $precision): string
    {
        return $utc->addMicroseconds(10 ** (6 - $precision) - 1)->format('Y-m-d H:i:s.uP');
    }
}
