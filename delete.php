<?php
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }
include "db.php";

$current_user = $_SESSION['user'];
$user_sql = $conn->query("SELECT id FROM users WHERE username='$current_user'");
$user_id = $user_sql->fetch_assoc()['id'];
$is_admin = ($current_user == 'admin');

$id = $_GET['id'];

if($is_admin) $sql = "DELETE FROM expenses WHERE id='$id'";
else $sql = "DELETE FROM expenses WHERE id='$id' AND user_id='$user_id'";

if($conn->query($sql) === TRUE) header("Location: index.php");
else echo $conn->error;
?>
