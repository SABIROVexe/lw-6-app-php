<?php

declare(strict_types=1);

namespace App;

use PizzaLibrary\Pizza;

class CheesePizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Четыре сыра';
        $this->sauce = 'Сливочный соус';
        $this->toppings = ['Моцарелла', 'Пармезан', 'Дорблю', 'Чеддер'];
    }
}
