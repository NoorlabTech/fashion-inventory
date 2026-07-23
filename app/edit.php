<?php
require 'db.php';

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $size = $_POST['size'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $sql = "UPDATE fashion_items
            SET item_name=?, category=?, size=?, quantity=?, price=?
            WHERE id=?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$item_name, $category, $size, $quantity, $price, $id]);

    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM fashion_items WHERE id=?");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Fashion Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Fashion Item</h2>

<form method="POST">

    <label>Item Name</label><br>
    <input type="text" name="item_name"
        value="<?= htmlspecialchars($item['item_name']) ?>" required><br><br>

    <label>Category</label><br>
   <select name="category" required>
    <option value="Abaya" <?= $item['category'] == 'Abaya' ? 'selected' : '' ?>>Abaya</option>
    <option value="Kimono" <?= $item['category'] == 'Kimono' ? 'selected' : '' ?>>Kimono</option>
    <option value="Jilbab" <?= $item['category'] == 'Jilbab' ? 'selected' : '' ?>>Jilbab</option>
    <option value="Khimar" <?= $item['category'] == 'Khimar' ? 'selected' : '' ?>>Khimar</option>
    <option value="Prayer Wear" <?= $item['category'] == 'Prayer Wear' ? 'selected' : '' ?>>Prayer Wear</option>
    <option value="Two-Piece Set" <?= $item['category'] == 'Two-Piece Set' ? 'selected' : '' ?>>Two-Piece Set</option>
    <option value="Accessories" <?= $item['category'] == 'Accessories' ? 'selected' : '' ?>>Accessories</option>
    <option value="Others" <?= $item['category'] == 'Others' ? 'selected' : '' ?>>Others</option>
    </select><br><br>

    <label>Size</label><br>
    <input type="text" name="size"
        value="<?= htmlspecialchars($item['size']) ?>"
        placeholder="e.g. S, M, L, XL"><br><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity"
        value="<?= $item['quantity'] ?>" min="1" required><br><br>

    <label>Price (₦)</label><br>
    <input type="number" step="0.01" min="0"
        name="price"
        value="<?= $item['price'] ?>" required><br><br>

    <button type="submit">Update Item</button>

</form>

<br>

<a href="index.php">← Back to Inventory</a>

 <script src="script.js"></script>
</body>
</html>