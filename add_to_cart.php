<?php
session_start();
require_once 'DBController.php';

// 1. Luăm product_id și quantity (din formular, sau din selecția păstrată înainte de login)
if (isset($_GET['resume']) && isset($_SESSION['pending_cart'])) {
    $product_id = (int)$_SESSION['pending_cart']['product_id'];
    $quantity   = (int)$_SESSION['pending_cart']['quantity'];
} else {
    $product_id = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);
    $quantity   = (int)($_POST['quantity']   ?? $_GET['quantity']   ?? 1);
}

// 2. Validare
if ($product_id <= 0 || $quantity < 1 || $quantity > 99) {
    die("Date invalide. <a href='index.php'>Înapoi la magazin</a>");
}

$db = new DBController();
$prod = $db->getDBResult("SELECT id, stock FROM products WHERE id = ? AND active = 1", [$product_id]);
if (!$prod) {
    die("Produsul nu există. <a href='index.php'>Înapoi la magazin</a>");
}
$stock = (int)$prod[0]['stock'];
if ($stock < 1) {
    die("Produs indisponibil (stoc epuizat). <a href='index.php'>Înapoi la magazin</a>");
}

// 3. Vizitator nelogat: păstrăm selecția în sesiune și mergem la login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['pending_cart'] = ['product_id' => $product_id, 'quantity' => $quantity];
    header("Location: login.php");
    exit;
}

// 4. Client logat: inserăm în tbl_cart sau mărim cantitatea
unset($_SESSION['pending_cart']);
$user_id = (int)$_SESSION['user_id'];

$existing = $db->getDBResult(
    "SELECT id, quantity FROM tbl_cart WHERE user_id = ? AND product_id = ?",
    [$user_id, $product_id]
);

if ($existing) {
    $new_qty = $existing[0]['quantity'] + $quantity;
    if ($new_qty > $stock) { $new_qty = $stock; }   // nu depășim stocul
    $db->updateDB("UPDATE tbl_cart SET quantity = ? WHERE id = ?", [$new_qty, $existing[0]['id']]);
} else {
    if ($quantity > $stock) { $quantity = $stock; }
    $db->updateDB(
        "INSERT INTO tbl_cart (user_id, product_id, quantity) VALUES (?, ?, ?)",
        [$user_id, $product_id, $quantity]
    );
}

header("Location: cart.php");
exit;
