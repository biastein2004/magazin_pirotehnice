<?php
session_start();
require_once 'db.php';

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $parola   = $_POST['password'];

    $check = $conn->prepare("SELECT id FROM admin WHERE email = ? OR username = ?");
    $check->bind_param("ss", $email, $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $mesaj = "Acest admin există deja!";
    } else {
        $parola_hash = password_hash($parola, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admin (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $parola_hash);
        $stmt->execute();

        $_SESSION['admin_id'] = $conn->insert_id;
        $_SESSION['admin_username'] = $username;

        header("Location: admin_dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="UTF-8"><title>Înregistrare Admin</title></head>
<body>
    <h2>Creare cont Administrator</h2>
    <?php if ($mesaj) echo "<p style='color:red;'>$mesaj</p>"; ?>

    <form method="POST">
        Username: <input type="text" name="username" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Parolă: <input type="password" name="password" required><br><br>
        <button type="submit">Creează admin</button>
    </form>
</body>
</html>