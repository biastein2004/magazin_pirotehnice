<?php
include("Conectare.php");

$categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);

if (!$categoryId) {
    exit('Categoria nu a fost selectată corect.');
}

try {
    $categoryStmt = $pdo->prepare(
        "SELECT name FROM categories WHERE id = ?"
    );
    $categoryStmt->bindParam(1, $categoryId, PDO::PARAM_INT);
    $categoryStmt->execute();
    $category = $categoryStmt->fetch(PDO::FETCH_OBJ);

    if (!$category) {
        exit('Categoria nu a fost găsită.');
    }

    $stmt = $pdo->prepare(
        "SELECT id, name, sku, image, description, risk_category, price, stock
         FROM products
         WHERE category_id = ? AND active = 1
         ORDER BY id"
    );
    $stmt->bindParam(1, $categoryId, PDO::PARAM_INT);
    $stmt->execute();

    $products = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    exit('Nu s-au putut încărca produsele.');
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Produse</title>
</head>
<body>
    <h1>Produse din categoria <?= htmlspecialchars($category->name) ?></h1>
    <p><b>Produsele disponibile</b></p>

    <?php
    if (count($products) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr>
                <th>Nume produs</th>
                <th>Cod produs</th>
                <th>Imagine</th>
                <th>Descriere</th>
                <th>Categorie risc</th>
                <th>Preț</th>
                <th>Stoc</th>
                <th>Detalii</th>
              </tr>";

        foreach ($products as $product) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($product->name) . "</td>";
            echo "<td>" . htmlspecialchars($product->sku) . "</td>";
            echo "<td>";

            if (!empty($product->image)) {
                echo "<img src='uploads/" .
                     htmlspecialchars($product->image) .
                     "' alt='Imagine produs' width='100'>";
            }

            echo "</td>";
            echo "<td>" . htmlspecialchars($product->description ?? '') . "</td>";
            echo "<td>" . htmlspecialchars($product->risk_category) . "</td>";
            echo "<td>" . htmlspecialchars($product->price) . " lei</td>";
            echo "<td>" . (int)$product->stock . "</td>";
            echo "<td><a href='product.php?id=" .
                 (int)$product->id .
                 "'>Vezi produsul</a></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Nu există produse în această categorie.";
    }
    ?>

    <p><a href="index.php">Înapoi la categorii</a></p>
</body>
</html>