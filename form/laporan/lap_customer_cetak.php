<?php
include("../../koneksi.php");
require('fpdf/fpdf.php');

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

// ================= HEADER =================
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 8, 'LAPORAN DATA CUSTOMER', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 8, 'PT BUNGA SEGAR', 0, 1, 'C');
$pdf->Ln(5);

// ================= SET TABEL =================
// Lebar kolom (TOTAL = 170 mm)
$w = [
    30, // ID Customer
    60, // Nama Customer
    50, // Alamat
    30  // Telepon
];

// Posisi tabel ke tengah
$startX = (297 - array_sum($w)) / 2;
$pdf->SetX($startX);

// ================= HEADER TABEL =================
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(200, 200, 200);

$pdf->Cell($w[0], 10, 'ID Customer', 1, 0, 'C', true);
$pdf->Cell($w[1], 10, 'Nama Customer', 1, 0, 'C', true);
$pdf->Cell($w[2], 10, 'Alamat', 1, 0, 'C', true);
$pdf->Cell($w[3], 10, 'Telepon', 1, 1, 'C', true);

// ================= ISI TABEL =================
$pdf->SetFont('Arial', '', 11);
$fill = false;

$query = mysqli_query($koneksi, "SELECT * FROM tbl_customer");

while ($row = mysqli_fetch_assoc($query)) {
    $pdf->SetX($startX);
    $pdf->SetFillColor($fill ? 245 : 255);

    $pdf->Cell($w[0], 9, $row['id_customer'], 1, 0, 'C', true);
    $pdf->Cell($w[1], 9, $row['nama_customer'], 1, 0, 'L', true);
    $pdf->Cell($w[2], 9, $row['alamat'], 1, 0, 'L', true);
    $pdf->Cell($w[3], 9, $row['no_hp'], 1, 1, 'C', true);

    $fill = !$fill;
}

$pdf->Output();
?>
