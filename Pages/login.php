<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>GadgetShoping</title>
    <head>I love CeX Gadget</head>
</head>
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
    <div class="container">
        <h1>Login</h1>
        <form action="login.php" method ="post">
            <label for = "username">Username: </label>
            <input type="text" id="username" name="username" required><br><br>
            <label for = "passoword">Password: </label>
            <input type = "password" id = "password" name="password" required><br><br>
            <label for = "email">Email: </label>
            <input type="email" id="email" name="email" required><br><br>
            <input type = "submit" value="Login">
        </form>

        <p>Don't have account</p>
        <a href = "register.php">Register here</a>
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