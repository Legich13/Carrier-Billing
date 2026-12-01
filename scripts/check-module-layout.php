<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$missing = [];
foreach (['service', 'platform-mock'] as $application) {
    $directories = ['app/Models', 'app/Providers', 'database/migrations', 'database/factories', 'database/seeders', 'tests/Architecture', 'tests/Feature', 'tests/Unit'];
    foreach (['Subscriptions', 'Billing', 'Messaging'] as $module) {
        foreach (['Actions', 'Services', 'Contracts', 'DTO', 'Infrastructure/Persistence', 'Infrastructure/Http'] as $layer) {
            $directories[] = "app/$module/$layer";
        }
        foreach (['Http/Controllers/Api', 'Http/Requests/Api', 'Http/Resources', 'Jobs'] as $layer) {
            $directories[] = "app/$layer/$module";
        }
    }
    foreach ($directories as $directory) {
        if (!is_dir("$root/$application/$directory")) {
            $missing[] = "$application/$directory";
        }
    }
}

if ($missing !== []) {
    fwrite(STDERR, "ARCH-MOD-001 — пропущены каталоги:\n".implode("\n", $missing)."\n");
    exit(1);
}

echo "ARCH-MOD-001 — дерево обоих Laravel-приложений проверено.\n";
