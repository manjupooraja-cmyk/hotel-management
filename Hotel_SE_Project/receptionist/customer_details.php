<?php
session_start();
include("../includes/db_connect.php");

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../login.php");
    exit();
}

$success_msg = "";

/* ---------- HANDLE UPDATE ---------- */
if (isset($_POST['update'])) {

    $id     = (int)$_POST['id'];
    $name   = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $phone  = mysqli_real_escape_string($conn, $_POST['phone']);
    $room   = mysqli_real_escape_string($conn, $_POST['room_no']);
    $date   = mysqli_real_escape_string($conn, $_POST['checkin_date']);

    mysqli_query($conn, "
        UPDATE checkin_customers
        SET customer_name='$name',
            phone='$phone',
            room_no='$room',
            checkin_date='$date'
        WHERE id='$id' AND status='Checked-In'
    ");

    if (mysqli_affected_rows($conn) > 0) {
        $success_msg = "Customer details updated successfully!";
    } else {
        $success_msg = "Cannot update a checked-out customer.";
    }
}

/* ---------- FETCH ALL CUSTOMERS ---------- */
$result = mysqli_query($conn, "
    SELECT * FROM checkin_customers 
    ORDER BY checkin_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Customers</title>

<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:#0f172a;
    color:#fff;
    padding:20px;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th, td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #334155;
}
th{
    background:#1e293b;
}
tr:hover{
    background:#334155;
}
input{
    width:90%;
    padding:6px;
    border-radius:6px;
    border:none;
    background:#1e293b;
    color:#fff;
}
input[disabled]{
    opacity:.5;
}
button{
    padding:6px 12px;
    background:#3b82f6;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button:disabled{
    background:#64748b;
    cursor:not-allowed;
}
.success-box{
    background:#16a34a;
    padding:10px;
    border-radius:8px;
    text-align:center;
    margin-bottom:12px;
}
.status-in{ color:#22c55e; font-weight:600; }
.status-out{ color:#ef4444; font-weight:600; }
a.back{
    display:block;
    text-align:center;
    margin-top:20px;
    color:#3b82f6;
    text-decoration:none;
}
</style>
</head>

<body>

<h2>📝 Manage Customer Details</h2>

<?php if($success_msg){ ?>
    <div class="success-box"><?= $success_msg ?></div>
<?php } ?>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Room</th>
    <th>Check-In</th>
    <th>Check-Out</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ 
    $disabled = ($row['status'] == 'Checked-Out') ? "disabled" : "";
?>
<tr>
<form method="POST">
    <td><?= $row['id'] ?>
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
    </td>

    <td><input type="text" name="customer_name" value="<?= htmlspecialchars($row['customer_name']) ?>" <?= $disabled ?>></td>
    <td><input type="text" name="phone" value="<?= htmlspecialchars($row['phone']) ?>" <?= $disabled ?>></td>
    <td><input type="text" name="room_no" value="<?= htmlspecialchars($row['room_no']) ?>" <?= $disabled ?>></td>
    <td><input type="date" name="checkin_date" value="<?= $row['checkin_date'] ?>" <?= $disabled ?>></td>

    <td><?= $row['checkout_date'] ?? '-' ?></td>

    <td class="<?= $row['status']=='Checked-In' ? 'status-in' : 'status-out' ?>">
        <?= $row['status'] ?>
    </td>

    <td>
        <button type="submit" name="update" <?= $disabled ?>>Update</button>
    </td>
</form>
</tr>
<?php } ?>

</table>

<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>