<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$user_id  = (int)$_SESSION['user_id'];
$cart_id  = (int)($_POST['cart_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 0);

if ($cart_id > 0) {
    if ($quantity > 0) {
        // nu depășim stocul produsului
        $r = $db->getDBResult(
            "SELECT p.stock FROM tbl_cart c JOIN products p ON p.id = c.product_id
             WHERE c.id = ? AND c.user_id = ?", [$cart_id, $user_id]);
        if ($r && $quantity > (int)$r[0]['stock']) { $quantity = (int)$r[0]['stock']; }
        $db->updateDB("UPDATE tbl_cart SET quantity = ? WHERE id = ? AND user_id = ?",
                      [$quantity, $cart_id, $user_id]);
    } else {
        // cantitate 0 = scoatem produsul
        $db->updateDB("DELETE FROM tbl_cart WHERE id = ? AND user_id = ?", [$cart_id, $user_id]);
    }
}

header("Location: cart.php");
exit;
