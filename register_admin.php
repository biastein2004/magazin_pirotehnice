<?php
require_once 'DBController.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $db = new DBController();

   $query = "INSERT INTO admin (username, email, password) VALUES (?, ?, ?)";

try {
    $db->updateDB($query, [$username, $email, $password]);
    echo "Înregistrare reușită!";
} catch (Exception $e) {
    echo "Eroare: " . $e->getMessage();
}
}
?>


<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Înregistrare Admin</title>
</head>
<body>
    <h2>Creare cont Administrator</h2>

    <form method="post">
        Username: <input type="text" name="username" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Parolă: <input type="password" name="password" required><br><br>
        <button type="submit">Creează admin</button>
    </form>

    <p><a href="login_admin.php">Mergi la autentificare</a></p>
</body>
</html>