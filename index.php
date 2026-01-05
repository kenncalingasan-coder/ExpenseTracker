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

$month = isset($_GET['month']) ? $_GET['month'] : date("Y-m");
$start = $month . "-01";
$end = date("Y-m-t", strtotime($start));

if($is_admin){
    $sql = "SELECT e.*, u.username FROM expenses e JOIN users u ON e.user_id=u.id
            WHERE expense_date BETWEEN '$start' AND '$end' ORDER BY expense_date DESC";
    $total_sql = "SELECT SUM(amount) AS total FROM expenses WHERE expense_date BETWEEN '$start' AND '$end'";
}else{
    $sql = "SELECT * FROM expenses WHERE user_id='$user_id' AND expense_date BETWEEN '$start' AND '$end' ORDER BY expense_date DESC";
    $total_sql = "SELECT SUM(amount) AS total FROM expenses WHERE user_id='$user_id' AND expense_date BETWEEN '$start' AND '$end'";
}

$data = $conn->query($sql);
$total = $conn->query($total_sql)->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<a href="logout.php" style="float:right; margin:15px; color:red;">Logout</a>
<?php if($is_admin): ?>
<a href="register.php" class="btn" style="background:orange;">+ Add User</a>
<?php endif; ?>

<h2>Expense Tracker</h2>
<a href="add.php" class="btn">+ Add Expense</a>

<form method="GET" style="width:50%; margin:auto; text-align:center;">
    <label>Filter by Month:</label>
    <input type="month" name="month" value="<?php echo $month; ?>">
    <button type="submit">Filter</button>
</form>

<h3>Total for <?php echo $month; ?>:  
    <b>₱<?php echo number_format($total, 2); ?></b>
</h3>

<table>
    <tr>
        <th>Date</th>
        <?php if($is_admin) echo "<th>User</th>"; ?>
        <th>Category</th>
        <th>Description</th>
        <th>Amount</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $row['expense_date'] ?></td>
        <?php if($is_admin) echo "<td>{$row['username']}</td>"; ?>
        <td><?= $row['category'] ?></td>
        <td><?= $row['description'] ?></td>
        <td>₱<?= number_format($row['amount'], 2) ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this expense?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
