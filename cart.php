<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - Tally Clothes</title>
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
</div>

<h1 style="text-align:center; margin-top:30px;">🛒 Your Shopping Cart</h1>

<div class="cart-container">
    <table class="cart-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Remove</th>
            </tr>
        </thead>
        <tbody>
            <tr  >
                <td>
                    <img src="images/formal/1.jpg" alt="Classic Black Suit Jacket">
                    <span>Classic Black Suit Jacket</span>
                </td>
                <td>1800 EGP</td>
                <td>
                    <input type="number" value="1" min="1" class="item-quantity">
                </td>
                <td class="item-total">1800 EGP</td>
                <td><button class="remove-btn" onclick="confirmDelete()">❌</button></td>
            </tr>
            <tr  >
                <td>
                    <img src="images/casual/2.jpg" alt="Dark Blue Slim-Fit Chinos">
                    <span>Dark Blue Slim-Fit Chinos</span>
                </td>
                <td>590 EGP</td>
                <td>
                    <input type="number" value="2" min="1" class="item-quantity">
                </td>
                <td class="item-total">1180 EGP</td> <td>
                    <button class="remove-btn" onclick="confirmDelete()">❌</button></td>
            </tr>
        </tbody>
    </table>

    <div class="cart-summary">
        <h3>Cart Summary</h3>
        <p>Total Items: <span id="total-items">3</span></p>
        <p>Total Price: <span id="total-price">2980 EGP</span></p> 
        <button class="checkout-btn" onclick="window.location.href='checkout.php'">Proceed to Checkout</button>
    </div>
</div>

<footer class="footer">
    <div class="footer-container"> 
        
        <div class="footer-col">
            <h3>Tally Clothes</h3>
            <p>Your one-stop shop for Casual, Sport, and Formal wear. Quality and style since 2025.</p>
            
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="cart.php">🛒 Cart</a></li>
                <li><a href="login.php">Login / Register</a></li>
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