<?php
require_once 'DBController.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $full_name = $_POST['full_name'];
    $birth_date = $_POST['birth_date'];
    $account_type = $_POST['account_type'];
    $company_name = $_POST['company_name'] ?? '';
    $cui = $_POST['cui'] ?? '';

    $dataNasterii = date_create($birth_date);
    $azi = date_create('today');

    if (!$dataNasterii || $birth_date > date('Y-m-d')) {
        echo "Data nașterii nu este validă!";
    } elseif (date_diff($dataNasterii, $azi)->y < 18) {
        echo "Trebuie să ai minim 18 ani!";
    } elseif (
        $account_type == 'b2b' &&
        ($company_name == '' || $cui == '')
    ) {
        echo "Pentru firmă trebuie să completezi denumirea și CUI-ul!";
    } else {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $db = new DBController();

        $query = "INSERT INTO users
            (username, email, password, full_name, account_type, birth_date, age_verified)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

        try {
            $db->updateDB($query, 
            [
                $username,
                $email,
                $password,
                $full_name,
                $account_type,
                $birth_date,
                1
            ]);

            if ($account_type == 'b2b') {
                $user_id = $db->getConnection()->lastInsertId();

                $query = "INSERT INTO companies (user_id, name, cui, contact_email)
                          VALUES (?, ?, ?, ?)";

                $db->updateDB($query, 
                [
                    $user_id,
                    $company_name,
                    $cui,
                    $email
                ]);
            }

            echo "Înregistrare reușită!";
        } catch (Exception $e) {
            echo "Eroare: " . $e->getMessage();
        }
    }
}
?>

<form method="post">
    Tip cont:
    <select name="account_type" onchange="document.getElementById('firma').style.display =
        this.value == 'b2b' ? 'block' : 'none'">
        <option value="b2c">Persoană fizică</option>
        <option value="b2b">Firmă</option>
    </select>
    <br><br>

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