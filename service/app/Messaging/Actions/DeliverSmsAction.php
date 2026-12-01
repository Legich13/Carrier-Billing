<?php

declare(strict_types=1);

namespace App\Messaging\Actions;

use App\Jobs\Messaging\SendPendingSms;
use App\Messaging\Contracts\CarrierSmsGateway;
use App\Messaging\Infrastructure\Persistence\SmsIntentRepository;
use Illuminate\Support\Facades\DB;

/** Выполняет одно зарегистрированное намерение MT и подбирает неопубликованные задания. */
final readonly class DeliverSmsAction
{
    public function __construct(private SmsIntentRepository $intents, private CarrierSmsGateway $carrier) {}

    /** Резервирует отправку до HTTP и никогда не повторяет неопределённую доставку. */
    public function execute(int $id, string $profile): void
    {
        $message = DB::transaction(fn () => $this->intents->claim($id, $profile));
        if ($message !== null) {
            $confirmed = $this->carrier->send($message);
            DB::transaction(fn () => $this->intents->finish($id, $confirmed));
        }
    }

    /** Возвращает в очередь незарезервированные MT после потери публикации. */
    public function recover(): void
    {
        foreach ($this->intents->pending() as $id) {
            SendPendingSms::dispatch($id, $this->intents->profile())->afterCommit();
        }
    }
}
