<?php

declare(strict_types=1);

namespace FoodService\People;

abstract class Person
{
    public function __construct(
        private string $name,
        private int $age,
        private string $address
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }
}