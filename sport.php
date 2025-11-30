<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sport Clothes - Brand</title>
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

<h1 style="text-align:center; margin-top:30px;">Sport Clothes</h1>

<div class="products">
    <div class="product">
        <img src="images/sport/1.jpg" alt="White Nike Logo T-Shirt">
        <h3>White Nike Logo T-Shirt</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">350 EGP</span>
        </p>
        
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/sport/2.jpg" alt="Black Sport Tracksuit">
        <h3>Black Sport Tracksuit (Set)</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">950 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/sport/3.jpg" alt="Black Sport Shorts">
        <h3>Black Sport Shorts</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">320 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/sport/4.jpg" alt="Black Compression Tank Top">
        <h3>Black Compression Tank Top</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">280 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/sport/5.jpg" alt="Navy Blue Sport Tracksuit">
        <h3>Navy Blue Sport Tracksuit (Set)</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">880 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/sport/6.jpg" alt="White Long-Sleeve Compression Top">
        <h3>White Compression Top</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">490 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/sport/7.jpg" alt="White Sleeveless Tank Top">
        <h3>White Sleeveless Tank Top</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">250 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/sport/8.jpg" alt="Black Long-Sleeve Compression Shirt">
        <h3>Black Compression Shirt</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">390 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
</div>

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

<script src="script.js">

</script>
</body>
</html>