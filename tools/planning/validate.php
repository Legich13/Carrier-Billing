<?php

declare(strict_types=1);

use DailyPass\Planning\FastPlanValidator;

require_once __DIR__.'/FastPlanValidator.php';

$options = [];
$target = null;
foreach (array_slice($argv, 1) as $argument) {
    if ($argument === '--all') {
        $name = 'all';
        $value = true;
    } elseif (preg_match('/^--(root|phase|protocol)=(.*)$/D', $argument, $match) === 1) {
        [, $name, $value] = $match;
    } elseif ($target === null && !str_starts_with($argument, '-')) {
        $target = $argument;
        continue;
    } else {
        fwrite(STDERR, "Usage: validate.php <plan/ID|--all> [--root=PATH] [--phase=current|000..007] [--protocol=plan_mode]\n");
        exit(2);
    }
    if (array_key_exists($name, $options)) {
        fwrite(STDERR, "Repeated option: --{$name}\n");
        exit(2);
    }
    $options[$name] = $value;
}

$result = (new FastPlanValidator())->validate(
    $options['root'] ?? getcwd(),
    $target,
    $options['all'] ?? false,
    $options['phase'] ?? 'current',
    $options['protocol'] ?? null,
);
$code = 0;
foreach ($result['errors'] as $error) {
    printf("ERROR %s %s#%s: %s\n", $error['code'], $error['path'], $error['pointer'], $error['message']);
    $code = max($code, str_starts_with($error['code'], 'FPV-CLI-') ? 2 : 1);
}
printf("SUMMARY plans=%d errors=%d\n", $result['plans'], count($result['errors']));
exit($code);
