<?php
require 'db.php';

// Dashboard Statistics
$totalItems = $conn->query("SELECT COUNT(*) FROM fashion_items")->fetchColumn();
$totalQuantity = $conn->query("SELECT SUM(quantity) FROM fashion_items")->fetchColumn();
$totalValue = $conn->query("SELECT SUM(quantity * price) FROM fashion_items")->fetchColumn();

// Search
$search = $_GET['search'] ?? '';

$stmt = $conn->prepare("
SELECT *
FROM fashion_items
WHERE item_name LIKE ?
OR category LIKE ?
ORDER BY id DESC
");

$stmt->execute(["%$search%", "%$search%"]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Fashion Inventory System</h1>

<div class="cards">

    <div class="card">
        <h3>Total Items</h3>
        <p><?= $totalItems ?></p>
    </div>

    <div class="card">
        <h3>Total Quantity</h3>
        <p><?= $totalQuantity ?: 0 ?></p>
    </div>

    <div class="card">
        <h3>Inventory Value</h3>
        <p>₦<?= number_format($totalValue ?: 0, 2) ?></p>
    </div>

</div>

<form method="GET">
    <input
        type="text"
        name="search"
        placeholder="Search by item or category..."
        value="<?= htmlspecialchars($search) ?>">

    <button type="submit">Search</button>
</form>

<br>

<div class="add-btn">
    <a href="add.php">
        <button>Add New Item</button>
    </a>
</div>

<br><br>

<table>

    <tr>
        <th>ID</th>
        <th>Item Name</th>
        <th>Category</th>
        <th>Size</th>
        <th>Quantity</th>
        <th>Price (₦)</th>
        <th>Date Added</th>
        <th>Actions</th>
    </tr>

    <?php if(count($items) > 0): ?>

        <?php foreach($items as $item): ?>

        <tr>

            <td><?= $item['id']; ?></td>

            <td><?= htmlspecialchars($item['item_name']); ?></td>

            <td><?= htmlspecialchars($item['category']); ?></td>

            <td><?= htmlspecialchars($item['size']); ?></td>

            <td><?= $item['quantity']; ?></td>

            <td>₦<?= number_format($item['price'],2); ?></td>

            <td><?= $item['created_at']; ?></td>

            <td>

                <a class="edit-btn"
                href="edit.php?id=<?= $item['id']; ?>">
                Edit
                </a>

                <a class="delete-btn"
                href="delete.php?id=<?= $item['id']; ?>"
                onclick="return confirm('Are you sure you want to delete this item?');">
                Delete
                </a>

            </td>

        </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>

            <td colspan="8">
                No items found.
            </td>

        </tr>

    <?php endif; ?>

</table>

 <script src="script.js"></script>
</body>
</html>