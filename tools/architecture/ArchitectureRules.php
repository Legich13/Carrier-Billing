<?php

declare(strict_types=1);

namespace DailyPass\Architecture;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\Int_;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\NodeVisitor\ParentConnectingVisitor;
use PhpParser\ParserFactory;
use RuntimeException;

final class ArchitectureRules
{
    private const MODEL_SECTIONS = [
        'Название модели', 'Назначение', 'Бизнес-процесс', 'Источник проверки',
        'Жизненный цикл', 'Таблица', 'Ключи', 'Связи модели',
    ];

    /** @return list<string> */
    public static function inspect(string $source): array
    {
        $parser = (new ParserFactory)->createForNewestSupportedVersion();
        $nodes = (new NodeTraverser(new NameResolver, new ParentConnectingVisitor))->traverse($parser->parse($source) ?? []);
        $finder = new NodeFinder;
        $errors = [];
        foreach ($finder->findInstanceOf($nodes, ClassLike::class) as $type) {
            if (! isset($type->namespacedName)) {
                continue;
            }
            $name = $type->namespacedName->toString();
            $parts = explode('\\', $name);
            $role = $parts[2] ?? '';
            $delivery = in_array($parts[1] ?? '', ['Http', 'Jobs'], true);
            $model = ($parts[1] ?? '') === 'Models';
            $seeder = str_starts_with($name, 'Database\\Seeders\\');
            $business = $delivery || in_array($role, ['Actions', 'Services', 'DTO'], true);
            if (! $business && ! $model && ! $seeder && ! in_array($role, ['Contracts', 'Infrastructure'], true)) {
                continue;
            }

            $doc = $type->getDocComment()?->getText() ?? '';
            if (! self::describes($doc)) {
                $errors[] = "[ARCH-ENF-001] $name: PHPDoc класса с описанием его назначения";
            }
            if ($model) {
                foreach (self::MODEL_SECTIONS as $section) {
                    if (! str_contains($doc, $section)) {
                        $errors[] = "[ARCH-ENF-001] $name: отсутствует раздел «$section»";
                    }
                }
            }
            foreach ($type->getMethods() as $method) {
                $methodName = $method->name->toString();
                if ($method->isPublic() && $methodName !== '__construct'
                    && ! self::describes($method->getDocComment()?->getText() ?? '')) {
                    $errors[] = "[ARCH-ENF-001] $name::$methodName(): PHPDoc публичного метода";
                }
            }
            if ($role === 'DTO' && ! ($type instanceof Class_ && $type->isFinal() && $type->isReadonly())) {
                $errors[] = "[ARCH-BE-003] $name: DTO должен быть final readonly";
            }
            if (! $business) {
                continue;
            }
            $health = $name === 'App\\Http\\Controllers\\HealthController';
            foreach ($finder->findInstanceOf($type->stmts, Name::class) as $reference) {
                $dependency = $reference->toString();
                if ($health && in_array($dependency, ['Illuminate\\Support\\Facades\\DB', 'DB', 'Illuminate\\Support\\Facades\\Redis', 'Redis'], true)
                    && ! self::diagnosticRead($reference)) {
                    $errors[] = "[ARCH-BE-002] $name: допустимы только чтение истории миграций и Redis PING (строка {$reference->getStartLine()})";
                }
                // A local feature read model may inject its concrete repository.
                $localRepository = in_array($role, ['Services', 'Actions'], true)
                    && str_starts_with($dependency, 'App\\'.$parts[1].'\\Infrastructure\\Persistence\\')
                    && str_ends_with($dependency, 'Repository');
                if (str_starts_with($dependency, 'App\\Models\\')
                    || str_starts_with($dependency, 'Illuminate\\Database\\')
                    || (! $localRepository && str_contains($dependency, '\\Infrastructure\\Persistence\\'))
                    || $dependency === 'PDO') {
                    $errors[] = "[ARCH-BE-002] $name: $dependency относится к persistence (строка {$reference->getStartLine()})";
                }
                if (str_contains($dependency, '\\Infrastructure\\Http\\')
                    || str_starts_with($dependency, 'Illuminate\\Http\\Client\\')
                    || $dependency === 'Illuminate\\Support\\Facades\\Http') {
                    $errors[] = "[ARCH-DI-001] $name: внедряйте контракт интеграции. Конкретный HTTP-адаптер: $dependency";
                }
                if ($delivery && str_ends_with($dependency, 'Repository') && ($parts[1] ?? '') === 'Http') {
                    $errors[] = "[ARCH-BE-001] $name: HTTP-слой вызывает прикладной сценарий, репозиторий $dependency";
                }
            }
            foreach ($finder->findInstanceOf($type->stmts, Expr::class) as $expr) {
                if (! $health && $expr instanceof Expr\StaticCall && $expr->class instanceof Name
                    && in_array($expr->class->toString(), ['Illuminate\\Support\\Facades\\DB', 'DB'], true)
                    && ! ($role === 'Actions' && $expr->name instanceof Node\Identifier && $expr->name->toString() === 'transaction')) {
                    $errors[] = "[ARCH-BE-002] $name: запрос DB вне persistence (строка {$expr->getStartLine()})";
                }
                if (($expr instanceof Expr\MethodCall || $expr instanceof Expr\NullsafeMethodCall)
                    && $expr->name instanceof Node\Identifier && in_array($expr->name->toString(), ['lockForUpdate', 'sharedLock'], true)) {
                    $errors[] = "[ARCH-BE-002] $name: блокировка вне persistence (строка {$expr->getStartLine()})";
                }
                if (self::selectsProfile($expr)) {
                    $errors[] = "[ARCH-DI-001] $name: профиль подключения выбирает конфигурация (строка {$expr->getStartLine()})";
                }
            }
        }

        return array_values(array_unique($errors));
    }

