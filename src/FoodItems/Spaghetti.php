<?php

declare(strict_types=1);

namespace FoodService\FoodItems;

class Spaghetti extends FoodItem
{
    public const CATEGORY = 'pasta';

    public function __construct()
    {
        parent::__construct(
            'Spaghetti',
            'Pasta with tomato sauce',
            990.0
        );
    }
}