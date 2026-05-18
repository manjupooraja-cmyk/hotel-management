<?php
require_once("../includes/auth.php");
requireLogin("admin");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/style.css">


    <title>Admin Dashboard</title>
</head>
<body>
   <div class="dashboard-container">

    <h2>Admin Dashboard</h2>
    <ul>
        <li><a href="manage_rooms.php">Manage Rooms</a></li>
        <li><a href="manage_staff.php">Manage Staff</a></li>
        <li><a href="view_reports.php">View Reports</a></li>
         <li><a href="view_feedback.php">View Feedback</a></li>
        <li><a href="../logout.php">Logout</a></li>
       

    </ul>
</div>
    
</body>
</html>
