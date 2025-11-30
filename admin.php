<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">Tally - Admin</div>
    <div class="links">
        <a href="home.php">Home</a>
        <a href="login.php">Logout</a> 
    </div>
</div>

<div class="admin-container">
    <h1 class="page-title">📝 All Pending Orders</h1>

    <div class="orders-list">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Address</th>
                    <th>Product Details</th>
                    <th>Total Price</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                 
                
                <tr>
                    <td>#1002</td>
                    <td>Mona Emad</td>
                    <td>3A, El-Haram St., Cairo</td>
                    <td>
                        <p>• Lacoste Black Pullover 🐊</p>
                    </td>
                    <td>750 EGP</td>
                    <td>2025-11-27</td>
                    <td><button class="action-btn ship-btn">Ship Order</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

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

</body>
</html>