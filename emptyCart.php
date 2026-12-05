<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) 
{
    header("Location: login.php");
    exit;
}

$db = new DBController();
$user_id = $_SESSION['user_id'];

$db->updateDB("DELETE FROM tbl_cart WHERE user_id = ?", [$user_id]);

header("Location: cart.php");
exit;
?>