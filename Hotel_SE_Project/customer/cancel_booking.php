<?php
session_start();
include("../includes/db_connect.php");

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

/* ---------- VALIDATE BOOKING ID ---------- */
if (!isset($_GET['id'])) {
    header("Location: mybookings.php");
    exit();
}

$booking_id = (int)$_GET['id'];
$user_id    = $_SESSION['user_id'];

/* ---------- FETCH BOOKING ROOMS ---------- */
$q = mysqli_query($conn, "
    SELECT rooms, status 
    FROM bookings 
    WHERE id='$booking_id' 
      AND user_id='$user_id'
");

if (mysqli_num_rows($q) == 0) {
    // Booking not found
    header("Location: mybookings.php");
    exit();
}

$data = mysqli_fetch_assoc($q);

/* ---------- ONLY CANCEL IF NOT ALREADY CANCELLED ---------- */
if ($data['status'] !== 'Cancelled') {

    $roomList = explode(",", $data['rooms']);

    /* ---------- UPDATE BOOKING STATUS ---------- */
    mysqli_query($conn, "
        UPDATE bookings 
        SET status='Cancelled'
        WHERE id='$booking_id'
    ");

    /* ---------- UPDATE ROOMS TO AVAILABLE ---------- */
    foreach ($roomList as $room) {
        $room = trim($room);
        mysqli_query($conn, "
            UPDATE rooms 
            SET status='Available'
            WHERE room_number='$room'
        ");
    }
}

/* ---------- REDIRECT BACK ---------- */
header("Location: mybookings.php");
exit();