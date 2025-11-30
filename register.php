<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Brand Clothes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar" onmouseover="changeNavbarColor('hover')" onmouseout="changeNavbarColor('normal')">
    <div class="logo">Tally</div>
    <div class="links">
         <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</div>

<!-- Register Form -->
<div class="form-container">
    <h2>Create Account</h2>
    <form id="registerForm">
        <label for="username">Username:</label>
        <input type="text" id="username" placeholder="Enter your username" required>
<br>
        <label for="email">Email:</label>
        <input type="email" id="email" placeholder="Enter your email" required>
<br>
        <label for="password">Password:</label>
        <input type="password" id="password" placeholder="Enter your password" required>
<br>
        <label for="confirmPassword">Confirm Password:</label>
        <input type="password" id="confirmPassword" placeholder="Confirm your password" required>
<br>        
        <p id="register-error" style="text-align:center; margin-top:10px;"></p>
<br>
        <button type="submit">Register</button>
    </form>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container"> 
        
        <div class="footer-col">
            <h3>Tally Clothes</h3>
            <p>Your one-stop shop for Casual, Sport, and Formal wear. Quality and style since 2025.</p>
            
            <ul>  
                <li><a href="login.php">Login / Register</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Support & Connect</h3>
            
            <ul>
                <li>📞 +20 1006224425</li>
                <li>✉️ support@tallyclothes.com</li>
                <li><a href="">Privacy Policy</a></li>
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
