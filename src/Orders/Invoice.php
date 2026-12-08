<?php

declare(strict_types=1);

namespace FoodService\Orders;

use DateTimeImmutable;

class Invoice
{
    public function __construct(
        private float $finalPrice,
        private DateTimeImmutable $orderTime,
        private int $estimatedTimeInMinutes
    ) {
    }

    // 文字列として返すことで、利用方法は呼び出し側に任せる
    public function __toString(): string
    {
        return "=====Invoice=====" . PHP_EOL
            . "Total price: {$this->finalPrice} yen" . PHP_EOL
            . "Order time: " . $this->orderTime->format('Y-m-d H:i:s') . PHP_EOL
            . "Estimated time: {$this->estimatedTimeInMinutes} minutes" . PHP_EOL;
    }
}