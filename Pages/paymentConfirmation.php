<!DOCTYPE html>
<html lang = "en">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Payment Confirmation</title>

<header>
    <header class="main-header">
    <div class="header-top

    <div class="menu-btn">
        <div class="burger-icon"></div>
        <span>Menu</span>
    </div>

    <img src="CeX_logo.svg.png" alt="CeX Logo" class="logo">

    <div class="search-container">
        <input type="text" placeholder="What do you want to buy?">
    </div>

    <div class="user-actions">
        <a href="../Pages/login.php" class="action-item">Login</a>
        <div class="action-item">Basket</div>
    </div>
  </div>

    <nav class="header-nav">
        <a href="index.php">Home</a>
        <a href="gamingList.php">Gaming</a>
        <a href="phoneList.php">Phones</a>
        <a href="computerList.php">Computing</a>
        <a href="accessoriesList.php">Accessories</a>
    </nav>
</header>

<body>
    <div class="Billing Address">
        <h3>Billing Address</h3>
        <label for ="fname"><i class="fas fa-user"></i> Full Name</label>
        <input type="text" id="fname" name="firstname" placeholder="Skibidi Bathroom">
        <label for="email"><i class="fas fa-envelope"></i> Email</label>
        <input type="text" id="email" name="email" placeholder="SkibidiBathroom@gmail.com">
        <label for="adr"><i class="fas fa-address-card"></i> Address</label>
        <input type="text" id="adr" name="address" placeholder="34 Setia Taipan 2">
        <label for="city"><i class="fas fa-city"></i> City</label>
        <input type="text" id="city" name="city" placeholder="Shaha Akam">
        <label for="state">State</label>
        <input type="text" id="state" name="state" placeholder="Selangor">
    </div>

    <div class="Payment">
        <h3>Payment</h3>
        <label for="cname">Name on Card</label>
        <input type="text" id="cname" name="cardname" placeholder="Skibidi Bathroom">
        <label for="ccnum">Credit card number</label>
        <input type="text" id="ccnum" name="cardnumber" placeholder="1111-2222-3333-4444">
        <label for="expmonth">Exp Month</label>
        <input type="text" id="expmonth" name="expmonth" placeholder="September">
        <label for="expyear">Exp Year</label>
        <input type="text" id="expyear" name="expyear" placeholder="2024">
        <label for="cvv">CVV</label>
        <input type="text" id="cvv" name="cvv" placeholder="352">
    </div>
</body>

<footer class="main-footer">
    <div class="footer-content">
        <p>&copy; CeX Gadget Shop. All rights reserved.</p>
        <div class="footer-links">
            <a href="privacyPolicy.php">Privacy Policy</a>
            <a href="termOfService.php">Terms of Service</a>
            <a href="contactUs.php">Contact Us</a>
        </div>
    </div>
</footer>
</html>