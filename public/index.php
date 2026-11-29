<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\MyPizzaStore;

$store = new MyPizzaStore();

echo "=== Заказ 1 ===" . PHP_EOL;
$store->orderPizza('pepperoni');

echo PHP_EOL . "=== Заказ 2 ===" . PHP_EOL;
$store->orderPizza('cheese');

echo PHP_EOL . "=== Заказ 3 ===" . PHP_EOL;
$store->orderPizza('hawaiian');
