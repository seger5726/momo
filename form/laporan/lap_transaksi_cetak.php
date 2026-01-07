<?php
include("../../koneksi.php");
require('fpdf/fpdf.php');
// Membuat objek PDF
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->SetMargins(8,10,8);
$pdf->AddPage();
// Header PDF
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, 'Laporan Penjualan', 0, 1, 'C');
$pdf->Cell(0, 8, 'PT BUNGA SEGER', 0, 1, 'C');
// Isi PDF
// Isi PDF
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(230, 230, 230); 
$pdf->Cell(24, 8, 'Tanggal',1,0,'C');
$pdf->Cell(26, 8, 'id Customer',1,0,'C',true);
$pdf->Cell(42, 8, 'Nama Customer',1,0,'C');
$pdf->Cell(48, 8, 'Alamat',1,0,'C');
$pdf->Cell(22, 8, 'id produk',1,0,'C',true);
$pdf->Cell(42, 8, 'Nama produk',1,0,'C');
$pdf->Cell(14, 8, 'Jumlah',1,0,'C');
$pdf->Cell(22, 8, 'Harga',1,0,'C');
$pdf->Cell(22, 8, 'Total Harga',1,0,'C');
$pdf->Ln();
$query = mysqli_query($koneksi, " SELECT 
    t.tanggal,
    t.id_customer,
    c.nama_customer,
    c.alamat,
    t.id_produk,
    p.nama_produk,
    p.harga,
    t.jumlah
  FROM tbl_transaksi t
  JOIN tbl_customer c ON t.id_customer = c.id_customer
  JOIN tbl_produk p ON t.id_produk = p.id_produk
  WHERE t.tanggal BETWEEN '$_POST[txtTgl_awal]' AND '$_POST[txtTgl_akhir]'
");

$fill = false;
$total_keseluruhan = 0;
while($row = mysqli_fetch_assoc($query)) {
    if ($fill) {
        $pdf->SetFillColor(230, 230, 230);  // abu muda
    } else {
        $pdf->SetFillColor(255, 255, 255);  // putih
    }
    $total = $row['jumlah'] * $row['harga'];
    $pdf->Cell(24,8,$row['tanggal'],1,0,'',true);
    $pdf->Cell(26,8,$row['id_customer'],1,0,'',true);
    $pdf->Cell(42,8,$row['nama_customer'],1,0,'',true);
    $pdf->Cell(48,8,$row['alamat'],1,0,'',true);
    $pdf->Cell(22,8,$row['id_produk'],1,0,'',true);
    $pdf->Cell(42,8,$row['nama_produk'],1,0,'',true);
    $pdf->Cell(14,8,$row['jumlah'],1,0,'C',true);
    $pdf->Cell(22,8,number_format($row['harga']),1,0,'R',true);
    $pdf->Cell(22,8,number_format($total),1,0,'R',true);
    $pdf->Ln();
    $total_keseluruhan += $total;
    $fill = !$fill;
}
$pdf->Ln(0);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(240, 8, 'TOTAL HARGA KESELURUHAN', 1, 0, 'R');
$pdf->Cell(22, 8, number_format($total_keseluruhan), 1, 1, 'R');
$pdf->Output();
?>