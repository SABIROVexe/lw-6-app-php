<?php

declare(strict_types=1);

namespace App;

use PizzaLibrary\Pizza;

class HawaiianPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Гавайская';
        $this->sauce = 'Томатный соус';
        $this->toppings = ['Ветчина', 'Ананасы', 'Сыр Моцарелла'];
    }
}
