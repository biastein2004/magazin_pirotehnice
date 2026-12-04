<?php
session_start();
require_once 'db.php';


if (isset($_GET['add_product'])) {
    $_SESSION['pending_product_id'] = (int)$_GET['add_product'];
    $_SESSION['pending_qty'] = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;
}
if (isset($_GET['redirect'])) {
    $_SESSION['redirect_after'] = $_GET['redirect'];
}

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email']);
    $parola = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($parola, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Dacă avea un produs ales înainte de login, îl adăugăm în tbl_cart
        if (isset($_SESSION['pending_product_id'])) {
            $pid = $_SESSION['pending_product_id'];
            $qty = $_SESSION['pending_qty'] ?? 1;

            $cart = $conn->prepare("INSERT INTO tbl_cart (user_id, product_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantity = quantity + ?");
            $cart->bind_param("iiii", $user['id'], $pid, $qty, $qty);
            $cart->execute();

            unset($_SESSION['pending_product_id'], $_SESSION['pending_qty']);
        }

        $pagina = $_SESSION['redirect_after'] ?? 'index.php';
        unset($_SESSION['redirect_after']);
        header("Location: " . $pagina);
        exit;
    } else {
        $mesaj = "Email sau parolă incorectă!";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="UTF-8"><title>Login Client</title></head>
<body>
    <h2>Autentificare client</h2>
    <?php if ($mesaj) echo "<p style='color:red;'>$mesaj</p>"; ?>

    <form method="POST">
        Email: <input type="email" name="email" required><br><br>
        Parolă: <input type="password" name="password" required><br><br>
        <button type="submit">Intră în cont</button>
    </form>
    <p>Nu ai cont? <a href="register.php">Creează unul aici</a></p>
</body>
</html>