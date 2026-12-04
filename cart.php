<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=cart.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT c.product_id, c.quantity, p.name, p.price 
    FROM tbl_cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$items = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="UTF-8"><title>Coșul meu (Test)</title></head>
<body>
    <h2>Coșul lui <?= htmlspecialchars($_SESSION['username']) ?></h2>
    <?php while ($row = $items->fetch_assoc()): ?>
        <p><?= htmlspecialchars($row['name']) ?> — Cantitate: <?= $row['quantity'] ?> — Preț: <?= $row['price'] ?> lei</p>
    <?php endwhile; ?>
    <a href="index.php">Înapoi</a>
</body>
</html>