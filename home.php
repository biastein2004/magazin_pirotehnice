<?php
session_start();
if (!isset($_SESSION['user_id'])) 
{
 header("Location: login.php");
 exit;
}

echo "Bine ai venit! <br>";
echo "<a href='logout.php'>Logout</a>";
echo '<br><a href="index.php">Vezi produsele</a>';
?>