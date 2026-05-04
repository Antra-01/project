<?php
session_start();
$premium = null;

if (isset($_POST['calculate'])) {
    $age = $_POST['age'];
    $amount = $_POST['amount'];
    $term = $_POST['term'];

    // Simple demo formula (not real LIC formula)
    $premium = ($amount / $term) + ($age * 10);
}
?><!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Calculator - LIC India</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body><?php include 'includes/navbar.php'; ?><section class="form-container">
    <h2>Premium Calculator</h2><form method="POST" action="">
    <input type="number" name="age" placeholder="Enter Your Age" required>
    <input type="number" name="amount" placeholder="Insurance Amount" required>
    <input type="number" name="term" placeholder="Policy Term (Years)" required>
    <button type="submit" name="calculate">Calculate</button>
</form>

<?php if ($premium !== null): ?>
    <h3 style="text-align:center; margin-top:20px; color:#0d47a1;">
        Estimated Premium: ₹ <?php echo round($premium); ?>
    </h3>
<?php endif; ?>

</section><?php include 'includes/footer.php'; ?></body>
</html>