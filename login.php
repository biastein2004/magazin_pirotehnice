<?php
session_start();
require_once "DBController.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $username = $_POST["username"];
    $password = $_POST["password"];

    $db = new DBController();

    $query = "SELECT id, username, password FROM users WHERE username = ?";
    $user = $db->getDBResult($query, [$username]);

    if ($user && password_verify($password, $user[0]["password"])) {
        $_SESSION["user_id"] = (int)$user[0]["id"];
        $_SESSION["username"] = $user[0]["username"];

        header("Location: home.php");
        exit;
    } else {
        echo "Username sau parolă incorectă";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Autentificare client</title>
</head>
<body>
    <h2>Autentificare client</h2>

    <form method="post">
        Username:
        <input type="text" name="username" required>
        <br><br>

        Parolă:
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>
    </form>

    <p>Nu ai cont? <a href="register.php">Creează unul aici</a></p>
</body>
</html>