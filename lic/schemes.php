<?php
session_start();
?><!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIC Schemes - LIC India</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?><section class="features">
    <div class="container">
        <h2>Our Popular LIC Plans</h2>
        <p>Explore the most trusted insurance schemes offered by LIC of India.</p>

        <div class="feature-container">
            <div class="feature-card">
                <h3>Jeevan Anand</h3>
                <p>Combination of protection and savings with lifelong cover.</p>
                <a href="policy-details.php?plan=jeevan_anand" class="btn">Know More</a>
            </div>

            <div class="feature-card">
                <h3>Jeevan Umang</h3>
                <p>Whole life insurance with yearly survival benefits.</p>
                <a href="policy-details.php?plan=jeevan_umang" class="btn">Know More</a>
            </div>

            <div class="feature-card">
                <h3>New Endowment Plan</h3>
                <p>Savings + protection plan with guaranteed returns.</p>
                <a href="policy-details.php?plan=endowment" class="btn">Know More</a>
            </div>

            <div class="feature-card">
                <h3>Tech Term Plan</h3>
                <p>Affordable online term insurance with high coverage.</p>
                <a href="policy-details.php?plan=tech_term" class="btn">Know More</a>
            </div>

            <div class="feature-card">
                <h3>Bima Jyoti</h3>
                <p>Guaranteed addition plan with fixed benefits.</p>
                <a href="policy-details.php?plan=bima_jyoti" class="btn">Know More</a>
            </div>

            <div class="feature-card">
                <h3>Jeevan Labh</h3>
                <p>Limited premium payment plan with strong returns.</p>
                <a href="policy-details.php?plan=jeevan_labh" class="btn">Know More</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>