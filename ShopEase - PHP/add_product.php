
<?php
require_once 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $category = trim($_POST["category"]);
    $price = $_POST["price"];
    $description = trim($_POST["description"]);
    $image = trim($_POST["image"]);

    if ($name == "" || $category == "" || $price == "" || $description == "") {

        $message = "Please fill all required fields.";

    } elseif (!is_numeric($price) || $price <= 0) {

        $message = "Please enter a valid price.";

    } else {

        $sql = "INSERT INTO products
                (name, category, price, description, image)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $name,
            $category,
            $price,
            $description,
            $image
        ]);

        $message = "Product added successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - ShopEase</title>
</head>
<body>

<h2>Add New Product</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Product Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Category</label><br>
    <select name="category" required>
        <option value="electronics">Electronics</option>
        <option value="clothing">Clothing</option>
        <option value="accessories">Accessories</option>
    </select><br><br>

    <label>Price</label><br>
    <input type="number" name="price" step="0.01" min="0.01" required><br><br>

    <label>Description</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Image Filename</label><br>
    <input type="text" name="image"><br><br>

    <button type="submit">Add Product</button>

</form>

<br>
<a href="admin_products.php">Back to Admin Products</a>

</body>
</html>
