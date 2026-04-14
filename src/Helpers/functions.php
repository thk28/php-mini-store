<?php


function getStockStatus(int $quantity): string
{
    if ($quantity <= 0) {
        return 'Out of stock';
    } elseif ($quantity <= 2) {
        return 'Low stock';
    }


    return 'Available';
}


function formatItemName(string $name): string
{
    return strtoupper($name);
}


function getTotalQuantity(array $items): int
{
    return array_reduce($items, function ($carry, $item) {
        return $carry + $item['quantity'];
    }, 0);
}


function getAvailableItems(array $items): array
{
    return array_values(array_filter($items, function ($item) {
        return $item['quantity'] > 0;
    }));
}
