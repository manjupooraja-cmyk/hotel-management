<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['next'])) {

    $_SESSION['guest'] = [
        'full_name' => $_POST['full_name'],
        'age'       => $_POST['age'],
        'phone'     => $_POST['phone'],
        'email'     => $_POST['email'],
        'address'   => $_POST['address']
    ];

    header("Location: select_room.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Guest Details</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <h2>Guest Details</h2>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="full_name" placeholder="Enter full name" required>

        <label>Age</label>
        <input type="number" name="age" placeholder="Enter age" required>

        <label>Phone Number</label>
        <input type="text" name="phone" placeholder="Enter phone number" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email" required>

        <label>Address</label>
        <textarea name="address" placeholder="Enter address" required></textarea>

        <input type="submit" name="next" value="Next → Select Room">

    </form>

  <a href="../dashboard.php" style="margin-top:20px; display:block;">
            ⬅ Back to Dashboard
        </a>

</div>

</body>
</html>
