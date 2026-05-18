<?php
session_start();
include("includes/db_connect.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Prepared statement (secure)
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            // Verify hashed password
            if (password_verify($password, $row["password"])) {

                $_SESSION["user_id"] = $row["id"];
                $_SESSION["role"] = $row["role"];

                // Role-based redirect
                if ($row["role"] === "admin") {
                    header("Location: admin/dashboard.php");
                } elseif ($row["role"] === "receptionist") {
                    header("Location: receptionist/dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();

            } else {
                $message = "Incorrect password!";
            }

        } else {
            $message = "User not found!";
        }

    } else {
        $message = "Something went wrong. Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Hotel Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
      <!-- your login form -->
       <h2>Login</h2>

    <form method="POST" autocomplete="off">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <input type="submit" value="Login">
    </form>

    <?php if (!empty($message)) { ?>
        <div class="error"><?php echo $message; ?></div>
    <?php } ?>

    <a href="index.php">Back to Home</a>
  </div>
</div>



</body>
</html>
