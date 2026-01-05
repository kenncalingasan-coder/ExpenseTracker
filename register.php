<?php
include "db.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    // Prevent anyone from registering as admin
    if(strtolower($username) == 'admin'){
        $error = "Cannot register as admin!";
    } else {
        $check = $conn->query("SELECT * FROM users WHERE username='$username'");
        if($check->num_rows > 0){
            $error = "Username already exists!";
        } else {
            $conn->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");
            $success = "User registered successfully! You can now <a href='login.php'>login</a>.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Register New User</h2>
<form method="POST" style="width:50%; margin:auto;">
    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit" name="register">Register</button>

    <?php 
    if(isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>";
    if(isset($success)) echo "<p style='color:green; text-align:center;'>$success</p>";
    ?>
</form>
<p style="text-align:center; margin-top:10px;">
    Already have an account? <a href="login.php">Login Here</a>
</p>
</body>
</html>
