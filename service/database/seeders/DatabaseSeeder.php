<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;

/**
 * Наполняет только базу своего приложения. Списки сидеров в config/seeding.php
 * упорядочены по зависимостям. Дочерние сидеры сохраняют созданные ранее данные.
 */
final class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Вызывает обязательные сидеры в каждом окружении, демонстрационные — для локального mock и тестов. */
    public function run(): void
    {
        $this->call(Config::array('seeding.required'));

        $environment = Config::string('app.env');
        $demo = Config::get('seeding.demo_enabled') ?? ($environment === 'local');
        if (Config::string('carrier.driver') === 'mock'
            && in_array($environment, ['local', 'testing'], true)
            && filter_var($demo, FILTER_VALIDATE_BOOL)) {
            $this->call(Config::array('seeding.demo'));
        }
    }
}
