<?php
session_start();
include("../includes/db_connect.php");

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ---------- CANCEL BOOKING VIA AJAX ---------- */
if (isset($_GET['ajax_cancel_id'])) {
    $cancel_id = intval($_GET['ajax_cancel_id']);

    // Get booking details
    $get = mysqli_query($conn, "
        SELECT email, rooms, total_amount 
        FROM bookings 
        WHERE id='$cancel_id' 
        AND user_id='$user_id' 
        AND status='Booked'
    ");

    if (mysqli_num_rows($get) == 1) {
        $row = mysqli_fetch_assoc($get);
        $email  = $row['email'];
        $rooms  = $row['rooms'];
        $amount = $row['total_amount'];

        // Update booking status
        mysqli_query($conn, "
            UPDATE bookings 
            SET status='Cancelled' 
            WHERE id='$cancel_id'
        ");

        // Make rooms available again
        $room_list = explode(',', $rooms);
        foreach ($room_list as $room_no) {
            $room_no = trim($room_no);
            mysqli_query($conn, "
                UPDATE rooms 
                SET available_rooms = LEAST(available_rooms + 1, total_rooms) 
                WHERE room_number='$room_no'
            ");
        }

        // Send email notification to customer
        $subject = "Booking Cancelled";
        $message = "
Dear Customer,

Your hotel booking has been CANCELLED successfully.

Rooms: $rooms
Amount: ₹$amount

If this was a mistake, please contact support.

Regards,
Hotel Management
";
        $headers = "From: Hotel Booking <hotel@example.com>";
        @mail($email, $subject, $message, $headers);

        echo "success"; // AJAX response
    }
    exit();
}

/* ---------- FETCH BOOKINGS ---------- */
$result = mysqli_query($conn, "
    SELECT * FROM bookings 
    WHERE user_id='$user_id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>
<style>
body { background:#0f172a; font-family:Segoe UI, sans-serif; color:#fff; }
.page { width:850px; margin:40px auto; }
table { width:100%; border-collapse:collapse; }
th,td { padding:12px; text-align:center; }
th { background:#1e293b; }
tr { border-bottom:1px solid #334155; }
.status-booked { color:#22c55e; font-weight:600; }
.status-cancelled { color:#ef4444; font-weight:600; }
.cancel-btn { background:#ef4444; color:#fff; padding:6px 14px; border-radius:6px; text-decoration:none; cursor:pointer; }
.cancel-btn:hover { background:#dc2626; }
.back { display:inline-block; margin-top:20px; color:#93c5fd; text-decoration:none; }
</style>

<script>
function cancelBooking(id) {
    if(confirm("Are you sure you want to cancel this booking?")) {
        const xhr = new XMLHttpRequest();
        xhr.open("GET", "my_bookings.php?ajax_cancel_id=" + id, true);
        xhr.onload = function() {
            if(xhr.responseText.trim() === "success") {
                const row = document.getElementById("booking-" + id);
                row.querySelector(".status").innerText = "Cancelled";
                row.querySelector(".status").className = "status status-cancelled";
                row.querySelector(".action").innerHTML = "—";
            } else {
                alert("Failed to cancel booking. Please try again.");
            }
        };
        xhr.send();
    }
}
</script>
</head>
<body>

<div class="page">
<h2>📖 My Bookings</h2>

<?php if(mysqli_num_rows($result) == 0){ ?>
    <p style="text-align:center;">No bookings found.</p>
<?php } else { ?>
<table>
<tr>
    <th>ID</th>
    <th>Rooms</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr id="booking-<?= $row['id'] ?>">
    <td>#<?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['rooms']) ?></td>
    <td>₹<?= $row['total_amount'] ?></td>
    <td class="status <?= $row['status']=='Booked'?'status-booked':'status-cancelled' ?>">
        <?= $row['status'] ?>
    </td>
    <td class="action">
        <?php if($row['status']=='Booked'){ ?>
            <a class="cancel-btn" href="javascript:void(0)" onclick="cancelBooking(<?= $row['id'] ?>)">Cancel</a>
        <?php } else { echo '—'; } ?>
    </td>
</tr>
<?php } ?>
</table>
<?php } ?>

<a href="../dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>

</body>
</html>