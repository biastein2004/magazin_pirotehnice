<?php
session_start();
unset($_SESSION['user_id'], $_SESSION['username']);
header("Location: login.php");
exit;
?>