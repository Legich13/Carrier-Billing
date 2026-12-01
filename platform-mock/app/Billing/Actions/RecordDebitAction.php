<?php

declare(strict_types=1);

namespace App\Billing\Actions;

use App\Billing\DTO\DirectDebitDTO;
use App\Billing\DTO\DirectDebitResultDTO;
use App\Billing\Infrastructure\Persistence\EloquentDebitRepository;
use Illuminate\Support\Facades\DB;

/** Фиксирует отдельный запрос и эффект оплаты атомарно в журнале оператора. */
final readonly class RecordDebitAction
{
    public function __construct(private EloquentDebitRepository $debits) {}

    /** Проверяет ключ и создаёт одну попытку под локальной транзакцией. */
    public function execute(DirectDebitDTO $request): DirectDebitResultDTO
    {
        return DB::transaction(fn (): DirectDebitResultDTO => $this->debits->record($request));
    }
}