    /** Разрешает только целиком распознанную диагностическую цепочку, включая её аргументы. */
    private static function diagnosticRead(Name $facade): bool
    {
        $call = $facade->getAttribute('parent');
        if (! $call instanceof Expr\StaticCall || $call->class !== $facade) {
            return false;
        }

        $steps = [];
        do {
            if (! $call->name instanceof Node\Identifier) {
                return false;
            }
            $step = [$call->name->toString()];
            foreach ($call->args as $argument) {
                if (! $argument instanceof Node\Arg || $argument->name !== null || $argument->unpack || $argument->byRef
                    || ! ($argument->value instanceof String_ || $argument->value instanceof Int_)) {
                    return false;
                }
                $step[] = $argument->value->value;
            }
            $steps[] = $step;
            $parent = $call->getAttribute('parent');
            if (! $parent instanceof Expr\MethodCall || $parent->var !== $call) {
                break;
            }
            $call = $parent;
        } while (true);

        if (! ($parent instanceof Node\Stmt\Expression || $parent instanceof Node\Stmt\Return_)) {
            return false;
        }

        if ($facade->getLast() === 'Redis') {
            return $steps === [['connection'], ['command', 'ping']];
        }

        return $steps === [['table', 'migrations'], ['exists']]
            || $steps === [['table', 'migrations'], ['limit', 1], ['value', 'id']];
    }

    private static function describes(string $doc): bool
    {
        foreach (explode("\n", $doc) as $line) {
            $line = trim($line, "/ *\t\r");
            if (! str_starts_with($line, '@') && preg_match('/\p{Cyrillic}/u', $line) === 1) {
                return true;
            }
        }

        return false;
    }

