<?php
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }
include "db.php";

$current_user = $_SESSION['user'];
$user_sql = $conn->query("SELECT id FROM users WHERE username='$current_user'");
$user_id = $user_sql->fetch_assoc()['id'];
$is_admin = ($current_user == 'admin');

$id = $_POST['id'];
$amount = $_POST['amount'];
$category = $_POST['category'];
$description = $_POST['description'];
$date = $_POST['expense_date'];

if($is_admin){
    $sql = "UPDATE expenses SET amount='$amount', category='$category', description='$description', expense_date='$date' WHERE id='$id'";
}else{
    $sql = "UPDATE expenses SET amount='$amount', category='$category', description='$description', expense_date='$date' WHERE id='$id' AND user_id='$user_id'";
}

if($conn->query($sql) === TRUE) header("Location: index.php");
else echo $conn->error;
?>
