<?php
session_start();
require 'config.php';

$message = '';

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO app_users (name, email, password) VALUES (?, ?, ?)");

    if ($stmt->execute([$name, $email, $password])) {
        echo "Registration successful! You can now login.";
    } else {
        print_r($stmt->errorInfo()); 
    }
}
?><!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LIC India</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?><div class="form-container">
    <h2>Create Your Account</h2>

    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Create Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        Already have an account? <a href="login.php">Login Here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>