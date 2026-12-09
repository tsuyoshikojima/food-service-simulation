<?php

declare(strict_types=1);

namespace FoodService\People;

use FoodService\Orders\Invoice;
use FoodService\Restaurant;

class Customer extends Person
{
    /** @return string[] */
    public function interestedCategories(Restaurant $restaurant): array
    {
        $menu = $restaurant->getMenu();
        $categories = [];

        foreach ($menu as $item) {
            $categories[] = $item::getCategory();
        }

        $categories = array_unique($categories);

        if (empty($categories)) {
            return [];
        }

        $count = random_int(1, count($categories));

        shuffle($categories);

        return array_slice($categories, 0, $count);
    }

    /** @param string[] $categories */
    public function order(Restaurant $restaurant, array $categories): Invoice
    {
        return $restaurant->order($categories);
    }
}