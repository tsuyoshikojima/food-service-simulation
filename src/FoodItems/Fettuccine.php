<?php

declare(strict_types=1);

namespace FoodService\FoodItems;

class Fettuccine extends FoodItem
{
    public const CATEGORY = 'pasta';

    public function __construct()
    {
        parent::__construct(
            'Fettuccine',
            'Flat, ribbon-shaped pasta',
            1000.0
        );
    }
}