    private static function selectsProfile(Expr $expr): bool
    {
        if ($expr instanceof Expr\FuncCall && $expr->name instanceof Name) {
            $function = $expr->name->toString();
            if (in_array($function, ['env', 'getenv'], true)) {
                return true;
            }
            if ($function === 'config') {
                return self::profileArgument($expr);
            }
        }
        if (($expr instanceof Expr\MethodCall || $expr instanceof Expr\StaticCall)
            && $expr->name instanceof Node\Identifier) {
            return $expr->name->toString() === 'environment'
                || (in_array($expr->name->toString(), ['get', 'string'], true) && self::profileArgument($expr));
        }
        if ($expr instanceof Expr\ArrayDimFetch && $expr->var instanceof Expr\Variable
            && in_array($expr->var->name, ['_ENV', '_SERVER'], true)) {
            return $expr->dim instanceof String_ && ($expr->dim->value === 'APP_ENV' || str_starts_with($expr->dim->value, 'CARRIER_'));
        }

        return false;
    }

    private static function profileArgument(Expr\CallLike $call): bool
    {
        $argument = $call->args[0] ?? null;
        if (! $argument instanceof Node\Arg || ! $argument->value instanceof String_) {
            return false;
        }

        $key = $argument->value->value;

        return $key === 'app.env' || $key === 'carrier' || str_starts_with($key, 'carrier.');
    }

    /** @return array<string, list<string>> */
    public static function registry(string $path, string $app): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("Отсутствует реестр моделей $path");
        }

        $records = [];
        foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
            $cells = array_map(static fn (string $cell): string => trim($cell, " \t`"), explode('|', trim($line, " |\t")));
            if ($cells[0] !== $app) {
                continue;
            }
            if (count($cells) !== 7) {
                throw new RuntimeException("Реестр $app: требуется семь колонок на строку");
            }
            $name = str_contains($cells[1], '\\') ? $cells[1] : 'App\\Models\\'.$cells[1];
            if (isset($records[$name])) {
                throw new RuntimeException("Две строки реестра для $name в $app");
            }
            $records[$name] = $cells;
        }

        return $records;
    }

    /** @param list<string>|null $record
     * @return list<string>
     */
    public static function modelErrors(Model $model, ?array $record, string $root): array
    {
        $class = $model::class;
        $errors = [];
        if (! method_exists($class, 'factory')) {
            $errors[] = "$class: отсутствует фабрика";
        }
        if ($record === null) {
            $errors[] = "$class: модель отсутствует в реестре";

            return $errors;
        }

        [, , $table, $migration, $repository, $factory, $test] = $record;
        if ($model->getTable() !== $table || ! str_contains((new \ReflectionClass($model))->getDocComment() ?: '', $table)) {
            $errors[] = "$class: таблица модели, PHPDoc и реестр должны совпадать";
        }
        $app = basename($root);
        foreach ([[$migration, 'database/migrations'], [$repository, 'app'], [$factory, 'database/factories'], [$test, 'tests']] as [$file, $dir]) {
            $absolute = realpath(dirname($root).'/'.$file);
            if (! str_starts_with($file, "$app/$dir/") || ! str_ends_with($file, '.php')
                || $absolute === false || ! str_starts_with($absolute, $root.'/'.$dir.'/') || ! is_file($absolute)) {
                $errors[] = "$class: некорректный путь реестра $file";
            }
        }
        if ($errors !== []) {
            return $errors;
        }

        $repositoryClass = 'App\\'.str_replace('/', '\\', substr($repository, strlen("$app/app/"), -4));
        if ((! interface_exists($repositoryClass) && ! class_exists($repositoryClass)) || ! is_a(app($repositoryClass), $repositoryClass)) {
            $errors[] = "$class: контейнер не разрешил репозиторий $repositoryClass";
        }
        $factoryClass = 'Database\\Factories\\'.str_replace('/', '\\', substr($factory, strlen("$app/database/factories/"), -4));
        $builder = $class::factory();
        if (! $builder instanceof $factoryClass || ! ($builder->createOne() instanceof $class)) {
            $errors[] = "$class: фабрика $factoryClass должна создать модель в PostgreSQL";
        }

        return $errors;
    }
}
