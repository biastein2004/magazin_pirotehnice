<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit();
}

include("Conectare.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        $stmt->execute();

        echo 'Produsul a fost șters.';
    } catch (PDOException $e) {
        echo 'Produsul nu a putut fi șters.';
    }
} else {
    echo 'ID de produs incorect.';
}

echo '<p><a href="admin_home.php">Înapoi la produse</a></p>';
?>