<?php
session_start();
$message = '';

if (isset($_POST['send'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

    // For demo: just show message (later can store in DB)
    $message = "Thank you $name, we received your message!";
}
?><!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - LIC India</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body><?php include 'includes/navbar.php'; ?><section class="form-container">
    <h2>Contact Us</h2><?php if ($message): ?>
    <p style="text-align:center; color:green;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <button type="submit" name="send">Send Message</button>
</form>

</section><?php include 'includes/footer.php'; ?></body>
</html>