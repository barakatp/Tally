<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Tally Clothes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar" onmouseover="changeNavbarColor('hover')" onmouseout="changeNavbarColor('normal')">
    <div class="logo">Tally</div>
    
    <div class="search-bar">
        <input type="text" placeholder="Search for products...">
        <button type="submit">🔍</button>
    </div>
    
    <div class="links">
        <a href="home.php">Home</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</div>

<!-- offer -->
<div class="hero">
    <h1>Welcome to Tally Clothes</h1>
    <p>Your one-stop shop for Casual, Sport, and Formal wear!</p>
    <a href="#categories"><button class="hero-btn">Shop Now</button></a>
</div>

<h2 style="text-align:center; margin-top:50px;">🔥 Limited Time Offers!</h2>
<div class="products">
    
    <div class="product">
        <img src="images/offer/1.png" alt="Gray Wool Sweater">
        <h3>Gray Crewneck Wool Sweater</h3><br>
        <p class="product-price-row">
            <span>Original Price:</span>
            <span style="text-decoration: line-through; color: #777;">900 EGP</span>
        </p><br>
        <p class="product-price-row special-deal-price" style="margin-top:-10px;">
            <span>OFFER:</span>
            <span class="actual-price">750 EGP</span>
        </p><br>
         
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    
    <div class="product">
        <img src="images/offer/2.jpg" alt="Lacoste Black Pullover">
        <h3>Lacoste Black Pullover 🐊</h3><br>
        <p class="product-price-row">
            <span>Original Price:</span>
            <span style="text-decoration: line-through; color: #777;">950 EGP</span>
        </p><br>
        <p class="product-price-row special-deal-price" style="margin-top:-10px;">
            <span>OFFER:</span>
            <span class="actual-price">850 EGP</span>
        </p><br>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    
    <div class="product">
        <img src="images/offer/3.jpg" alt="Black Casual Dress Shirt">
        <h3>Black Casual Dress Shirt</h3><br>
        <p class="product-price-row">
            <span>Original Price:</span>
            <span style="text-decoration: line-through; color: #777;">550 EGP</span>
        </p><br>
        <p class="product-price-row special-deal-price" style="margin-top:-10px;">
            <span>OFFER:</span>
            <span class="actual-price">480 EGP</span>
        </p><br>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    
    <div class="product">
        <img src="images//offer/4.jpg" alt="Navy Striped Polo">
        <h3>Navy Striped Polo Shirt</h3><br>
        <p class="product-price-row">
            <span>Original Price:</span>
            <span style="text-decoration: line-through; color: #777;">450 EGP</span>
        </p><br>
        <p class="product-price-row special-deal-price" style="margin-top:-10px;">
            <span>OFFER:</span>
            <span class="actual-price">390 EGP</span>
        </p><br>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
</div>

<!-- Categories -->
<h2 id="categories" style="text-align:center; margin-top:50px;">Explore Our Categories</h2>
<div class="categories">
    <div class="category">
        <img src="images/logos/casual.jpg" alt="Casual">
        <h3>Casual</h3>
        <p>Comfortable everyday wear for all occasions.</p>
        <a href="casual.php"><button>View Products</button></a>
    </div>
    <div class="category">
        <img src="images/logos/sport.jpg" alt="Sport">
        <h3>Sport</h3>
        <p>High-performance outfits for your active lifestyle.</p>
        <a href="sport.php"><button>View Products</button></a>
    </div>
    <div class="category">
        <img src="images/logos/formal.jpg" alt="Formal">
        <h3>Formal</h3>
        <p>Elegant and stylish clothing for special occasions.</p>
        <a href="formal.php"><button>View Products</button></a>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        
        <div class="footer-col">
            <h3>Tally Clothes</h3>
            <p>We provide the best fashion styles for men and women. Quality and comfort are our priority since 2025.</p>
            <div class="socials">
                <a href="#">FB</a>
                <a href="#">IG</a>
                <a href="#">TW</a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="casual.php">Casual Wear</a></li>
                <li><a href="formal.php">Formal Wear</a></li>
                <li><a href="sport.php">Sport Wear</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Contact Us</h3>
            <ul class="contact-info">
                <li>📍 123 Fashion Shubrakhit, Beheira, Egypt</li>
                <li>📞 +20 1006224425</li>
                <li>✉️ support@tallyclothes.com</li>
                <li>🕒 9:00 AM - 10:00 PM</li>
            </ul>
        </div>

    </div>

    
</footer>
 <script src="script.js"></script>
</body>
</html>
