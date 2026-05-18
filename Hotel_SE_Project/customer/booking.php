<?php
session_start();
include("../includes/db_connect.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

$message = "";

// Handle booking
if (isset($_POST['book'])) {

    $user_id   = $_SESSION['user_id'];
    $room_id   = $_POST['room_id'];
    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    // Personal info
    $full_name = $_POST['full_name'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $age       = $_POST['age'];
    $address   = $_POST['address'];
    $rooms_count = $_POST['rooms_count'];

    $days = (strtotime($check_out) - strtotime($check_in)) / 86400;

    if ($days <= 0) {
        $message = "Invalid dates selected!";
    } else {

        // Get room info
        $roomQ = mysqli_query($conn, "
            SELECT room_number, price 
            FROM rooms 
            WHERE id='$room_id'
        ");

        if (mysqli_num_rows($roomQ) == 1) {

            $room = mysqli_fetch_assoc($roomQ);
            $room_number = $room['room_number'];
            $total_price = $days * $room['price'] * $rooms_count;

            // Insert booking
            mysqli_query($conn, "
                INSERT INTO bookings 
                (user_id, room_id, room_number, check_in, check_out, total_price, 
                 full_name, email, phone, age, address, rooms_count)
                VALUES
                ('$user_id', '$room_id', '$room_number', '$check_in', '$check_out', '$total_price',
                 '$full_name', '$email', '$phone', '$age', '$address', '$rooms_count')
            ");

            $booking_id = mysqli_insert_id($conn);

            // Create payment record
            mysqli_query($conn, "
                INSERT INTO payments (booking_id, amount)
                VALUES ('$booking_id', '$total_price')
            ");

            header("Location: payment.php?booking_id=$booking_id");
            exit();

        } else {
            $message = "Room not found!";
        }
    }
}

// Fetch rooms
$rooms = mysqli_query($conn, "SELECT * FROM rooms");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Room</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="page-container">

    <h2>Room Booking</h2>

    <?php if ($message) echo "<div class='error'>$message</div>"; ?>

    <form method="POST" class="booking-form">

        <h3>Guest Details</h3>

        <div class="form-grid">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone" required>
            <input type="number" name="age" placeholder="Age" required>
            <input type="text" name="address" placeholder="Address" required>
        </div>

        <h3>Booking Details</h3>

        <div class="form-grid">
            <select name="room_id" required>
                <option value="">Select Room</option>
                <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
                    <option value="<?= $r['id'] ?>">
                        Room <?= $r['room_number'] ?> - <?= $r['room_type'] ?> - ₹<?= $r['price'] ?>/night
                    </option>
                <?php } ?>
            </select>

            <input type="number" name="rooms_count" min="1" value="1" required>
            <input type="date" name="check_in" required>
            <input type="date" name="check_out" required>
        </div>

        <button type="submit" name="book">Confirm Booking</button>
    </form>

</div>

</body>
</html>
