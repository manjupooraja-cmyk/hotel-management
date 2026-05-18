<?php
include("../includes/db_connect.php");

$booking_id = $_GET['booking_id'];

$booking = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM bookings WHERE id='$booking_id'
"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="page-container">
    <h2>Payment</h2>

    <p><b>Room No:</b> <?php echo $booking['room_number']; ?></p>
    <p><b>Total Amount:</b> ₹<?php echo $booking['total_price']; ?></p>

    <form method="post" action="payment_success.php">
        <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
        <button type="submit">Pay Now</button>
    </form>
</div>

</body>
</html>
