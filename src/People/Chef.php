<?php

declare(strict_types=1);

namespace FoodService\People;

use FoodService\Orders\FoodOrder;

class Chef extends Employee
{
    public function prepareFood(FoodOrder $order): string
    {
        $foodNames = [];

        foreach($order->getItems() as $item) {
            $foodNames[] = $item->getName();
        }

        return "Chef {$this->getName()} cooked " . implode(',', $foodNames) . '.';
    }
}