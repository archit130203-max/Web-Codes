
<?php
require_once 'db_connect.php';

$sql = "SELECT * FROM products ORDER BY id DESC";
$stmt = $conn->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products - ShopEase</title>
</head>
<body>

<h2>ShopEase - Manage Products</h2>

<a href="add_product.php">Add New Product</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Description</th>
    <th>Image</th>
    <th>Action</th>
</tr>

<?php foreach ($products as $product) { ?>

<tr>
    <td><?php echo htmlspecialchars($product['id']); ?></td>
    <td><?php echo htmlspecialchars($product['name']); ?></td>
    <td><?php echo htmlspecialchars($product['category']); ?></td>
    <td>₹<?php echo htmlspecialchars($product['price']); ?></td>
    <td><?php echo htmlspecialchars($product['description']); ?></td>
    <td><?php echo htmlspecialchars($product['image']); ?></td>

    <td>
    <a href="edit_product.php?id=<?php echo $product['id']; ?>">
        Edit
    </a>

    |

    <a href="delete_product.php?id=<?php echo $product['id']; ?>">
        Delete
    </a>
</td>
</tr>

<?php } ?>

</table>

</body>
</html>
