<?php
session_start();
include("../includes/db_connect.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

/* Summary Data */
$total_staff = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM staff"))['total'];
$total_rooms = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM rooms"))['total'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM bookings"))['total'];

$revenue = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT IFNULL(SUM(total_amount),0) as total 
    FROM bookings WHERE status='Booked'
"))['total'];

/* Customers List */
$customers = mysqli_query($conn,"
    SELECT users.id, users.username, COUNT(bookings.id) as total_bookings
    FROM users
    LEFT JOIN bookings ON users.id = bookings.user_id
    WHERE users.role='customer'
    GROUP BY users.id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Reports</title>
<style>
body{background:#0f172a;color:#fff;font-family:Segoe UI;padding:20px;}
.card{background:#1e293b;padding:20px;margin-bottom:20px;border-radius:10px;}
button{padding:6px 12px;border:none;border-radius:6px;background:#3b82f6;color:#fff;cursor:pointer;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:10px;border-bottom:1px solid #334155;text-align:center;}
th{background:#1e293b;}
.back{margin-top:20px;display:block;color:#93c5fd;}
</style>
</head>
<body>

<h2>📊 View Reports</h2>

<!-- Staff -->
<div class="card">
<h3>Staff Report</h3>
<p>Total Staff: <?= $total_staff ?></p>
<a href="download_staff_csv.php">
<button>Download Staff PDF</button>
</a>
</div>

<!-- Rooms -->
<div class="card">
<h3>Rooms Report</h3>
<p>Total Rooms: <?= $total_rooms ?></p>
<a href="download_rooms_csv.php?type=rooms">
<button>Download Rooms PDF</button>
</a>
</div>

<!-- Revenue -->
<div class="card">
<h3>Total Revenue</h3>
<p>Total Revenue: ₹ <?= $revenue ?></p>
<a href="download_revenue_pdf.php">
<button>Download Revenue PDF</button>
</a>
</div>

<!-- Customer Booking Reports -->
<div class="card">
<h3>Customer Booking Reports</h3>

<table>
<tr>
<th>Customer Name</th>
<th>Total Bookings</th>
<th>Download</th>
</tr>

<?php while($c=mysqli_fetch_assoc($customers)){ ?>
<tr>
<td><?= $c['username'] ?></td>
<td><?= $c['total_bookings'] ?></td>
<td>
<a href="download_customer.php?user_id=<?= $c['id'] ?>">
<button>Download PDF</button>
</a>
</td>
</tr>
<?php } ?>

</table>

</div>

<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>