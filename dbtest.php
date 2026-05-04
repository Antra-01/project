<?php
try {
    $pdo = new PDO("pgsql:host=localhost;port=5432;dbname=lic_db", "postgres", "Antrarsh0104");
    echo "Connected";
} catch (Exception $e) {
    echo $e->getMessage();
}
?>