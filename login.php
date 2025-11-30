<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Brand Clothes</title>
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

<!-- Login Form -->
<div class="form-container">
    <h2>Login</h2>
    <form id="loginForm">
        <label for ="email">Email:</label>
        <input type="email" id ="email" placeholder="Enter your email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" placeholder="Enter your password" required>
        <button type="submit" >Login</button>
        <br>
        <p id="uncorrect" style="text-align:center; margin-top:10px;" ></p>
           <p style="text-align:center; margin-top:10px;">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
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
