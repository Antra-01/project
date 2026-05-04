<?php
session_start();

// check login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require 'config.php';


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
     <img src="uploads/test.jpg" width="150" height="150" style="border:1px solid black;">
    <?php if(!empty($user['profile_image'])): ?>
    <a href="uploads/<?php echo $user['profile_image']; ?>" target="_blank">
        View Uploaded File
    </a>
<?php else: ?>
    <p>No File Uploaded</p>
<?php endif; ?>
    
    <hr>

    <form action="upload.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="profile_image" required>
    <button type="submit">Upload Image</button>
</form>


<form action="delete_image.php" method="POST">
        <button type="submit" name="delete_image">Delete Image</button>
    </form>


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