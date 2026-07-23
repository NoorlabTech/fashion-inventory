<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $size = $_POST['size'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $sql = "INSERT INTO fashion_items (item_name, category, size, quantity, price)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$item_name, $category, $size, $quantity, $price]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add New Fashion Item</h2>

<form method="POST">

    <label>Item Name</label><br>
    <input type="text" name="item_name" required><br><br>

    <label>Category</label><br>
<select name="category" required>
    <option value="">-- Select Category --</option>
    <option value="Abaya">Abaya</option>
    <option value="Kimono">Kimono</option>
    <option value="Jilbab">Jilbab</option>
    <option value="Khimar">Khimar</option>
    <option value="Prayer Wear">Prayer Wear</option>
    <option value="Two-Piece Set">Two-Piece Set</option>
    <option value="Accessories">Accessories</option>
    <option value="Others">Others</option>
</select><br><br>

    <label>Size</label><br>
    <input type="text" name="size" placeholder="e.g. S, M, L, XL"><br><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity" min="1" required><br><br>

    <label>Price (₦)</label><br>
    <input type="number" name="price" step="0.01" min="0" required><br><br>

    <button type="submit">Save Item</button>

</form>

<br>

<a href="index.php">← Back to Inventory</a>

 <script src="script.js"></script>
</body>
</html>