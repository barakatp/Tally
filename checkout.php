<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Tally Clothes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar" onmouseover="changeNavbarColor('hover')" onmouseout="changeNavbarColor('normal')">
    <div class="logo">Tally</div>
    <div class="links">
        <a href="home.php">Home</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</div>

<h1 style="text-align:center; margin-top:30px;">💳 Checkout</h1>

<div class="checkout-container">
    <form id="checkoutForm">
        <h2>Shipping Information</h2>

        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" placeholder="Enter your full name" required>

        <label for="email">Email</label>
        <input type="email" id="email" placeholder="Enter your email" required>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" placeholder="Enter your phone number" required>

        <label for="address">Shipping Address</label>
        <textarea id="address" placeholder="Enter your address" rows="4" required></textarea>

        <h2>Payment Method</h2>
        <select id="paymentMethod" required>
            <option value="">Select Payment Method</option>
            <option value="cash">Cash on Delivery</option>
            <option value="card">Credit / Debit Card</option>
        </select>

        <button type="submit" class="checkout-btn"  >Confirm Order</button>
    </form>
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
