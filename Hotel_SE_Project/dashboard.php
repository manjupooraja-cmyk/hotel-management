<?php
require_once("includes/auth.php");
requireLogin("customer");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard-container">

    <h2>Welcome Customer</h2>

    <ul>
        <li><a href="customer/guest_details.php">Book Room</a></li>
        <li><a href="customer/my_bookings.php">My Bookings</a></li>
        <li><a href="customer/feedback.php">Give Feedback</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

</body>
</html>
