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
$pdf->Cell(0,10,'Staff Report',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Generated On: '.date("d-m-Y"),0,1,'R');
$pdf->Ln(8);

/* TABLE HEADER */
$pdf->SetFont('Arial','B',12);
$pdf->Cell(15,10,'ID',1);
$pdf->Cell(35,10,'Name',1);
$pdf->Cell(40,10,'Email',1);
$pdf->Cell(30,10,'Phone',1);
$pdf->Cell(30,10,'Role',1);
$pdf->Cell(30,10,'Salary',1);
$pdf->Ln();

/* TABLE DATA */
$pdf->SetFont('Arial','',10);

$query = mysqli_query($conn,"SELECT id, name, email, phone, role, salary FROM staff");

while($row = mysqli_fetch_assoc($query)){

    $pdf->Cell(15,10,$row['id'],1);
    $pdf->Cell(35,10,$row['name'],1);
    $pdf->Cell(40,10,$row['email'],1);
    $pdf->Cell(30,10,$row['phone'],1);
    $pdf->Cell(30,10,$row['role'],1);
    $pdf->Cell(30,10,'Rs '.$row['salary'],1);
    $pdf->Ln();
}

/* DOWNLOAD */
$pdf->Output('D','Staff_Report.pdf');
exit();
?>