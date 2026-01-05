<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
include "db.php";

$current_user = $_SESSION['user'];
$user_sql = $conn->query("SELECT id FROM users WHERE username='$current_user'");
$user_id = $user_sql->fetch_assoc()['id'];
$is_admin = ($current_user == 'admin');

$id = $_GET['id'];
if($is_admin){
    $sql = "SELECT * FROM expenses WHERE id=$id";
}else{
    $sql = "SELECT * FROM expenses WHERE id=$id AND user_id='$user_id'";
}
$expense = $conn->query($sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Expense</h2>
<form action="update.php" method="POST" style="width:50%; margin:auto;">
    <input type="hidden" name="id" value="<?= $expense['id'] ?>">

    <label>Amount:</label>
    <input type="number" step="0.01" name="amount" value="<?= $expense['amount'] ?>" required>

    <label>Category:</label>
    <select name="category" required>
        <option <?= $expense['category']=="Food" ? "selected" : "" ?>>Food</option>
        <option <?= $expense['category']=="Transport" ? "selected" : "" ?>>Transport</option>
        <option <?= $expense['category']=="Bills" ? "selected" : "" ?>>Bills</option>
        <option <?= $expense['category']=="Shopping" ? "selected" : "" ?>>Shopping</option>
        <option <?= $expense['category']=="Others" ? "selected" : "" ?>>Others</option>
    </select>

    <label>Description:</label>
    <input type="text" name="description" value="<?= $expense['description'] ?>">

    <label>Date:</label>
    <input type="date" name="expense_date" value="<?= $expense['expense_date'] ?>" required>

    <button type="submit">Update Expense</button>
</form>
</body>
</html>
