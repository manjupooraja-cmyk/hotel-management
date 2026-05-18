<?php
session_start();
include("../includes/db_connect.php");
require('fpdf/fpdf.php');

/* SECURITY CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    exit("Unauthorized Access");
}

/* CREATE PDF */
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

/* TITLE */
$pdf->Cell(0,10,'Hotel Revenue Report',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Generated On: '.date("d-m-Y"),0,1,'R');
$pdf->Ln(8);

/* TABLE HEADER */
$pdf->SetFont('Arial','B',12);
$pdf->Cell(30,10,'Booking ID',1);
$pdf->Cell(40,10,'User ID',1);
$pdf->Cell(40,10,'Amount',1);
$pdf->Cell(50,10,'Date',1);
$pdf->Ln();

/* TABLE DATA */
$pdf->SetFont('Arial','',11);

$total_revenue = 0;

$query = mysqli_query($conn,"
    SELECT id, user_id, total_amount, created_at
    FROM bookings
    WHERE status='Booked'
");

while($row = mysqli_fetch_assoc($query)) {

    $pdf->Cell(30,10,$row['id'],1);
    $pdf->Cell(40,10,$row['user_id'],1);
    $pdf->Cell(40,10,'Rs '.$row['total_amount'],1);
    $pdf->Cell(50,10,date("d-m-Y", strtotime($row['created_at'])),1);
    $pdf->Ln();

    $total_revenue += $row['total_amount'];
}

/* TOTAL REVENUE */
$pdf->Ln(8);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Total Revenue: Rs '.$total_revenue,0,1);

/* DOWNLOAD FILE */
$pdf->Output('D','Revenue_Report.pdf');
exit();
?>