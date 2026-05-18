<?php
session_start();
include("../includes/db_connect.php");

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../login.php");
    exit();
}

$success_msg = "";

/* ---------- HANDLE CHECK-OUT ---------- */
if (isset($_GET['checkout_id'])) {
    $checkout_id = (int)$_GET['checkout_id'];

    // Update status to 'Checked-Out' and save checkout date
    $query = mysqli_query($conn, "
        UPDATE checkin_customers 
        SET status='Checked-Out',
            checkout_date=CURDATE()
        WHERE id='$checkout_id'
    ");

    if ($query) {
        $success_msg = "Customer has been checked out successfully!";
    } else {
        $success_msg = "Error: " . mysqli_error($conn);
    }
}

/* ---------- FETCH ALL CURRENT CHECK-INS ---------- */
$result = mysqli_query($conn, "
    SELECT * FROM checkin_customers 
    ORDER BY checkin_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Check-Out</title>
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
        .btn-checkout{
            padding:6px 12px;
            background:#ef4444;
            color:#fff;
            border:none;
            border-radius:6px;
            cursor:pointer;
            text-decoration:none;
        }
        .success-box{
            background:#16a34a;
            color:#fff;
            padding:10px;
            border-radius:8px;
            text-align:center;
            margin-bottom:12px;
            font-size:14px;
        }
        a.back{
            display:block;
            text-align:center;
            margin-top:20px;
            color:#3b82f6;
            text-decoration:none;
        }
        .status-checkedin{ color: #22c55e; font-weight:600; }
        .status-checkedout{ color: #ef4444; font-weight:600; }
    </style>
    <script>
        function confirmCheckout(id){
            if(confirm("Are you sure you want to check-out this customer?")){
                window.location.href = "?checkout_id=" + id;
            }
        }
    </script>
</head>
<body>

<h2>🧾 Customer Check-Out</h2>

<?php if(isset($success_msg)){ ?>
    <div class="success-box"><?= $success_msg ?></div>
<?php } ?>

<table>
    <tr>
        <th>ID</th>
        <th>Customer Name</th>
        <th>Phone</th>
        <th>Room</th>
        <th>Check-In Date</th>
        <th>Check-Out Date</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['room_no']) ?></td>
            <td><?= htmlspecialchars($row['checkin_date']) ?></td>
            <td><?= $row['checkout_date'] ? htmlspecialchars($row['checkout_date']) : "-" ?></td>
            <td class="<?= $row['status']=='Checked-In' ? 'status-checkedin' : 'status-checkedout' ?>">
                <?= $row['status'] ?>
            </td>
            <td>
                <?php if($row['status']=='Checked-In'){ ?>
                    <button class="btn-checkout" onclick="confirmCheckout(<?= $row['id'] ?>)">Check-Out</button>
                <?php } else { echo "-"; } ?>
            </td>
        </tr>
    <?php } ?>
</table>

<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>