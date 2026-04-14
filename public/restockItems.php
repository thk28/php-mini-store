<?php


$items = require __DIR__ . '/../src/Data/items.php';
require __DIR__ . '/../src/Helpers/functions.php';


$restockItems = array_filter($items, function($item) {
    return $item['quantity'] === 0;
});

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Items</title>
</head>
<body>
    <h1>Mini Store Restock Item List</h1>

    <?php foreach ($restockItems as $item): ?>
        <div style="margin-bottom: 16px; padding: 8px; border: 1px solid #ccc;">
            <p><strong>Name:</strong> <?php echo formatItemName($item['name']); ?></p>
            <p><strong>Origin:</strong> <?php echo $item['origin']; ?></p>
            <p><strong>Category:</strong> <?php echo $item['category']; ?></p>
            <p><strong>Price:</strong> <?php echo $item['price']; ?></p>
            <p><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
