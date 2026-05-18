<?php
session_start();
include("../includes/db_connect.php");

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ---------- FETCH USERNAME ---------- */
$userRes = mysqli_query($conn, "SELECT username FROM users WHERE id='$user_id'");
$userRow = mysqli_fetch_assoc($userRes);
$username = $userRow['username'] ?? 'Customer';

$success_msg = "";

/* ---------- HANDLE FEEDBACK ---------- */
if (isset($_POST['submit'])) {

    $rating  = (int)$_POST['rating'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    /* SAVE FEEDBACK */
    mysqli_query($conn, "
        INSERT INTO feedback (user_id, message, rating, created_at)
        VALUES ('$user_id', '$message', '$rating', NOW())
    ");

    /* SEND MAIL TO ADMIN */
    $admin_email = "maneesha.k2005@gmail.com";   // ✅ CHANGE ONLY THIS IF NEEDED
    $subject = "New Customer Feedback";

    $mail_body = "
Customer Username: $username
Rating: $rating / 5

Message:
$message
";

    $headers = "From: Hotel System <no-reply@hotel.com>";
    @mail($admin_email, $subject, $mail_body, $headers);

    $success_msg = "Thank you for your feedback!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#0f172a;
    font-family:Segoe UI, sans-serif;
}

.feedback-box{
    width:420px;
    background:#020617;
    padding:25px;
    border-radius:16px;
    color:#fff;
    box-shadow:0 0 30px rgba(0,0,0,.4);
}

.feedback-box h2{
    text-align:center;
    margin-bottom:15px;
}

label{
    display:block;
    margin-top:12px;
    font-size:14px;
}

select, textarea{
    width:100%;
    padding:10px;
    margin-top:6px;
    border-radius:8px;
    border:none;
    background:#1e293b;
    color:#fff;
}

textarea{
    resize:none;
}

button{
    width:100%;
    padding:12px;
    margin-top:16px;
    border:none;
    border-radius:10px;
    background:#3b82f6;
    color:#fff;
    font-size:15px;
    cursor:pointer;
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

.back{
    display:block;
    text-align:center;
    margin-top:12px;
    color:#93c5fd;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="feedback-box">

    <h2>Feedback Form :)</h2>

    <?php if ($success_msg) { ?>
        <div class="success-box">
            <?= $success_msg ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Rating</label>
        <select name="rating" required>
            <option value="">Select</option>
            <option value="1">⭐</option>
            <option value="2">⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
        </select>

        <label>Message</label>
        <textarea name="message" rows="4" required></textarea>

        <button type="submit" name="submit">Submit Feedback</button>
    </form>

    <a class="back" href="../dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>