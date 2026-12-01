<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit();
}

include("Conectare.php");

$error = '';
$success = '';

try {
    $categories = $pdo->query(
        "SELECT id, name FROM categories ORDER BY name"
    )->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    exit('Nu s-au putut încărca categoriile.');
}

if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $sku = trim($_POST['sku'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId = filter_var(
        $_POST['category_id'] ?? '',
        FILTER_VALIDATE_INT
    );
    $riskCategory = $_POST['risk_category'] ?? '';
    $stock = filter_var(
        $_POST['stock'] ?? '',
        FILTER_VALIDATE_INT
    );

    $validRiskCategories = ['F1', 'F2', 'F3', 'F4', 'T1', 'T2', 'P1', 'P2', 'NONE'];

    if (
        $name === '' ||
        $sku === '' ||
        $categoryId === false ||
        $categoryId === null ||
        !is_numeric($price) ||
        (float)$price < 0 ||
        $stock === false ||
        $stock === null ||
        $stock < 0 ||
        !in_array($riskCategory, $validRiskCategories, true)
    ) {
        $error = 'Completează corect toate câmpurile obligatorii.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO products
                    (category_id, sku, name, image, price, description,
                     risk_category, stock)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bindParam(1, $categoryId, PDO::PARAM_INT);
            $stmt->bindParam(2, $sku);
            $stmt->bindParam(3, $name);
            $stmt->bindParam(4, $image);
            $stmt->bindParam(5, $price);
            $stmt->bindParam(6, $description);
            $stmt->bindParam(7, $riskCategory);
            $stmt->bindParam(8, $stock, PDO::PARAM_INT);
            $stmt->execute();

            $success = 'Produsul a fost adăugat.';
        } catch (PDOException $e) {
            $error = 'Produsul nu a putut fi adăugat. Verifică dacă SKU-ul este unic.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă produs</title>
</head>
<body>
    <h1>Adaugă produs</h1>

    <?php
    if ($error !== '') {
        echo '<p style="color:red;">' .
             htmlspecialchars($error, ENT_QUOTES, 'UTF-8') .
             '</p>';
    }

    if ($success !== '') {
        echo '<p style="color:green;">' .
             htmlspecialchars($success, ENT_QUOTES, 'UTF-8') .
             '</p>';
    }
    ?>

    <form action="" method="post">
        <p>
            <strong>Nume produs:</strong><br>
            <input type="text" name="name" required>
        </p>

        <p>
            <strong>Cod produs (SKU):</strong><br>
            <input type="text" name="sku" maxlength="30" required>
        </p>

        <p>
            <strong>Categorie:</strong><br>
            <select name="category_id" required>
                <option value="">Alege o categorie</option>
                <?php
                foreach ($categories as $category) {
                    echo '<option value="' . (int)$category->id . '">' .
                         htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') .
                         '</option>';
                }
                ?>
            </select>
        </p>

        <p>
            <strong>Imagine:</strong><br>
            <input type="text" name="image" placeholder="f1-001.jpg">
        </p>

        <p>
            <strong>Preț:</strong><br>
            <input type="number" name="price" min="0" step="0.01" required>
        </p>

        <p>
            <strong>Descriere:</strong><br>
            <textarea name="description"></textarea>
        </p>

        <p>
            <strong>Categorie de risc:</strong><br>
            <select name="risk_category" required>
                <option value="F1">F1</option>
                <option value="F2">F2</option>
                <option value="F3">F3</option>
                <option value="F4">F4</option>
                <option value="T1">T1</option>
                <option value="T2">T2</option>
                <option value="P1">P1</option>
                <option value="P2">P2</option>
                <option value="NONE">NONE</option>
            </select>
        </p>

        <p>
            <strong>Stoc:</strong><br>
            <input type="number" name="stock" min="0" required>
        </p>

        <p>
            <input type="submit" name="submit" value="Adaugă produs">
            <a href="index.php">Înapoi la categorii</a>
        </p>
    </form>
</body>
</html>