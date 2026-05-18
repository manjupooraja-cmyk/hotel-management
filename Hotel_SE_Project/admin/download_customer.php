<?php
session_start();
include("../includes/db_connect.php");
require('fpdf/fpdf.php');

/* SECURITY */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    exit("Unauthorized Access");
}

/* CHECK USER ID */
if (!isset($_GET['user_id']) || empty($_GET['user_id'])) {
    exit("User ID Missing");
}

$user_id = (int) $_GET['user_id'];

/* GET CUSTOMER NAME */
$user_query = mysqli_query($conn, "SELECT username FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$username = $user_data['username'] ?? 'Customer';

/* CREATE PDF */
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

/* TITLE */
$pdf->Cell(0,10,'Customer Booking Report',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Customer Name: '.$username,0,1);
$pdf->Cell(0,10,'Generated On: '.date("d-m-Y"),0,1);
$pdf->Ln(8);

/* TABLE HEADER */
$pdf->SetFont('Arial','B',12);
$pdf->Cell(30,10,'Booking ID',1);
$pdf->Cell(40,10,'Amount',1);
$pdf->Cell(40,10,'Status',1);
$pdf->Cell(50,10,'Date',1);
$pdf->Ln();

/* TABLE DATA */
$pdf->SetFont('Arial','',11);

$total = 0;

$query = mysqli_query($conn,"
    SELECT id, total_amount, status, created_at
    FROM bookings
    WHERE user_id='$user_id'
");

while($row = mysqli_fetch_assoc($query)){

    $pdf->Cell(30,10,$row['id'],1);
    $pdf->Cell(40,10,'Rs '.$row['total_amount'],1);
    $pdf->Cell(40,10,$row['status'],1);
    $pdf->Cell(50,10,date("d-m-Y", strtotime($row['created_at'])),1);
    $pdf->Ln();

    if($row['status'] == 'Booked'){
        $total += $row['total_amount'];
    }
}

/* TOTAL */
$pdf->Ln(8);
$pdf->SetFont('Arial','B',13);
$pdf->Cell(0,10,'Total Booked Amount: Rs '.$total,0,1);

/* DOWNLOAD */
$pdf->Output('D','Customer_'.$username.'_Report.pdf');
exit();
?>