<?php

declare(strict_types=1);

namespace FoodService\FoodItems;

abstract class FoodItem 
{
    public function __construct(
        private string $name,
        private string $description,
        private float $price
    ) {
    }

    public static function getCategory(): string
    {
        return static::CATEGORY;    // 呼び出し元のクラス定数を返す
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}