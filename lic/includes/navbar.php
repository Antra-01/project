<nav>
    <div class="container">
        <div class="nav-wrapper">
            <h1 class="logo">LIC India</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="schemes.php">Schemes</a></li>
                <li><a href="calculator.php">Premium Calculator</a></li>
                <li><a href="contact.php">Contact</a></li><?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php" class="login-btn">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="login-btn">Login</a></li>
                <li><a href="register.php" class="register-btn">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</div>

</nav>