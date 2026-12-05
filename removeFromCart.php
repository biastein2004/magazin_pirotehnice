<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$cart_id = (int)($_GET['cart_id'] ?? 0);
$db->updateDB("DELETE FROM tbl_cart WHERE id = ? AND user_id = ?", [$cart_id, (int)$_SESSION['user_id']]);

header("Location: cart.php");
exit;
