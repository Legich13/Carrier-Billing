<?php

declare(strict_types=1);

use DailyPass\Architecture\ArchitectureRules;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

require_once __DIR__.'/ArchitectureRules.php';

test('обнаруживает нарушение границы и допускает согласованные исключения', function (
    string $namespace,
    string $declaration,
    ?string $diagnostic,
): void {
    $errors = ArchitectureRules::inspect("<?php namespace {$namespace}; {$declaration}");
    if ($diagnostic === null) {
        expect($errors)->toBe([]);
    } else {
        expect(implode("\n", $errors))->toContain($diagnostic);
    }
})->with(require __DIR__.'/fixtures.php');

test('проверяет документацию и зависимости всех прикладных классов и сидеров', function (): void {
    $errors = [];
    foreach ([app_path(), database_path('seeders')] as $directory) {
        foreach (File::allFiles($directory) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            foreach (ArchitectureRules::inspect($file->getContents()) as $error) {
                $errors[] = substr($file->getPathname(), strlen(dirname(base_path())) + 1).': '.$error;
            }
        }
    }
    expect($errors)->toBe([]);
});

test('обнаруживает предметную модель без фабрики и записи в реестре', function (): void {
    $model = new class extends Model {};
    $errors = ArchitectureRules::modelErrors($model, null, base_path());
    expect(implode("\n", $errors))->toContain('фабрик', 'реестр');
});

test('сверяет предметные таблицы, реестр моделей и создание записей фабриками в PostgreSQL', function (): void {
    $root = dirname(base_path());
    $records = ArchitectureRules::registry($root.'/docs/backend/model-business-evidence.md', basename(base_path()));
    $tables = array_values(array_diff(Schema::getTableListing('public', false), ['migrations', 'failed_jobs']));
    $models = [];
    $errors = [];
    foreach (File::allFiles(app_path('Models')) as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }

        $name = 'App\\Models\\'.str_replace('/', '\\', substr($file->getRelativePathname(), 0, -4));
        if (! is_subclass_of($name, Model::class) || (new ReflectionClass($name))->isAbstract()) {
            continue;
        }

        $model = new $name;
        $models[$name] = $model->getTable();
        array_push($errors, ...ArchitectureRules::modelErrors($model, $records[$name] ?? null, base_path()));
    }
    expect($errors)->toBe([])
        ->and(array_keys($records))->toEqualCanonicalizing(array_keys($models))
        ->and(array_values($models))->toEqualCanonicalizing($tables);
});

test('сверяет пути приложения и уникальность его операций в OpenAPI', function (): void {
    $paths = Pest\Laravel\getJson('/api/docs/openapi.json')->assertOk()->json('paths');
    $ids = [];
    foreach ($paths as $operations) {
        foreach ($operations as $operation) {
            if (isset($operation['operationId'])) {
                $ids[] = $operation['operationId'];
            }
        }
    }
    foreach (Route::getRoutes() as $route) {
        if (! str_starts_with($route->getActionName(), 'App\\Http\\Controllers\\')) {
            continue;
        }
        foreach (array_diff($route->methods(), ['HEAD']) as $method) {
            $path = '/'.ltrim($route->uri(), '/');
            $operation = $paths[$path][strtolower($method)] ?? [];
            expect($operation['operationId'] ?? null)->toBeString()->not->toBe('')
                ->and(array_count_values($ids)[$operation['operationId']])->toBe(1)
                ->and($operation['responses'] ?? [])->not->toBeEmpty();
        }
    }
    $app = basename(base_path());
    $health = $paths['/up']['get'];
    expect($health['operationId'])->toBe($app.'.health');
    foreach ([200 => 'ok', 503 => 'unavailable'] as $code => $status) {
        $schema = $health['responses'][$code]['content']['application/json']['schema'];
        expect($schema['required'])->toEqualCanonicalizing(['application', 'status'])
            ->and($schema['properties']['application'])->toMatchArray(['type' => 'string', 'const' => $app])
            ->and($schema['properties']['status'])->toMatchArray(['type' => 'string', 'const' => $status]);
    }
});
