<?php
session_start();
include("Conectare.php");

$error = '';

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bindParam(1, $username);
    $stmt->execute();

    $admin = $stmt->fetch(PDO::FETCH_OBJ);

    if ($admin && password_verify($password, $admin->password)) {
        $_SESSION['admin_id'] = $admin->id;
        $_SESSION['admin_username'] = $admin->username;

        header('Location: admin_home.php');
        exit();
    } else {
        $error = 'Date de login incorecte.';
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Login admin</title>
</head>
<body>
    <h1>Login admin</h1>

    <?php
    if ($error != '') {
        echo '<p style="color:red;">' .
             htmlspecialchars($error) .
             '</p>';
    }
    ?>

    <form action="" method="post">
        <p>
            <strong>Utilizator:</strong><br>
            <input type="text" name="username" required>
        </p>

        <p>
            <strong>Parolă:</strong><br>
            <input type="password" name="password" required>
        </p>

        <input type="submit" name="submit" value="Login">
    </form>
</body>
</html>