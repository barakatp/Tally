<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Formal Clothes - Brand</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar" onmouseover="changeNavbarColor('hover')" onmouseout="changeNavbarColor('normal')">
    <div class="logo">Tally</div>

    <div class="links">
        <a href="home.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>

    <div class="cart-icon">
        <a href="cart.php">🛒</a>
    </div>
</div>

<h1 class="page-title">Formal Clothes</h1>

<div class="products">
    <div class="product">
        <img src="images/formal/1.jpg" alt="Classic Black Suit Jacket">
        <h3>Classic Black Suit Jacket</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">1800 EGP</span>
        </p>
      <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>

    <div class="product">
        <img src="images/formal/2.jpg" alt="Black Formal Dress Shirt">
        <h3>Black Formal Dress Shirt</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price" onclick="confirmAdd()">390 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>

    <div class="product">
        <img src="images/formal/3.jpg" alt="Navy Blue Dress Shirt">
        <h3>Navy Blue Dress Shirt</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">450 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>

    <div class="product">
        <img src="images/formal/4.jpg" alt="Black Slim-Fit Tuxedo">
        <h3>Black Slim-Fit Tuxedo</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">2500 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>

    <div class="product">
        <img src="images/formal/5.jpg" alt="Royal Blue Blazer">
        <h3>Royal Blue Blazer</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">1400 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>

    <div class="product">
        <img src="images/formal/6.jpg" alt="Navy Blue Formal Trousers">
        <h3>Navy Blue Formal Trousers</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">650 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>

    <div class="product">
        <img src="images/formal/7.jpg" alt="Black Formal Trousers">
        <h3>Black Formal Trousers</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">580 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>

    <div class="product">
        <img src="images/formal/8.jpg" alt="Dark Gray Three-Piece Suit">
        <h3>Dark Gray Three-Piece Suit</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">3200 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
</div>
<br>
<br>
<br>
<br>

<footer class="footer">
    <div class="footer-container"> 
        
        <div class="footer-col">
            <h3>Tally Clothes</h3>
            <p>Your one-stop shop for Casual, Sport, and Formal wear. Quality and style since 2025.</p>
            
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="casual.php">Casual Wear</a></li>
                <li><a href="formal.php">Formal Wear</a></li>
                <li><a href="sport.php">Sport Wear</a></li>
                <li><a href="cart.php">🛒 Cart</a></li>
                 
            </ul>
        </div>

        <div class="footer-col">
            <h3>Support & Connect</h3>
            
            <ul>
                <li>📞 +20 1006224425</li>
                <li>✉️ support@tallyclothes.com</li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>

            <div class="socials">
                <a href="https://www.facebook.com/share/1BdP8BqjJ5/?mibextid=wwXIfr">FB</a>
                <a href="https://www.instagram.com/abdo_b3rakat?igsh=enFjYWhteWhubWFu">IG</a>
                <a href="https://www.linkedin.com/in/abdelrahman-barakat-3a7a56377?utm_source=share_via&utm_content=profile&utm_medium=member_ios">LI</a>
            </div>
        </div>
        
    </div>

    
</footer>

<script src="script.js"></script>
</body>
</html>