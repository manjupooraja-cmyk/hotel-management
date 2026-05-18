<?php
session_start();
include("../includes/db_connect.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_SESSION['guest'])) {
    header("Location: guest_details.php");
    exit();
}

// Fetch all rooms
$rooms_res = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_type, room_number ASC");
$rooms_by_type = [];
while ($row = mysqli_fetch_assoc($rooms_res)) {
    $rooms_by_type[$row['room_type']][] = $row; // group by room type dynamically
}

// Fetch booked rooms
$booked_res = mysqli_query($conn, "SELECT rooms FROM bookings WHERE status='Booked'");
$booked_rooms = [];
while ($b = mysqli_fetch_assoc($booked_res)) {
    $booked_rooms = array_merge($booked_rooms, array_map('trim', explode(',', $b['rooms'])));
}
$booked_rooms = array_unique($booked_rooms);
?>

<!DOCTYPE html>
<html>
<head>
<title>Select Rooms</title>
<style>
body{
    background:#0f172a;
    color:#fff;
    font-family:Segoe UI, sans-serif;
}
.page{
    width:850px;
    margin:40px auto;
    background:#020617;
    padding:25px;
    border-radius:18px;
}
h2{text-align:center;margin-bottom:12px;}
.grid{
    display:grid;
    grid-template-columns: repeat(<?= count($rooms_by_type) ?>, 1fr);
    gap:12px;
    margin-top:12px;
}
.column{
    display:flex;
    flex-direction:column;
    gap:12px;
}
.column h3{
    text-align:center;
    margin-bottom:6px;
    font-weight:600;
    text-transform:capitalize;
}
.room{
    padding:14px 0;
    text-align:center;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
    transition:.2s;
}
.room.available{ background:#334155; }
.room.booked{ background:#ef4444; cursor:not-allowed; color:#fff; }
.room.selected{ background:#22c55e; color:#000; }
.summary{ margin-top:16px; font-size:15px; }
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#3b82f6;
    color:#fff;
    font-size:15px;
    margin-top:14px;
    cursor:pointer;
}
a{ display:block; text-align:center; margin-top:10px; color:#93c5fd; text-decoration:none; }
</style>
</head>
<body>
<div class="page">
<h2>Select Your Rooms</h2>

<form method="POST" action="save_booking_session.php">
<div class="grid">
<?php foreach($rooms_by_type as $type => $rooms): ?>
    <div class="column">
        <h3><?= htmlspecialchars($type) ?></h3>
        <?php foreach($rooms as $r): 
            $status = in_array($r['room_number'], $booked_rooms) ? 'booked' : 'available';
        ?>
            <div class="room <?= $status ?>" data-room="<?= $r['room_number'] ?>" data-price="<?= $r['price'] ?>" <?= $status=='booked'?'title="Already booked"':'' ?>>
                <?= $r['room_number'] ?> <br> ₹<?= $r['price'] ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
</div>

<div class="summary">
Selected Rooms: <span id="rooms">None</span><br>
Total Amount: ₹<span id="amount">0</span>
</div>

<input type="hidden" name="rooms" id="rooms_input">
<input type="hidden" name="total" id="total_input">

<button type="submit">Confirm Booking</button>
</form>
<a href="guest_details.php">⬅ Back</a>
</div>

<script>
const roomEls = document.querySelectorAll('.room.available');
let selected = [];
let total = 0;

roomEls.forEach(r => {
    r.onclick = () => {
        const room = r.dataset.room;
        const price = parseInt(r.dataset.price);

        if (r.classList.contains('selected')) {
            r.classList.remove('selected');
            selected = selected.filter(x => x !== room);
            total -= price;
        } else {
            r.classList.add('selected');
            selected.push(room);
            total += price;
        }

        document.getElementById('rooms').textContent = selected.length ? selected.join(', ') : 'None';
        document.getElementById('amount').textContent = total;
        document.getElementById('rooms_input').value = selected.join(',');
        document.getElementById('total_input').value = total;
    };
});
</script>
</body>
</html>