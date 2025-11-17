<?php
$host = 'sql200.ezyro.com';
$dbname = 'ezyro_40437089_PHP_LAB5';
$username = 'ezyro_40437089';
$password = '72e7739d0850f';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Помилка підключення до бази даних: " . $e->getMessage();
}
?>

