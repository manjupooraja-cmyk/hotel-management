<?php
session_start();
include("../includes/db_connect.php");

/* ADMIN SECURITY */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

/* FILTER */
$filter = $_GET['filter'] ?? '';
$condition = "";

if ($filter == "positive") {
    $condition = "WHERE rating >= 4";
} 
elseif ($filter == "neutral") {
    $condition = "WHERE rating = 3";
} 
elseif ($filter == "negative") {
    $condition = "WHERE rating <= 2";
}

/* FETCH FEEDBACK */
$query = "SELECT rating, message, created_at FROM feedback $condition ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Feedback</title>
<style>
body{
    background:#0f172a;
    color:white;
    font-family:Segoe UI;
    padding:20px;
}

h2{
    margin-bottom:15px;
}

.filter-btn{
    padding:6px 12px;
    margin-right:10px;
    background:#3b82f6;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.filter-btn:hover{
    background:#2563eb;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th, td{
    padding:10px;
    border-bottom:1px solid #334155;
    text-align:center;
}

th{
    background:#1e293b;
}

.message{
    max-width:400px;
    word-wrap:break-word;
}
</style>
</head>

<body>

<h2>Customer Feedback</h2>

<!-- FILTER BUTTONS -->
<div>
    <a class="filter-btn" href="view_feedback.php">All</a>
    <a class="filter-btn" href="view_feedback.php?filter=positive">Positive</a>
    <a class="filter-btn" href="view_feedback.php?filter=neutral">Neutral</a>
    <a class="filter-btn" href="view_feedback.php?filter=negative">Negative</a>
</div>

<table>
<tr>
    <th>Rating</th>
    <th>Message</th>
    <th>Date</th>
</tr>

<?php if(mysqli_num_rows($result) > 0){ ?>
    <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= str_repeat("⭐", $row['rating']) ?></td>
            <td class="message"><?= htmlspecialchars($row['message']) ?></td>
            <td><?= date("d-m-Y", strtotime($row['created_at'])) ?></td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="3">No feedback found.</td>
    </tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php" style="color:#93c5fd;">⬅ Back</a>

</body>
</html>