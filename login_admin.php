<?php
session_start();
require_once 'DBController.php';

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $email = $_POST['email'];
    $parola = $_POST['password'];

    $db = new DBController();
    $query = "SELECT id, username, password FROM admin WHERE email = ?";
    $admin = $db->getDBResult($query, [$email]);

    if ($admin && password_verify($parola, $admin[0]['password'])) {
        $_SESSION['admin_id'] = (int)$admin[0]['id'];
        $_SESSION['admin_username'] = $admin[0]['username'];

        header("Location: index.php");
        exit;
    } else {
        $mesaj = "Date de admin incorecte!";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
</head>
<body>
    <h2>Autentificare Administrator</h2>

    <?php if ($mesaj) echo "<p style='color:red;'>$mesaj</p>"; ?>

    <form method="post">
        Email: <input type="email" name="email" required><br><br>
        Parolă: <input type="password" name="password" required><br><br>
        <button type="submit">Intră ca admin</button>
    </form>
</body>
</html>