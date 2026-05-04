<?php
session_start();
require 'config.php';

// image name fetch
$stmt = $pdo->prepare("SELECT profile_image FROM app_users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$file = "uploads/" . $user['profile_image'];

// file delete
if(file_exists($file)){
    unlink($file);
}

// DB update
$stmt = $pdo->prepare("UPDATE app_users SET profile_image=NULL WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);

header("Location: dashboard.php");
exit();
?>