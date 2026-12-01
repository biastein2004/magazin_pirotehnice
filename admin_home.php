<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit();
}

include("Conectare.php");

try {
    $stmt = $pdo->query(
        "SELECT id, name, sku, price, stock
         FROM products
         ORDER BY id"
    );

    $products = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    exit('Nu s-au putut încărca produsele.');
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Administrare produse</title>
</head>
<body>
    <h1>Administrare produse</h1>

    <p>
        <a href="admin_add_product.php">Adaugă produs</a>
        <a href="logout_admin.php">Ieșire</a>
    </p>

    <?php
    if (count($products) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr>
                <th>Nume produs</th>
                <th>SKU</th>
                <th>Preț</th>
                <th>Stoc</th>
                <th>Acțiuni</th>
              </tr>";

        foreach ($products as $product) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($product->name) . "</td>";
            echo "<td>" . htmlspecialchars($product->sku) . "</td>";
            echo "<td>" . htmlspecialchars($product->price) . " lei</td>";
            echo "<td>" . (int)$product->stock . "</td>";
            echo "<td>";
            echo "<a href='admin_edit_product.php?id=" .
                 (int)$product->id . "'>Editează</a> ";

            echo "<a href='admin_delete_product.php?id=" .
                 (int)$product->id .
                 "' onclick=\"return confirm('Sigur ștergi produsul?')\">Șterge</a>";

            echo "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Nu există produse în baza de date.";
    }
    ?>
</body>
</html>