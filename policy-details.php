<?php
session_start();

$plan = isset($_GET['plan']) ? $_GET['plan'] : 'default';

$policies = [
    'jeevan_anand' => [
        'title' => 'Jeevan Anand',
        'desc' => 'Combination of protection and savings with lifelong insurance cover.',
        'benefits' => 'Life cover + maturity benefit + bonus'
    ],
    'jeevan_umang' => [
        'title' => 'Jeevan Umang',
        'desc' => 'Whole life insurance with yearly survival benefits.',
        'benefits' => 'Yearly payout + lifelong cover'
    ],
    'endowment' => [
        'title' => 'New Endowment Plan',
        'desc' => 'Savings + protection with guaranteed returns.',
        'benefits' => 'Maturity benefit + death cover'
    ],
    'tech_term' => [
        'title' => 'Tech Term Plan',
        'desc' => 'Online pure term insurance with high coverage at low premium.',
        'benefits' => 'High risk cover at low cost'
    ],
    'bima_jyoti' => [
        'title' => 'Bima Jyoti',
        'desc' => 'Guaranteed addition plan with fixed returns.',
        'benefits' => 'Guaranteed maturity amount'
    ],
    'jeevan_labh' => [
        'title' => 'Jeevan Labh',
        'desc' => 'Limited premium payment with strong returns.',
        'benefits' => 'Short premium term + high benefit'
    ]
];

$data = isset($policies[$plan]) ? $policies[$plan] : [
    'title' => 'Policy Details',
    'desc' => 'Select a valid LIC plan.',
    'benefits' => '-'
];
?><!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?> - LIC India</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body><?php include 'includes/navbar.php'; ?><section class="form-container">
    <h2><?php echo $data['title']; ?></h2>
    <p><strong>Description:</strong> <?php echo $data['desc']; ?></p>
    <p><strong>Benefits:</strong> <?php echo $data['benefits']; ?></p><a href="schemes.php" class="btn">Back to Schemes</a>

</section><?php include 'includes/footer.php'; ?></body>
</html>