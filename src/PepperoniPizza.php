<?php

declare(strict_types=1);

namespace App;

use PizzaLibrary\Pizza;

class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Пепперони';
        $this->sauce = 'Томатный соус';
        $this->toppings = ['Пепперони', 'Сыр Моцарелла', 'Орегано'];
    }
}
