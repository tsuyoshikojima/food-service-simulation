<?php

declare(strict_types=1);

namespace FoodService\Orders;

use DateTimeImmutable;
use FoodService\FoodItems\FoodItem;

class FoodOrder
{
    private DateTimeImmutable $orderTime;

    /** 
     * 注文を生成する
     * 
     * @params FoodItem[] $items 注文された料理の配列
    */
    public function __construct(
        private array $items
    ) {
        $this->orderTime = new DateTimeImmutable();
    }
}