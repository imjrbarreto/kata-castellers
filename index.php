<?php

$floors = (int) readline('Number of floors: ');
$people = (int) readline('People per floor: ');

if ($floors <= 0 || $people <= 0) {
    echo 'Both values must be greater than zero.' . PHP_EOL;
    exit;
}

$pinya = readline('Add pinya? (y/n): ') === 'y';
$forro = readline('Add forro? (y/n): ') === 'y';
$esposas = readline('Add esposas? (y/n): ') === 'y';

$maxExtra = max(
    $pinya ? 3 : 0,
    $forro && $floors >= 2 ? 2 : 0,
    $esposas && $floors >= 3 ? 1 : 0
);

for ($level = $floors; $level >= 1; $level--) {
    $extra = 0;

    if ($level === 1 && $pinya) {
        $extra = 3;
    }

    if ($level === 2 && $forro) {
        $extra = 2;
    }

    if ($level === 3 && $esposas) {
        $extra = 1;
    }

    $spaces = $maxExtra - $extra;
    $total = $people + 2 * $extra;

    echo str_repeat('  ', $spaces);
    echo str_repeat('T ', $total) . PHP_EOL;
}