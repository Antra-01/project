<?php
session_start();

// check login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require 'config.php';

if(isset($_FILES['profile_image']))
    $file = $_FILES['profile_image'];
    $filename = time() . '_' . $file['name'];
    $target = 'uploads/' . $filename;
    
        // Purana $allowed aur if condition hata kar ye likhein:
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'pptx'];

if (!in_array($ext, $allowed_extensions)) {
        echo "Invalid file type. Only JPG, PNG, GIF, and PPTX are allowed.";
        exit();
    }

    // Line 25 yahan se shuru hogi
    if (move_uploaded_file($file['tmp_name'], $target)) {
        echo "File uploaded successfully.";

        $stmt = $pdo->prepare("UPDATE app_users SET profile_image = ? WHERE id = ?");
        $stmt->execute([$filename, $_SESSION['user_id']]);

        header('Location: dashboard.php');
        exit();
    } else {
        echo "Error: File move nahi ho rahi hai. Check uploads folder.";
    }


// user data fetch
$stmt = $pdo->prepare("SELECT * FROM app_users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - LIC India</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="form-container">
    <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h1>

    <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>

    <hr>

    <h2>Your Dashboard</h2>

    <div class="feature-container">

        <div class="feature-card">
            <h3>View Schemes</h3>
            <p>Check all LIC policies available.</p>
            <a href="schemes.php" class="btn">Open</a>
        </div>

        <div class="feature-card">
            <h3>Calculator</h3>
            <p>Calculate your premium easily.</p>
            <a href="calculator.php" class="btn">Open</a>
        </div>

        <div class="feature-card">
            <h3>Contact Support</h3>
            <p>Need help? Contact us.</p>
            <a href="contact.php" class="btn">Open</a>
        </div>

        <div class="feature-card">
            <h3>Logout</h3>
            <p>Securely logout from system.</p>
            <a href="logout.php" class="btn">Logout</a>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>