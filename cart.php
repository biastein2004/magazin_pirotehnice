<?php
session_start();
require_once "DBController.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$user_id = (int)$_SESSION["user_id"];

$query = "SELECT p.name, p.price, c.quantity, c.id
          FROM tbl_cart c
          JOIN products p ON c.product_id = p.id
          WHERE c.user_id = ?";

$cart_items = $db->getDBResult($query, [$user_id]);

echo "<h1>Coș de cumpărături</h1>";

foreach ($cart_items as $item) 
{
    echo "<div>"
        . htmlspecialchars($item['name'])
        . " - " . number_format((float)$item['price'], 2) . " lei"
        . " x " . (int)$item['quantity'];

    echo "<form method='post' action='updateCart.php'>"
        . "<input type='number' name='quantity' value='"
        . (int)$item['quantity'] . "' min='1'>"
        . "<input type='hidden' name='cart_id' value='"
        . (int)$item['id'] . "'>"
        . "<button type='submit'>Actualizează</button>"
        . "</form>";

    echo " <a href='removeFromCart.php?cart_id="
        . (int)$item['id'] . "'>Scoate</a>";

    echo "</div>";
}

echo "<a href='emptyCart.php'>Golește coșul</a>";
echo "<br><a href='index.php'>Înapoi la produse</a>";
?>