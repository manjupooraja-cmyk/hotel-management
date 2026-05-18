<?php
session_start();

/* ---------- VALIDATE POST DATA ---------- */
if (empty($_POST['rooms']) || empty($_POST['total'])) {
    die("Invalid booking request. Please select rooms first.");
}

/* ---------- STORE IN SESSION ---------- */
$rooms = trim($_POST['rooms']);
$total = (int)$_POST['total'];

// Convert comma-separated rooms string into an array and trim spaces
$_SESSION['selected_rooms'] = array_map('trim', explode(",", $rooms));
$_SESSION['total_amount']  = $total;

/* ---------- REDIRECT TO CONFIRMATION PAGE ---------- */
header("Location: confirm_booking.php");
exit();