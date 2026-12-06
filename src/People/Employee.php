<?php

declare(strict_types=1);

namespace FoodService\People;

class Employee extends Person
{
    public function __construct(
        string $name,
        int $age,
        string $address,
        private int $employeeId,
        private float $salary
    ) {
        parent::__construct($name, $age, $address);
    }
}