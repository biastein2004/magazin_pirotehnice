<?php
session_start();
require_once "DBController.php";

if (!isset($_SESSION["user_id"]))
{
    header("Location: login.php");
    exit;
}
$db = new DBController();

$product_id = $_GET["product_id"];
if ($product_id <= 0) 
{
    die("ID de produs invalid.");
}

$user_id = (int)$_SESSION["user_id"];
$quantity = 1;

// Verificam ca produsul exista si este activ.
$query = "SELECT id, stock FROM products WHERE id = ? AND active = 1";
$product = $db->getDBResult($query, [$product_id]);

if (!$product) {
    die("Produsul nu există sau nu este activ.");
}

$stock = (int)$product[0]["stock"];

if ($stock < 1) {
    die("Produsul nu este în stoc.");
}

// Verificam cate bucati are deja utilizatorul in cos.
$query = "SELECT quantity FROM tbl_cart
          WHERE user_id = ? AND product_id = ?";
$existing = $db->getDBResult($query, [$user_id, $product_id]);

$quantity_in_cart = $existing ? (int)$existing[0]["quantity"] : 0;

if ($quantity_in_cart >= $stock) {
    die("Ai deja în coș toată cantitatea disponibilă.");
}

// Adaugam produsul sau marim cantitatea cu 1.
$query = "INSERT INTO tbl_cart (product_id, quantity, user_id)
          VALUES (?, ?, ?)
          ON DUPLICATE KEY UPDATE quantity = quantity + 1";

$db->updateDB($query, [$product_id, $quantity, $user_id]);

header("Location: index.php");
exit;