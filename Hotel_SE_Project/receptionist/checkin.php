<?php
session_start();
include("../includes/db_connect.php");

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../login.php");
    exit();
}

$success_msg = "";

/* ---------- HANDLE FORM SUBMISSION ---------- */
if (isset($_POST['submit'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $room  = mysqli_real_escape_string($conn, $_POST['room_no']);
    $date  = mysqli_real_escape_string($conn, $_POST['checkin_date']);

    $query = mysqli_query($conn, "
        INSERT INTO checkin_customers (customer_name, phone, room_no, checkin_date)
        VALUES ('$name', '$phone', '$room', '$date')
    ");

    if ($query) {
        $success_msg = "Customer <strong>$name</strong> checked in successfully!";
    } else {
        $success_msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Check-In</title>
    <style>
        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#0f172a;
            font-family:Segoe UI, sans-serif;
        }
        .checkin-box{
            width:400px;
            background:#020617;
            padding:25px;
            border-radius:16px;
            color:#fff;
            box-shadow:0 0 30px rgba(0,0,0,.4);
        }
        .checkin-box h2{
            text-align:center;
            margin-bottom:15px;
        }
        label{
            display:block;
            margin-top:12px;
            font-size:14px;
        }
        input{
            width:100%;
            padding:10px;
            margin-top:6px;
            border-radius:8px;
            border:none;
            background:#1e293b;
            color:#fff;
        }
        button{
            width:100%;
            padding:12px;
            margin-top:16px;
            border:none;
            border-radius:10px;
            background:#3b82f6;
            color:#fff;
            font-size:15px;
            cursor:pointer;
        }
        .success-box{
            background:#16a34a;
            color:#fff;
            padding:10px;
            border-radius:8px;
            text-align:center;
            margin-bottom:12px;
            font-size:14px;
        }
        .back{
            display:block;
            text-align:center;
            margin-top:12px;
            color:#93c5fd;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="checkin-box">

    <h2>🏨 Customer Check-In</h2>

    <?php if($success_msg){ ?>
        <div class="success-box"><?= $success_msg ?></div>
    <?php } ?>

    <form method="POST">

        <label>Customer Name</label>
        <input type="text" name="customer_name" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Room Number</label>
        <input type="text" name="room_no" required>

        <label>Check-In Date</label>
        <input type="date" name="checkin_date" required>

        <button type="submit" name="submit">Check-In</button>

    </form>

    <a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>