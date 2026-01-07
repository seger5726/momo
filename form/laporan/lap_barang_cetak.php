<?php
include("../../koneksi.php");
require('fpdf/fpdf.php');
// Membuat objek PDF
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
// Header PDF
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Laporan Penjualan', 0, 1, 'C');
$pdf->Cell(0, 10, 'PT BUNGA SEGER', 0, 1, 'C');
// Isi PDF
// Isi PDF
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(346, 346, 346); 
$pdf->Cell(30, 10, 'id produk',1,0,'C',true);
$pdf->Cell(50, 10, 'nama produk',1,0,'C');
$pdf->Cell(30, 10, 'id suplier',1,0,'C');
$pdf->Cell(30, 10, 'stok',1,0,'C');
$pdf->Cell(30, 10, 'status',1,0,'C');
$pdf->Cell(30, 10, 'terjual',1,0,'C');
$pdf->Cell(30, 10, 'Harga',1,0,'C');
$pdf->Ln();
$query = mysqli_query($koneksi, "SELECT * FROM tbl_produk");
$pdf->SetFont('Arial','',12);
$fill = false;
$total_keseluruhan = 0;
while($row = mysqli_fetch_assoc($query)) {
    if ($fill) {
        $pdf->SetFillColor(230, 230, 230);  // abu muda
    } else {
        $pdf->SetFillColor(255, 255, 255);  // putih
    }
    $pdf->Cell(30,10,$row['id_produk'],1,0,'',true);
    $pdf->Cell(50,10,$row['nama_produk'],1,0,'',true);
    $pdf->Cell(30,10,$row['id_suplier'],1,0,'',true);
    $pdf->Cell(30,10,$row['stok'],1,0,'C',true);
    $pdf->Cell(30,10,$row['status'],1,0,'',true);
    $pdf->Cell(30,10,$row['terjual'],1,0,'',true);
    $pdf->Cell(30,10,number_format($row['harga']),1,0,'R',true);
    $pdf->Ln();
    
    $fill = !$fill;
}
$pdf->Ln(0);
$pdf->Output();
?>

