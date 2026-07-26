<!DOCTYPE html>
<html lang = "en">
    
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>RegisterAccount</title>

<header>
    <header class="main-header">
    <div class="header-top">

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
    <div class = "container">
        <h1>Register</h1>
        <form action = "index.php" method = "post">
            <label for = "username">Username: </label>
            <input type = "text" id="username" name="username" required><br><br>
            <label for = "password">Password: </label>
            <input type = "password" id="passowrd" name="password" required><br><br>
            <label for = "confirm_password">Confirm Password: </label>
            <input type = "password" id="confirm_password" name="confirm_password" required><br><br>
            <label for = "email">Email: </label>
            <input type = "email" id="email" name="email" required><br><br>
            <input type = "submit" value="Register">
        </form>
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