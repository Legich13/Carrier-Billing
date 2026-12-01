<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MockDebitSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Название модели: MockDebitSetting.
 * Назначение: задаёт ответ оператора на следующее списание.
 * Бизнес-процесс: демонстрация всех классов отказа F3.
 * Источник проверки: platform-mock/tests/Feature/DatabaseSeederTest.php.
 * Жизненный цикл: инициализируется по ключу, затем меняется командой mock:debit-code.
 * Таблица: mock_debit_settings.
 * Ключи: name уникален.
 * Связи модели: глобальная настройка независима от отдельной попытки.
 *
 * @property string $name
 * @property string $status_code
 */
final class MockDebitSetting extends Model
{
    /** @use HasFactory<MockDebitSettingFactory> */
    use HasFactory;

    protected $table = 'mock_debit_settings';

    protected $guarded = [];
}
