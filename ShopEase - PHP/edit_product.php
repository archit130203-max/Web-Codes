
<?php
require_once 'db_connect.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid product ID.");
}

$id = (int) $_GET['id'];
$message = "";

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $category = trim($_POST["category"]);
    $price = $_POST["price"];
    $description = trim($_POST["description"]);
    $image = trim($_POST["image"]);

    $categories = ["electronics", "clothing", "accessories"];

    if ($name == "" || !in_array($category, $categories) ||
        $price == "" || !is_numeric($price) || $price <= 0 ||
        $description == "") {

        $message = "Please enter valid product details.";

    } else {

        $sql = "UPDATE products
                SET name=?, category=?, price=?, description=?, image=?
                WHERE id=?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $name, $category, $price,
            $description, $image, $id
        ]);

        header("Location: admin_products.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product - ShopEase</title>
</head>
<body>

<h2>Edit Product</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    Product Name:<br>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($product['name']); ?>" required>
    <br><br>

    Category:<br>
    <select name="category" required>
        <option value="electronics" <?php if ($product['category']=="electronics") echo "selected"; ?>>Electronics</option>
        <option value="clothing" <?php if ($product['category']=="clothing") echo "selected"; ?>>Clothing</option>
        <option value="accessories" <?php if ($product['category']=="accessories") echo "selected"; ?>>Accessories</option>
    </select>
    <br><br>

    Price:<br>
    <input type="number" name="price" step="0.01" min="0.01"
           value="<?php echo htmlspecialchars($product['price']); ?>" required>
    <br><br>

    Description:<br>
    <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
    <br><br>

    Image Filename:<br>
    <input type="text" name="image"
           value="<?php echo htmlspecialchars($product['image']); ?>">
    <br><br>

    <button type="submit">Update Product</button>

</form>

<br>
<a href="admin_products.php">Back to Admin Products</a>

</body>
</html>
