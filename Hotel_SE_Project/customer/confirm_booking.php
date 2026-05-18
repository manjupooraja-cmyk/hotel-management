<?php
session_start();
include("../includes/db_connect.php");

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

/* ---------- CHECK GUEST DETAILS ---------- */
if (!isset($_SESSION['guest'])) {
    header("Location: guest_details.php");
    exit();
}

/* ---------- CHECK SELECTED ROOMS ---------- */
if (!isset($_SESSION['selected_rooms']) || !isset($_SESSION['total_amount'])) {
    die("Booking data missing. Please select rooms first.");
}

/* ---------- GET DATA ---------- */
$user_id = $_SESSION['user_id'];
$rooms_array = $_SESSION['selected_rooms'];
$total_amount = (int)$_SESSION['total_amount'];
$rooms_string = implode(",", $rooms_array);

$guest = $_SESSION['guest'];
$full_name = mysqli_real_escape_string($conn, $guest['full_name']);
$email     = mysqli_real_escape_string($conn, $guest['email']);
$phone     = mysqli_real_escape_string($conn, $guest['phone']);
$age       = mysqli_real_escape_string($conn, $guest['age']);
$address   = mysqli_real_escape_string($conn, $guest['address']);

/* ---------- SAVE TO DATABASE ---------- */
$query = mysqli_query($conn, "
    INSERT INTO bookings 
    (user_id, full_name, email, phone, age, address, rooms, total_amount, status, created_at)
    VALUES 
    ('$user_id', '$full_name', '$email', '$phone', '$age', '$address', '$rooms_string', '$total_amount', 'Booked', NOW())
");

if (!$query) {
    die("Database Error: " . mysqli_error($conn));
}

$booking_id = mysqli_insert_id($conn);

/* ---------- UPDATE ROOM AVAILABILITY ---------- */
foreach ($rooms_array as $room_no) {
    $room_no = trim($room_no);
    mysqli_query($conn, "
        UPDATE rooms 
        SET available_rooms = LEAST(GREATEST(available_rooms - 1, 0), total_rooms) 
        WHERE room_number='$room_no'
    ");
}

/* ---------- SEND EMAIL ---------- */
$subject = "Hotel Booking Confirmation";
$message = "
Dear $full_name,

Your room booking is CONFIRMED 🎉

Booking ID: #$booking_id
Rooms Booked: $rooms_string
Total Amount: ₹$total_amount

Thank you for choosing our hotel.

Regards,
Hotel Management
";
$headers = "From: Hotel Booking <hotel@example.com>";
@mail($email, $subject, $message, $headers);

/* ---------- CLEAR SESSION ---------- */
unset($_SESSION['selected_rooms']);
unset($_SESSION['total_amount']);
unset($_SESSION['guest']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Successful</title>
    <style>
        body {
            background:#0f172a;
            font-family:Segoe UI, sans-serif;
            color:#fff;
        }
        .page-container {
            width:500px;
            margin:50px auto;
            background:#020617;
            padding:30px;
            border-radius:18px;
            text-align:center;
            box-shadow:0 0 20px rgba(0,0,0,0.5);
        }
        h2 {
            margin-bottom:15px;
        }
        p {
            margin:8px 0;
        }
        .success-box {
            background:#16a34a;
            color:#fff;
            padding:12px;
            border-radius:8px;
            margin:15px 0;
            font-weight:600;
            font-size:16px;
        }
        a {
            display:inline-block;
            margin-top:20px;
            padding:10px 20px;
            background:#3b82f6;
            color:#fff;
            text-decoration:none;
            border-radius:8px;
        }
        a:hover { background:#2563eb; }
    </style>
</head>
<body>

<div class="page-container">
    <h2>🎉 Booking Successful!</h2>

    <div class="success-box">Booking ID: #<?= $booking_id ?></div>

    <p><strong>Full Name:</strong> <?= htmlspecialchars($full_name) ?></p>
    <p><strong>Rooms Booked:</strong> <?= htmlspecialchars($rooms_string) ?></p>
    <p><strong>Total Amount:</strong> ₹<?= htmlspecialchars($total_amount) ?></p>

    <p>📧 Confirmation email has been sent to <strong><?= htmlspecialchars($email) ?></strong></p>

    <a href="../dashboard.php">⬅ Go to Dashboard</a>
</div>

</body>
</html>