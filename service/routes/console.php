<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;

Schedule::command('daily-pass:charge')->everyTenSeconds();
