<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Subscriber;
use Illuminate\Database\Seeder;

/** Создаёт локальный демонстрационный адрес подписки единожды и сохраняет последующее отключение. */
final class DemoSubscriberSeeder extends Seeder
{
    /** Готовит начальный адрес демонстрации без согласия, списания и побочных HTTP-вызовов. */
    public function run(): void
    {
        Subscriber::query()->firstOrCreate(['profile' => 'mock', 'address' => 'tel:1000000000'], ['status' => 'INACTIVE', 'is_demo' => true]);
    }
}
