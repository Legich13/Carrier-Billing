<?php

declare(strict_types=1);

arch('контроллеры зависят от прикладных слоёв')
    ->expect('App\Http\Controllers')
    ->not->toUse(['App\Models', 'Illuminate\Database\Eloquent\Model', 'App\Infrastructure\Persistence']);

arch('приложение использует строгую типизацию')
    ->expect('App')
    ->toUseStrictTypes();
