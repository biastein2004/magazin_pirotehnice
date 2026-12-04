<?php
session_start();
require_once 'db.php';

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email']);
    $parola = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($parola, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header("Location: admin_dashboard.php");
        exit;
    } else {
        $mesaj = "Date de admin incorecte!";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="UTF-8"><title>Login Admin</title></head>
<body>
    <h2>Autentificare Administrator</h2>
    <?php if ($mesaj) echo "<p style='color:red;'>$mesaj</p>"; ?>

    <form method="POST">
        Email: <input type="email" name="email" required><br><br>
        Parolă: <input type="password" name="password" required><br><br>
        <button type="submit">Intră ca admin</button>
    </form>
</body>
</html>