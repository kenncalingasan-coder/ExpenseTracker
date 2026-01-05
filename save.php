<?php
session_start();
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }
include "db.php";

$current_user = $_SESSION['user'];
$user_sql = $conn->query("SELECT id FROM users WHERE username='$current_user'");
$user_id = $user_sql->fetch_assoc()['id'];

$amount = $_POST['amount'];
$category = $_POST['category'];
$description = $_POST['description'];
$date = $_POST['expense_date'];

$sql = "INSERT INTO expenses (amount, category, description, expense_date, user_id)
        VALUES ('$amount', '$category', '$description', '$date', '$user_id')";

if ($conn->query($sql) === TRUE) header("Location: index.php");
else echo $conn->error;
?>
