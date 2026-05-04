<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$host = 'localhost';
$port = '5432';
$dbname = 'lic_db';
$username = 'postgres';
$password = 'Antrarsh0104';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database Connection Failed: ' . $e->getMessage());
}
?>