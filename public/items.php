<?php


$items = require __DIR__ . '/../src/Data/items.php';
require __DIR__ . '/../src/Helpers/functions.php';


$totalItems = count($items);
$totalQuantity = getTotalQuantity($items);
$availableItems = getAvailableItems($items);
$availableCount = count($availableItems);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Items</title>
</head>
<body>
    <h1>Mini Store Items</h1>


    <h2>Statistics</h2>
    <ul>
        <li>Total items: <?php echo $totalItems; ?></li>
        <li>Total quantity: <?php echo $totalQuantity; ?></li>
        <li>Available items: <?php echo $availableCount; ?></li>
    </ul>


    <h2>Item List</h2>


    <?php foreach ($items as $item): ?>
        <div style="margin-bottom: 16px; padding: 8px; border: 1px solid #ccc;">
            <p><strong>Name:</strong> <?php echo formatItemName($item['name']); ?></p>
            <p><strong>Origin:</strong> <?php echo $item['origin']; ?></p>
            <p><strong>Category:</strong> <?php echo $item['category']; ?></p>
            <p><strong>Price:</strong> <?php echo $item['price']; ?></p>
            <p><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
            <p><strong>Status:</strong> <?php echo getStockStatus($item['quantity']); ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
