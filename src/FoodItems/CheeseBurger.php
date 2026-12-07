<?php

declare(strict_types=1);

namespace FoodService\FoodItems;

class CheeseBurger extends FoodItem
{
    public const CATEGORY = 'burger';

    public function __construct()
    {
        parent::__construct(
            'Cheese Burger',
            'A juicy beef patty topped with melted cheese',
            800.0
        );
    }
}