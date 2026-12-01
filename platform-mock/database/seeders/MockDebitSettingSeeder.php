<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MockDebitSetting;
use Illuminate\Database\Seeder;

/** Создаёт обязательную операторскую настройку после миграций, сохраняя пользовательский режим при повторе. */
final class MockDebitSettingSeeder extends Seeder
{
    /** Вставляет единственный исходный код для профиля daily; не перезаписывает историю и выбранный ответ. */
    public function run(): void
    {
        MockDebitSetting::query()->firstOrCreate(['name' => 'daily'], ['status_code' => 'S1000']);
    }
}
