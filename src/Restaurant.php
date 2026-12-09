<?php

declare(strict_types=1);

namespace FoodService;

use FoodService\Orders\Invoice;
use FoodService\FoodItems\FoodItem;
use FoodService\People\Cashier;
use FoodService\People\Chef;
use FoodService\People\Employee;
use RuntimeException;

class Restaurant
{
    /**
     * @param FoodItem[] $menu
     * @param Employee[] $employees
     */
    public function __construct(
        private array $menu,
        private array $employees
    ) {
    }

    /** @param string[] $categories */
    public function order(array $categories): Invoice
    {
        $cashier = null;
        $chef = null;

        foreach ($this->employees as $employee) {
            if ($employee instanceof Cashier) {
                $cashier = $employee;
            } elseif ($employee instanceof Chef) {
                $chef = $employee;
            }

            if ($cashier !== null && $chef !== null) {
                break;
            }
        }

        if ($cashier === null || $chef === null) {
            throw new RuntimeException('A cashier and a chef are required.');
        }

        $foodOrder = $cashier->generateOrder($categories, $this);
        echo $chef->prepareFood($foodOrder) . PHP_EOL;

        return $cashier->generateInvoice($foodOrder);
    }

    /** @return FoodItem[] */
    public function getMenu(): array
    {
        return $this->menu;
    }
}