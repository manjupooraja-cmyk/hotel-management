<?php
require_once("../includes/auth.php");
requireLogin("receptionist");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/style.css">

    <title>Receptionist Dashboard</title>
</head>
<body>
   <div class="dashboard-container">

     <h2>Receptionist Dashboard</h2>
    <ul>
        <li><a href="checkin.php">Customer Check-In</a></li>
        <li><a href="checkout.php">Customer Check-Out</a></li>
        <li><a href="customer_details.php">Manage Customer Details</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</div>

   
</body>
</html>
