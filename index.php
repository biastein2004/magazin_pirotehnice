<?php
session_start();
if (isset($_SESSION['user_id'])) {
    echo "Ești logat ca client: <b>" . $_SESSION['username'] . "</b> (ID: " . $_SESSION['user_id'] . ")";
    echo "<br><a href='logout.php'>Logout client</a>";
} else {
    echo "Nu ești logat. <a href='login.php'>Login</a> | <a href='register.php'>Register</a>";
}
?>