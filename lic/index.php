

<?php
require 'config.php';
echo "Database connection successful!";
session_start();
?><!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIC India - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <?php include(__DIR__ . '/includes/navbar.php'); ?><section class="hero">
    <h1>Welcome to LIC India</h1>
    <p>Your Trusted Partner for Life Insurance and Financial Security</p>
    <a href="schemes.php" class="btn">Explore Plans</a>
</section>

<section class="features">
    <div class="card">
        <h2>Insurance Plans</h2>
        <p>Explore a wide range of LIC policies for savings, protection, and retirement.</p>
        <a href="schemes.php">View Schemes</a>
    </div>

    <div class="card">
        <h2>Premium Calculator</h2>
        <p>Calculate your premium instantly based on your age and policy term.</p>
        <a href="calculator.php">Calculate Now</a>
    </div>

    <div class="card">
        <h2>Customer Portal</h2>
        <p>Login to manage your policies, payments, and personal details.</p>
        <a href="login.php">Login</a>
    </div>
</section>

<section class="schemes-overview">
    <h2>Popular LIC Schemes</h2>
    <ul>
        <li>LIC Jeevan Anand</li>
        <li>LIC Jeevan Umang</li>
        <li>LIC New Endowment Plan</li>
        <li>LIC Tech Term Plan</li>
        <li>LIC Jeevan Labh</li>
        <li>LIC Bima Jyoti</li>
    </ul>
</section>

<section class="cta">
    <h2>Secure Your Future Today</h2>
    <p>Register now and choose the best insurance plan for you and your family.</p>
    <a href="register.php" class="btn">Register Now</a>
</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>