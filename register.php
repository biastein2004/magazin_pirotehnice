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
    $username     = trim($_POST['username']);
    $email        = trim($_POST['email']);
    $parola       = $_POST['password'];
    $full_name    = trim($_POST['full_name']);
    $birth_date   = $_POST['birth_date'];
    $account_type = $_POST['account_type']; // 'b2c' sau 'b2b'
    $company_name = trim($_POST['company_name'] ?? '');
    $cui          = trim($_POST['cui'] ?? '');

    // Verificare varsta client
    $varsta = date_diff(date_create($birth_date), date_create('today'))->y;

    if ($varsta < 18) {
        $mesaj = "Trebuie să ai minim 18 ani!";
    } elseif ($account_type === 'b2b' && ($company_name === '' || $cui === '')) {
        $mesaj = "Pentru firmă trebuie să completezi denumirea și CUI-ul!";
    } else {
        // Verificăm dacă există deja emailul sau username-ul
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $check->bind_param("ss", $email, $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $mesaj = "Emailul sau username-ul există deja!";
        } else {
            // Salvare utilizator în tabelul users
            $parola_hash = password_hash($parola, PASSWORD_DEFAULT);
            $age_verified = 1;

            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, account_type, birth_date, age_verified) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssi", $username, $email, $parola_hash, $full_name, $account_type, $birth_date, $age_verified);
            $stmt->execute();
            $user_id = $conn->insert_id;

            // Salvare in tabelul companies daca e B2B
            if ($account_type === 'b2b') {
                $stmt2 = $conn->prepare("INSERT INTO companies (user_id, name, cui, contact_email) VALUES (?, ?, ?, ?)");
                $stmt2->bind_param("isss", $user_id, $company_name, $cui, $email);
                $stmt2->execute();
            }

            
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;

           
            if (isset($_SESSION['pending_product_id'])) {
                $pid = $_SESSION['pending_product_id'];
                $qty = $_SESSION['pending_qty'] ?? 1;

                $cart = $conn->prepare("INSERT INTO tbl_cart (user_id, product_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantity = quantity + ?");
                $cart->bind_param("iiii", $user_id, $pid, $qty, $qty);
                $cart->execute();

                unset($_SESSION['pending_product_id'], $_SESSION['pending_qty']);
            }

            $pagina = $_SESSION['redirect_after'] ?? 'index.php';
            unset($_SESSION['redirect_after']);
            header("Location: " . $pagina);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head><meta charset="UTF-8"><title>Înregistrare</title></head>
<body>
    <h2>Creare cont client</h2>
    <?php if ($mesaj) echo "<p style='color:red;'>$mesaj</p>"; ?>

    <form method="POST">
        Tip cont:
        <select name="account_type" id="tip" onchange="document.getElementById('firma').style.display = this.value === 'b2b' ? 'block' : 'none'">
            <option value="b2c">Persoană fizică</option>
            <option value="b2b">Firmă</option>
        </select><br><br>

        Username: <input type="text" name="username" required><br><br>
        Nume complet: <input type="text" name="full_name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Data nașterii: <input type="date" name="birth_date" required><br><br>
        Parolă: <input type="password" name="password" required><br><br>

        <div id="firma" style="display:none;">
            Denumire firmă: <input type="text" name="company_name"><br><br>
            CUI: <input type="text" name="cui"><br><br>
        </div>

        <button type="submit">Înregistrare</button>
    </form>
    <p>Ai deja cont? <a href="login.php">Autentifică-te</a></p>
</body>
</html>