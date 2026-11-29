<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;
use PizzaLibrary\Pizza;
use PizzaLibrary\PizzaStore;

class MyPizzaStore extends PizzaStore
{
    protected function createPizza(string $type): Pizza
    {
        return match ($type) {
            'pepperoni' => new PepperoniPizza(),
            'cheese' => new CheesePizza(),
            'hawaiian' => new HawaiianPizza(),
            default => throw new InvalidArgumentException("Неизвестный тип пиццы: {$type}"),
        };
    }
}
