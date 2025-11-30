<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Casual Clothes - Brand</title>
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

<h1 style="text-align:center; margin-top:30px;">Casual Clothes</h1>

<div class="products">
    <div class="product">
        <img src="images/casual/1.jpg" alt="Gray Crewneck Sweater">
        <h3>Gray Crewneck Wool Sweater</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">750 EGP</span>
        </p>
          
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/casual/2.jpg" alt="Dark Blue Chinos">
        <h3>Dark Blue Slim-Fit Chinos</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">590 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/casual/3.jpg" alt="Navy V-Neck Sweatshirt">
        <h3>Navy V-Neck Sweatshirt</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">420 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/casual/4.jpg" alt="Black Zip-Up Hoodie">
        <h3>Black Zip-Up Hoodie</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">680 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/casual/5.jpg" alt="Gray Fleece Jogger Pants">
        <h3>Gray Fleece Jogger Pants</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">480 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/casual/6.jpg" alt="Light Gray Logo Hoodie">
        <h3>Light Gray Logo Hoodie</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price" >850 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/casual/7.jpg" alt="Black Classic Crewneck">
        <h3>Black Classic Crewneck</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">450 EGP</span>
        </p>
        <button class="add-to-cart" onclick="confirmAdd()">Add to Cart</button>
    </div>
    <div class="product">
        <img src="images/casual/8.jpg" alt="Gray Half-Zip Polo Sweater">
        <h3>Gray Half-Zip Polo Sweater</h3>
        <p class="product-price-row">
            <span>Price:</span>
            <span class="actual-price">620 EGP</span>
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

<script src="script.js"></script>
</body>
</html>