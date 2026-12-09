<?php

declare(strict_types=1);

use FoodService\FoodItems\CheeseBurger;
use FoodService\FoodItems\Fettuccine;
use FoodService\FoodItems\HawaiianPizza;
use FoodService\FoodItems\Spaghetti;
use FoodService\People\Cashier;
use FoodService\People\Chef;
use FoodService\People\Customer;
use FoodService\Restaurant;

require_once __DIR__ . '/autoload.php';

$hawaiianPizza = new HawaiianPizza();
$fettuccine = new Fettuccine();
$spaghetti = new Spaghetti();
$cheeseBurger = new CheeseBurger();

$jeffly = new Chef('Jeffly Alvarado', 34, 'Tokyo', 1, 350000.0);
$shinya = new Cashier('Shinya Tajima', 34, 'Osaka', 2, 280000.0);

$menu = [$hawaiianPizza, $fettuccine, $spaghetti, $cheeseBurger];
$employees = [$jeffly, $shinya];

$recuRestaurant = new Restaurant($menu, $employees);

$ken = new Customer('ken', 26, 'Hyogo');

$categories = $ken->interestedCategories($recuRestaurant);
$invoice = $ken->order($recuRestaurant, $categories);
echo $invoice;