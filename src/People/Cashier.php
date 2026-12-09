<?php

declare(strict_types=1);

namespace FoodService\People;

use FoodService\Orders\FoodOrder;
use FoodService\Orders\Invoice;
use FoodService\Restaurant;

class Cashier extends Employee
{
    /** @param string[] $categories */
    public function generateOrder(array $categories, Restaurant $restaurant): FoodOrder
    {
        $menu = $restaurant->getMenu();
        $items = [];

        // 現状メニューやカテゴリーが少ないので二重ループで許容
        foreach ($categories as $category) {
            foreach($menu as $item) {
                if ($category === $item::getCategory()) {
                    $items[] = $item; 
                }
            }
        }
        
        return new FoodOrder($items);
    }

    public function generateInvoice(FoodOrder $order): Invoice
    {
        $items = $order->getItems();

        $totalPrice = 0.0;
        $estimatedTimeInMinutes = count($items) * 3;    // １品の料理時間を３分とする
        $orderTime = $order->getOrderTime();

        foreach($items as $item) {
            $totalPrice += $item->getPrice();
        }

        return new Invoice(
            $totalPrice,
            $orderTime,
            $estimatedTimeInMinutes
        );
    }
}