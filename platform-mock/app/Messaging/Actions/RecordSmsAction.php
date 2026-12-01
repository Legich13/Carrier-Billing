<?php

declare(strict_types=1);

namespace App\Messaging\Actions;

use App\Messaging\DTO\SendSmsDTO;
use App\Messaging\Infrastructure\Persistence\EloquentSmsRepository;
use Illuminate\Support\Facades\DB;

/** Фиксирует приём MT целиком, включая все переданные адреса. */
final readonly class RecordSmsAction
{
    public function __construct(private EloquentSmsRepository $messages) {}

    /** При ошибке одного получателя транзакция откатывает записи для всего запроса. */
    public function execute(SendSmsDTO $request): void
    {
        DB::transaction(fn () => $this->messages->record($request));
    }
}
