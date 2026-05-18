<?php
include("includes/db_connect.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Check if username already exists
    $check_sql = "SELECT id FROM users WHERE username = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "s", $username);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);

    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        $message = "Username already exists!";
    } else {

        // HASH PASSWORD (MOST IMPORTANT)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new customer
        $insert_sql = "INSERT INTO users (username, password, role)
                       VALUES (?, ?, 'customer')";
        $insert_stmt = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($insert_stmt, "ss", $username, $hashed_password);

        if (mysqli_stmt_execute($insert_stmt)) {
            $message = "Registration successful! You can login now.";
        } else {
            $message = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Hotel Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card">

    <h2>Customer Registration</h2>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <input type="submit" value="Register">
    </form>

    <?php if (!empty($message)) { ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <a href="login.php">Go to Login</a>
</div>
</div>
</body>
</html>
