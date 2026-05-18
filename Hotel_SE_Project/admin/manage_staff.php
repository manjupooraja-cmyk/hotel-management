<?php
session_start();
include("../includes/db_connect.php");

/* SECURITY */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$msg = "";
$error = "";

/* ---------- ADD STAFF ---------- */
if (isset($_POST['add_staff'])) {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $phone  = trim($_POST['phone']);
    $role   = $_POST['role'];
    $salary = $_POST['salary'];

    if ($name && $email && $role) {

        $check = mysqli_query($conn,"SELECT id FROM staff WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            $error = "Email already exists!";
        } else {

            mysqli_query($conn,"
                INSERT INTO staff (name,email,phone,role,salary,status)
                VALUES ('$name','$email','$phone','$role','$salary','Active')
            ");

            $msg = "Staff added successfully!";
        }
    }
}

/* ---------- DELETE STAFF ---------- */
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    mysqli_query($conn,"DELETE FROM staff WHERE id='$id'");
    $msg = "Staff deleted successfully!";
}

/* ---------- FETCH STAFF ---------- */
$result = mysqli_query($conn,"SELECT * FROM staff ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Staff</title>
<style>
body{
    background:#0f172a;
    color:#fff;
    font-family:Segoe UI,sans-serif;
    padding:20px;
}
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
}
.back{
    display:block;
    margin-top:20px;
    text-align:center;
    color:#93c5fd;
}
</style>
</head>

<body>

<h2>👨‍💼 Manage Staff</h2>

<?php if($msg){ ?><div class="success"><?= $msg ?></div><?php } ?>
<?php if($error){ ?><div class="error"><?= $error ?></div><?php } ?>

<!-- ADD STAFF FORM -->
<form method="POST" style="margin-bottom:20px;">
    <input type="text" name="name" placeholder="Staff Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone">
    
    <select name="role" required>
        <option value="">Select Role</option>
        <option>Receptionist</option>
        <option>Manager</option>
        <option>Cleaner</option>
        <option>Security</option>
    </select>

    <input type="number" name="salary" placeholder="Salary">
    <button name="add_staff">Add Staff</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Role</th>
    <th>Salary</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['role'] ?></td>
<td><?= $row['salary'] ?></td>
<td><?= $row['status'] ?></td>
<td>
<a class="delete" 
   href="?delete=<?= $row['id'] ?>" 
   onclick="return confirm('Delete this staff?')">
Delete</a>
</td>
</tr>
<?php } ?>
</table>

<a class="back" href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>