<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit();
}

include("Conectare.php");

$error = '';
$success = '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('ID de produs incorect.');
}

if (isset($_POST['submit'])) {
    if (!empty($_POST['id']) && is_numeric($_POST['id'])) {
        $id = (int)$_POST['id'];

        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $categoryId = filter_var(
            $_POST['category_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (
            $name === '' ||
            $sku === '' ||
            $categoryId === false ||
            $categoryId === null ||
            !is_numeric($price)
        ) {
            $error = 'Completează corect câmpurile obligatorii.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    "UPDATE products
                     SET name = ?, sku = ?, image = ?, price = ?,
                         description = ?, category_id = ?
                     WHERE id = ?"
                );

                $stmt->bindParam(1, $name);
                $stmt->bindParam(2, $sku);
                $stmt->bindParam(3, $image);
                $stmt->bindParam(4, $price);
                $stmt->bindParam(5, $description);
                $stmt->bindParam(6, $categoryId, PDO::PARAM_INT);
                $stmt->bindParam(7, $id, PDO::PARAM_INT);
                $stmt->execute();

                $success = 'Produsul a fost modificat.';
            } catch (PDOException $e) {
                $error = 'Produsul nu a putut fi modificat. Verifică dacă SKU-ul este unic.';
            }
        }
    } else {
        $error = 'ID de produs incorect.';
    }
}

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bindParam(1, $id, PDO::PARAM_INT);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$product) {
        exit('Produsul nu a fost găsit.');
    }

    $categories = $pdo->query(
        "SELECT id, name FROM categories ORDER BY name"
    )->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    exit('Nu s-au putut încărca datele produsului.');
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Modificare produs</title>
</head>
<body>
    <h1>Modificare produs</h1>

    <?php
    if ($error !== '') {
        echo '<p style="color:red;">' .
             htmlspecialchars($error) .
             '</p>';
    }

    if ($success !== '') {
        echo '<p style="color:green;">' .
             htmlspecialchars($success) .
             '</p>';
    }
    ?>

    <form action="" method="post">
        <input type="hidden" name="id" value="<?= (int)$id ?>">

        <p>
            <strong>Nume:</strong><br>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($product->name) ?>" required>
        </p>

        <p>
            <strong>SKU:</strong><br>
            <input type="text" name="sku"
                   value="<?= htmlspecialchars($product->sku) ?>" required>
        </p>

        <p>
            <strong>Imagine:</strong><br>
            <input type="text" name="image"
                   value="<?= htmlspecialchars($product->image ?? '') ?>">
        </p>

        <p>
            <strong>Preț:</strong><br>
            <input type="number" name="price" min="0" step="0.01"
                   value="<?= htmlspecialchars($product->price) ?>" required>
        </p>

        <p>
            <strong>Descriere:</strong><br>
            <textarea name="description"><?= htmlspecialchars($product->description ?? '') ?></textarea>
        </p>

        <p>
            <strong>Categorie:</strong><br>
            <select name="category_id" required>
                <?php
                foreach ($categories as $category) {
                    $selected = (int)$category->id === (int)$product->category_id
                        ? ' selected'
                        : '';

                    echo '<option value="' . (int)$category->id . '"' .
                         $selected . '>' .
                         htmlspecialchars($category->name) .
                         '</option>';
                }
                ?>
            </select>
        </p>

        <input type="submit" name="submit" value="Salvează">
        <a href="admin_home.php">Înapoi</a>
    </form>
</body>
</html>