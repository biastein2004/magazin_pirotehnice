<?php
session_start();
require_once "DBController.php";

$db = new DBController();

$products = $db->getDBResult(
    "SELECT id, name, price FROM products WHERE active = 1"
);

echo "<h1>Produse disponibile</h1>";
echo "<ul>";

foreach ($products as $product) 
{
    echo "<li>"
        . htmlspecialchars($product["name"])
        . " - "
        . number_format((float)$product["price"], 2)
        . " lei "
        . "<a href='addToCart.php?product_id="
        . (int)$product["id"]
        . "'>Adaugă în coș</a>
    </li>";
}

echo "</ul>";
echo "<a href='cart.php'>Vezi coșul</a>";
?>