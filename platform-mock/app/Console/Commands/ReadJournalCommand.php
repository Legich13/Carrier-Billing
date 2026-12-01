<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Billing\Infrastructure\Persistence\EloquentDebitRepository;
use App\Messaging\Infrastructure\Persistence\EloquentSmsRepository;
use App\Subscriptions\Infrastructure\Persistence\EloquentSubscriptionRepository;
use Illuminate\Console\Command;
use Symfony\Component\Console\Output\OutputInterface;

/** Читает журналы mock для финансовой сверки одного абонента из локального CLI. */
final class ReadJournalCommand extends Command
{
    protected $signature = 'mock:journal {subscriberId}';

    protected $description = 'Показать состояние, число попыток, ссылки и тексты отправленных SMS';

    public function handle(EloquentSubscriptionRepository $subscriptions, EloquentDebitRepository $debits, EloquentSmsRepository $messages): int
    {
        $id = $this->argument('subscriberId');
        if ($id === '') {
            return self::INVALID;
        }
        $references = $debits->references($id);
        $journal = [
            ...$subscriptions->status($id),
            'debitAttempts' => $debits->countAttempts($id),
            'successfulDebits' => count($references),
            'referenceIds' => $references,
            'sms' => $messages->messages($id),
        ];
        $this->output->writeln(json_encode($journal, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE), OutputInterface::OUTPUT_RAW);

        return self::SUCCESS;
    }
}
