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
$pdf->Cell(0,10,'Rooms Report',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Generated On: '.date("d-m-Y"),0,1,'R');
$pdf->Ln(8);

/* TABLE HEADER */
$pdf->SetFont('Arial','B',12);
$pdf->Cell(30,10,'Room No',1);
$pdf->Cell(40,10,'Room Type',1);
$pdf->Cell(40,10,'Price',1);
$pdf->Cell(40,10,'Status',1);
$pdf->Ln();

/* TABLE DATA */
$pdf->SetFont('Arial','',11);

$query = mysqli_query($conn,"
    SELECT room_number, room_type, price, status
    FROM rooms
");

while($row = mysqli_fetch_assoc($query)){

    $pdf->Cell(30,10,$row['room_number'],1);
    $pdf->Cell(40,10,$row['room_type'],1);
    $pdf->Cell(40,10,'Rs '.$row['price'],1);
    $pdf->Cell(40,10,$row['status'],1);
    $pdf->Ln();
}

/* DOWNLOAD */
$pdf->Output('D','Rooms_Report.pdf');
exit();
?>