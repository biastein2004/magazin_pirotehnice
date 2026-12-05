<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$user_id = (int)$_SESSION['user_id'];
$cart_id = (int)$_POST['cart_id'];
$quantity = (int)$_POST['quantity'];

if ($cart_id > 0) {
    if ($quantity > 0) 
    {
        $query = "UPDATE tbl_cart SET quantity = ? WHERE id = ? AND user_id = ?";
        $db->updateDB($query, [$quantity, $cart_id, $user_id]);
    } else 
    {
        $query = "DELETE FROM tbl_cart WHERE id = ? AND user_id = ?";
        $db->updateDB($query, [$cart_id, $user_id]);
    }
}

header("Location: cart.php");
exit;
?>