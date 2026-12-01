<?php
include("Conectare.php");

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$productId) {
    exit('Produsul nu a fost selectat corect.');
}

try {
    $stmt = $pdo->prepare(
        "SELECT products.*, categories.name AS category_name
         FROM products
         INNER JOIN categories
             ON products.category_id = categories.id
         WHERE products.id = ? AND products.active = 1"
    );

    $stmt->bindParam(1, $productId, PDO::PARAM_INT);
    $stmt->execute();

    $product = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$product) {
        exit('Produsul nu a fost găsit.');
    }
} catch (PDOException $e) {
    exit('Nu s-au putut încărca datele produsului.');
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <p>
        <a href="products.php?category_id=<?= (int)$product->category_id ?>">
            Înapoi la <?= htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8') ?>
        </a>
    </p>

    <h1><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></h1>

    <?php
    if (!empty($product->image)) {
        echo '<p><img src="uploads/' .
             htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8') .
             '" alt="' .
             htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') .
             '" width="250"></p>';
    }
    ?>

    <p><strong>Cod produs:</strong>
        <?= htmlspecialchars($product->sku, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p><strong>Categorie:</strong>
        <?= htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p><strong>Descriere:</strong>
        <?= htmlspecialchars($product->description ?? '', ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p><strong>Risc:</strong>
        <?= htmlspecialchars($product->risk_category, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p><strong>Preț:</strong>
        <?= htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8') ?> lei
    </p>

    <p><strong>Stoc:</strong>
        <?= (int)$product->stock ?>
    </p>

    <form action="add_to_cart.php" method="post">
        <input
            type="hidden"
            name="product_id"
            value="<?= (int)$product->id ?>"
        >

        <label for="quantity">Cantitate:</label>
        <input
            type="number"
            id="quantity"
            name="quantity"
            min="1"
            max="<?= max(1, (int)$product->stock) ?>"
            value="1"
            required
        >

        <button type="submit">Adaugă în coș</button>
    </form>
</body>
</html>