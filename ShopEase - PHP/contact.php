<!DOCTYPE html>
<html>
<head>
    <title>ShopEase - Contact Us</title>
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
        <a href="products.html">Cart (<span id="cartCount">0</span>)</a>
        <button onclick="darkMode()">Dark Mode</button>
    </nav>

</header>


<section class="contact">

    <h2>Contact Us</h2>


    
<form id="contactForm" action="process_contact.php" method="POST">

    <label>Full Name</label>
    <input type="text" id="name" name="name"
           placeholder="Enter your name" required>

    <label>Email Address</label>
    <input type="email" id="email" name="email"
           placeholder="Enter your email" required>

    <label>Phone Number</label>
    <input type="text" id="phone" name="phone"
           placeholder="Enter your phone number" required>

    <label>Subject</label>
    <input type="text" id="subject" name="subject"
           placeholder="Enter subject" required>

    <label>Message</label>
    <textarea id="message" name="message"
              placeholder="Enter your message" required></textarea>

    <br>

    <button type="submit">Submit</button>
    <button type="reset">Reset</button>

</form>


    <div class="contact-info">

        <h3>Contact Details</h3>

        <p>Address: Jammu, Jammu and Kashmir</p>

        <p>Email: shopease@gmail.com</p>

        <p>Phone: 9876543210</p>

    </div>

</section>


<button id="topButton" onclick="backToTop()">↑ Top</button>


<footer>
    <p>© 2026 ShopEase</p>
    <p>Facebook | Instagram | Twitter</p>
</footer>


<script src="script.js"></script>

</body>
</html>