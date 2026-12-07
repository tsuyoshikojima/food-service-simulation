<?php

declare(strict_types=1);

namespace FoodService\FoodItems;

class HawaiianPizza extends FoodItem 
{
    public const CATEGORY = 'pizza';

    public function __construct()
    {
        parent::__construct(
            'Hawaiian Pizza',
            'Pizza with pineapple and ham',
            1200.0
        );
    }
}