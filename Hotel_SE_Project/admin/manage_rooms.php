<?php
session_start();
include("../includes/db_connect.php");

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$msg = "";
$error = "";

/* ---------- ADD ROOM ---------- */
if (isset($_POST['add_room'])) {
    $room_number = trim($_POST['room_number']);
    $room_type   = $_POST['room_type'];
    $price       = (int)$_POST['price'];

    if ($room_number && $room_type && $price) {
        $check = mysqli_query($conn, "SELECT id FROM rooms WHERE room_number='$room_number'");
        if (mysqli_num_rows($check)) {
            $error = "Room number already exists!";
        } else {
            mysqli_query($conn, "
                INSERT INTO rooms (room_number, room_type, price, total_rooms, available_rooms)
                VALUES ('$room_number','$room_type','$price',1,1)
            ");
            $msg = "Room added successfully!";
        }
    }
}

/* ---------- UPDATE ROOM ---------- */
if (isset($_POST['update_room'])) {
    $id          = (int)$_POST['id'];
    $room_number = trim($_POST['room_number']);
    $room_type   = $_POST['room_type'];
    $price       = (int)$_POST['price'];

    $check = mysqli_query($conn, "SELECT id FROM rooms WHERE room_number='$room_number' AND id!='$id'");
    if (mysqli_num_rows($check)) {
        $error = "Room number already exists!";
    } else {
        mysqli_query($conn, "
            UPDATE rooms SET
                room_number='$room_number',
                room_type='$room_type',
                price='$price'
            WHERE id='$id'
        ");
        $msg = "Room updated successfully!";
    }
}

/* ---------- DELETE ROOM ---------- */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $check = mysqli_query($conn, "SELECT available_rooms,total_rooms FROM rooms WHERE id='$id'");
    $r = mysqli_fetch_assoc($check);

    if ($r['available_rooms'] < $r['total_rooms']) {
        $error = "Cannot delete a room with active bookings!";
    } else {
        mysqli_query($conn, "DELETE FROM rooms WHERE id='$id'");
        $msg = "Room deleted!";
    }
}

/* ---------- SEND NOTIFICATION TO ALL CUSTOMERS ---------- */
if (isset($_POST['send_notification'])) {

    $notification = trim($_POST['notification_message']);

    if ($notification != "") {

        $emails = mysqli_query($conn, "
            SELECT DISTINCT email 
            FROM bookings 
            WHERE email IS NOT NULL AND email != ''
        ");

        while ($row = mysqli_fetch_assoc($emails)) {

            $to = $row['email'];
            $subject = "Special Notification from Our Hotel";

            $message = "
Dear Customer,

$notification

Thank you for choosing our hotel.

Regards,
Hotel Management
            ";

            $headers = "From: hotel@example.com";

            @mail($to, $subject, $message, $headers);
        }

        $msg = "Notification sent to all registered customers!";
    }
}

/* ---------- FETCH ROOMS ---------- */
$result = mysqli_query($conn, "
    SELECT r.*, 
    CASE WHEN EXISTS (
        SELECT 1 FROM bookings b 
        WHERE FIND_IN_SET(r.room_number, b.rooms) 
        AND b.status='Booked'
    ) THEN 'Booked' ELSE 'Available' END AS status
    FROM rooms r
    ORDER BY FIELD(r.room_type,'Regular','Premium','Deluxe'), r.room_number
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Rooms</title>
<style>
body{
    background:#0f172a;
    color:#fff;
    font-family:Segoe UI,sans-serif;
    padding:20px;
}
h2{margin-bottom:20px;}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border-bottom:1px solid #334155;
    text-align:center;
}
th{background:#1e293b;}
input,select{
    padding:6px;
    border-radius:6px;
    border:none;
    background:#1e293b;
    color:#fff;
}
textarea{
    background:#1e293b;
    color:#fff;
    border:none;
    border-radius:8px;
}
button{
    padding:6px 12px;
    border:none;
    border-radius:6px;
    background:#3b82f6;
    color:#fff;
    cursor:pointer;
}
.success{
    background:#16a34a;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
}
.error{
    background:#dc2626;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
}
.delete{
    color:#ef4444;
    text-decoration:none;
    margin-left:6px;
}
.badge{
    padding:4px 10px;
    border-radius:12px;
    font-size:13px;
    font-weight:600;
}
.available{background:#16a34a;}
.booked{background:#ef4444;}
.back{
    display:block;
    margin-top:20px;
    text-align:center;
    color:#93c5fd;
}
form.inline{display:flex; gap:6px; align-items:center; justify-content:center;}
form.inline input, form.inline select{width:auto;}
</style>
</head>
<body>

<h2>🛏️ Manage Rooms</h2>

<?php if($msg){ ?><div class="success"><?= $msg ?></div><?php } ?>
<?php if($error){ ?><div class="error"><?= $error ?></div><?php } ?>

<!-- ADD ROOM -->
<form method="POST" style="margin-bottom:20px;" class="inline">
    <input type="text" name="room_number" placeholder="Room Number" required>
    <select name="room_type" required>
        <option value="">Select Type</option>
        <option>Regular</option>
        <option>Premium</option>
        <option>Deluxe</option>
    </select>
    <input type="number" name="price" placeholder="Price" required>
    <button name="add_room">Add Room</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Room No</th>
    <th>Type</th>
    <th>Price</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<form method="POST" class="inline">
<td><?= $row['id'] ?><input type="hidden" name="id" value="<?= $row['id'] ?>"></td>
<td><input name="room_number" value="<?= htmlspecialchars($row['room_number']) ?>" required></td>
<td>
<select name="room_type" required>
<option <?= $row['room_type']=='Regular'?'selected':'' ?>>Regular</option>
<option <?= $row['room_type']=='Premium'?'selected':'' ?>>Premium</option>
<option <?= $row['room_type']=='Deluxe'?'selected':'' ?>>Deluxe</option>
</select>
</td>
<td><input type="number" name="price" value="<?= $row['price'] ?>" required></td>
<td><span class="badge <?= $row['status']=='Available'?'available':'booked' ?>"><?= $row['status'] ?></span></td>
<td>
<button name="update_room" <?= $row['status']=='Booked'?'disabled':'' ?>>Update</button>
<?php if($row['status']=='Available'){ ?>
<a class="delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this room?')">Delete</a>
<?php } ?>
</td>
</form>
</tr>
<?php } ?>
</table>

<hr style="margin:40px 0;">

<h3>📢 Send Notification to All Customers</h3>

<form method="POST" style="margin-top:15px;">
    <textarea name="notification_message"
              placeholder="Enter your notification or offer message"
              required
              style="width:100%; height:100px; padding:10px;"></textarea>
    <br><br>
    <button type="submit" name="send_notification">
        Send Notification
    </button>
</form>

<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>