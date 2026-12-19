
<?php

require_once 'db_connect.php';

$sql = "SELECT * FROM products ORDER BY id ASC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    
    <title>ShopEase - Products</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>

    <h1>ShopEase</h1>

    <nav>
        <a href="index.html">Home</a>
        <a href="products.php">Products</a>
        <a href="about.html">About Us</a>
        <a href="contact.php">Contact Us</a>
        <a href="#cart">Cart (<span id="cartCount">0</span>)</a>
        <button onclick="darkMode()">Dark Mode</button>
    </nav>

</header>

<section class="product-page">

    <h2>Our Products</h2>

    <!-- Search -->

    <input type="text"
           id="search"
           placeholder="Search product">

    <!-- Category Filter -->

    <div class="buttons">

        <button onclick="filterProducts('all')">All</button>

        <button onclick="filterProducts('electronics')">
            Electronics
        </button>

        <button onclick="filterProducts('clothing')">
            Clothing
        </button>

        <button onclick="filterProducts('accessories')">
            Accessories
        </button>

    </div>

    <!-- Dynamic Products from Database -->

    <div class="products">

        <?php foreach ($products as $product) { ?>

            <div class="card"
                 data-category="<?php echo htmlspecialchars($product['category']); ?>"
                 data-name="<?php echo htmlspecialchars($product['name']); ?>"
                 data-price="<?php echo htmlspecialchars($product['price']); ?>"
                 data-description="<?php echo htmlspecialchars($product['description']); ?>">

                <img src="images/<?php echo rawurlencode($product['image']); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>">

                <h3><?php echo htmlspecialchars($product['name']); ?></h3>

                <p><?php echo htmlspecialchars($product['description']); ?></p>

                <p>₹<?php echo htmlspecialchars($product['price']); ?></p>

                <button onclick='addCart(<?php echo json_encode($product['name']); ?>, <?php echo (float)$product['price']; ?>)'>
                    Add to Cart
                </button>

                <button onclick="showDetails(this)">
                    View Details
                </button>

                <button onclick='addWishlist(<?php echo json_encode($product['name']); ?>)'>
                    Wishlist
                </button>

            </div>

        <?php } ?>

    </div>

    <!-- Cart -->

    <h2 id="cart">My Cart</h2>

    <div id="cartItems">
        Your cart is empty.
    </div>

    <h3 id="total">
        Total: ₹0
    </h3>

    <!-- Wishlist -->

    <h2>My Wishlist</h2>

    <div id="wishlist">
        Wishlist is empty.
    </div>

</section>

<!-- Product Details Popup -->

<div id="popup" class="popup">

    <div class="popup-box">

        <h2 id="popupName"></h2>

        <p id="popupDescription"></p>

        <p id="popupPrice"></p>

        <button onclick="closePopup()">Close</button>

    </div>

</div>

<button id="topButton" onclick="backToTop()">↑ Top</button>

<footer>

    <p>© 2026 ShopEase</p>

    <p>Facebook | Instagram | Twitter</p>

</footer>

<script src="script.js"></script>

</body>
</html>
