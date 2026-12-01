<?php

declare(strict_types=1);

namespace App\Billing\Infrastructure\Http\Assignment;

use App\Billing\Contracts\CarrierDebitGateway;
use App\Billing\DTO\DebitRequestDTO;
use App\Billing\DTO\DebitResultDTO;

/** Переводит поля Direct Debit в финансовый исход без доверия неподтверждённой ссылке. */
final readonly class HttpCarrierDebitGateway implements CarrierDebitGateway
{
    public function __construct(private CarrierHttpClient $client) {}

    /** Сверяет корреляцию ответа и допускает квитанцию только для подтверждённого S1000. */
    public function debit(DebitRequestDTO $request): DebitResultDTO
    {
        $body = $this->client->post('/caas/direct/debit', ['externalTrxId' => $request->key, 'subscriberId' => $request->address,
            'paymentInstrumentName' => 'Mobile Account', 'amount' => $request->amount, 'currency' => $request->currency]);
        if ($body === null) {
            return new DebitResultDTO('transport_unknown', null);
        }
        $code = $body['statusCode'] ?? null;
        if (($body['externalTrxId'] ?? null) !== $request->key || ! in_array($code, ['S1000', 'E1326', 'E1308', 'E1337', 'E1318'], true)) {
            return new DebitResultDTO('invalid_response', null);
        }
        if ($code !== 'S1000') {
            return new DebitResultDTO($code, null);
        }
        $ref = $body['referenceId'] ?? null;
        if (! is_string($ref) || $ref === '' || strlen($ref) > 128 || preg_match('/[\s\p{C}]/u', $ref) !== 0) {
            return new DebitResultDTO('invalid_response', null);
        }

        return new DebitResultDTO('S1000', $ref);
    }
}
