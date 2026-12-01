<?php

declare(strict_types=1);

namespace App\Messaging\Infrastructure\Http\Assignment;

use App\Billing\Infrastructure\Http\Assignment\CarrierHttpClient;
use App\Messaging\Contracts\CarrierSmsGateway;
use App\Messaging\DTO\SmsMessageDTO;

/** Передаёт единичный MT в кодировке оператора без раскрытия тела в журнале. */
final readonly class HttpCarrierSmsGateway implements CarrierSmsGateway
{
    public function __construct(private CarrierHttpClient $client, private string $shortcode) {}

    /** Возвращает подтверждение при S1000, сохраняя адресат в непрозрачной форме. */
    public function send(SmsMessageDTO $sms): bool
    {
        $result = $this->client->post('/sms/send', ['version' => '1.0', 'sourceAddress' => $this->shortcode, 'encoding' => '0', 'message' => $sms->message, 'destinationAddresses' => [$sms->address]]);

        return ($result['statusCode'] ?? null) === 'S1000';
    }
}
