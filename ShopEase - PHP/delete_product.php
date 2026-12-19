
<?php
require_once 'db_connect.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid product ID.");
}

$id = (int) $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: admin_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product - ShopEase</title>
</head>
<body>

<h2>Confirm Product Deletion</h2>

<p>Are you sure you want to delete this product?</p>

<form method="POST">
    <button type="submit">Yes, Delete</button>
</form>

<br>

<a href="admin_products.php">Cancel</a>

</body>
</html>
