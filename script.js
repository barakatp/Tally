 
function changeNavbarColor(state) {
    var navbarElement = document.querySelector('.navbar');
    if (navbarElement) {
        if (state === 'hover') {
            navbarElement.style.backgroundColor = '#e74c3c'; 
        } else if (state === 'normal') {
            navbarElement.style.backgroundColor = '#333'; 
        }
    }
}


 
if (window.location.pathname.endsWith('login.php')) {
     var correctEmail = "barakat@email.com"; 
    var correctPassword = "abcd1234"; 
    var loginForm = document.getElementById('loginForm');
    var errorMessageElement = document.getElementById('uncorrect');

    loginForm.addEventListener('submit', function(event) {
        event.preventDefault(); 
        var userEmail = document.getElementById('email').value;
        var userPassword = document.getElementById('password').value;
        var cleanEmail = userEmail.trim().toLowerCase();
        var cleanPassword = userPassword.trim();

        if (cleanEmail === correctEmail && cleanPassword === correctPassword) {
            window.alert("Login Successful! Welcome, Barakat.");
            window.location.href = "home.php";
        } else {
            window.alert("Login Failed! Please re-enter your username/password.");
            errorMessageElement.innerHTML = "Password or Username is Incorrect. Please try again.";
            errorMessageElement.style.color = "red";
            errorMessageElement.style.fontWeight = "bold";
            document.getElementById('password').value = "";
        }
    });
}
 
function confirmAdd() {
    window.alert("✅ Product has been successfully added to your cart!");
}

 

if (window.location.pathname.endsWith('cart.php')) {
    
    function confirmDelete() {
     return confirm("Are you sure you want to delete this product?");
}
    
}
if (window.location.pathname.endsWith('checkout.php')) {

    function confirmOrder(event) {
        event.preventDefault();
 
        var fullName = document.getElementById('fullName').value.trim();
        var email = document.getElementById('email').value.trim();
        var phone = document.getElementById('phone').value.trim();
        var address = document.getElementById('address').value.trim();
        var payment = document.getElementById('paymentMethod').value;

         if (!fullName || !email || !phone || !address || !payment) {
            alert("Please fill in all fields before confirming your order.");
            return;
         }

         alert("Order confirmed! We will contact you within 3 days for delivery. Thank you for shopping with Tally! 🛍️");

         window.location.href = "home.php";
    }

    var checkoutForm = document.getElementById('checkoutForm');
    checkoutForm.addEventListener('submit', confirmOrder);
}


