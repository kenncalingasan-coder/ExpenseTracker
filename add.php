<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add New Expense</h2>
<form action="save.php" method="POST" style="width:50%; margin:auto;">
    <label>Amount:</label>
    <input type="number" step="0.01" name="amount" required>

    <label>Category:</label>
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="Food">Food</option>
        <option value="Transport">Transport</option>
        <option value="Bills">Bills</option>
        <option value="Shopping">Shopping</option>
        <option value="Others">Others</option>
    </select>

    <label>Description:</label>
    <input type="text" name="description">

    <label>Date:</label>
    <input type="date" name="expense_date" required>

    <button type="submit">Save Expense</button>
</form>
</body>
</html>
