<?php
require_once 'Conectare.php';

try {
    $stmt = $pdo->query(
        "SELECT id, name, description, image
         FROM categories
         ORDER BY id"
    );

    $categories = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    exit('Nu s-au putut încărca categoriile.');
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Categorii de produse</title>
</head>
<body>
    <h1>Categorii de produse</h1>

    <?php
    if (count($categories) > 0) {
        foreach ($categories as $category) {
            echo '<article>';
            echo '<h2>' . htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') . '</h2>';
            echo '<p>' . htmlspecialchars($category->description ?? '', ENT_QUOTES, 'UTF-8') . '</p>';

            if (!empty($category->image)) {
                echo '<img src="uploads/' .
                     htmlspecialchars($category->image, ENT_QUOTES, 'UTF-8') .
                     '" alt="' .
                     htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') .
                     '" width="150">';
            }

            echo '<p><a href="products.php?category_id=' .
                 (int)$category->id .
                 '">Vezi produsele</a></p>';

            echo '</article>';
        }
    } else {
        echo 'Nu există categorii în baza de date.';
    }
    ?>
</body>
</html>