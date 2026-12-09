<?php

declare(strict_types=1);

spl_autoload_register(function(string $className): void {
    $prefix = 'FoodService\\';

    if (!str_starts_with($className, $prefix)) {
        return;
    }

    $relativeClass = substr($className, strlen($prefix)); 

    $filepath =  __DIR__ 
        . '/src/' 
        . str_replace('\\', '/', $relativeClass) 
        . '.php';

    if (file_exists($filepath)) {
        require_once $filepath;
    }
});