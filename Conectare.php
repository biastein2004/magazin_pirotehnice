<?php
$hostname = 'localhost';
$username = 'root';
$password = '';
$db = 'magazin2';

try {
    $pdo = new PDO(
        "mysql:host=$hostname;dbname=$db;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo 'Conectat la baza de date: ' . $db;
} catch (PDOException $e) {
    echo 'Nu se poate conecta la baza de date: ' . $e->getMessage();
    exit();
}
?>