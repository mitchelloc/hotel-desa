<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    // Jika bukan admin, jangan lakukan apa-apa
    die("Akses ditolak. Anda harus login sebagai admin.");
}

require_once '../assets/vendor/fpdf/fpdf.php';

$sql = "SELECT * FROM v_detail_reservasi ORDER BY tgl_reservasi DESC";
$result_laporan = $conn->query($sql);

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);
// Cell(lebar, tinggi, 'teks', border, baris_baru, 'rata_tengah')
$pdf->Cell(277, 10, 'LAPORAN REKAPITULASI RESERVASI HOTEL', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(277, 7, 'Dicetak pada: ' . date('d F Y, H:i:s'), 0, 1, 'C');
$pdf->Ln(10); // Kasih jarak (Line break)

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230); // Warna abu-abu untuk header
$pdf->Cell(35, 10, 'Tgl Pesan', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Nama Tamu', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Tipe Kamar', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'No. Kamar', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Check-in', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Check-out', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Total (Rp)', 1, 0, 'C', true);
$pdf->Cell(32, 10, 'Status', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'ID Pesan', 1, 1, 'C', true); // '1' di akhir -> baris baru

$pdf->SetFont('Arial', '', 9);
if ($result_laporan && $result_laporan->num_rows > 0) {
    while ($row = $result_laporan->fetch_assoc()) {
        $pdf->Cell(35, 8, date('d M Y, H:i', strtotime($row['tgl_reservasi'])), 1, 0, 'L');
        $pdf->Cell(40, 8, htmlspecialchars($row['nama_tamu']), 1, 0, 'L');
        $pdf->Cell(40, 8, htmlspecialchars($row['nama_tipe']), 1, 0, 'L');
        $pdf->Cell(20, 8, htmlspecialchars($row['nomor_kamar']), 1, 0, 'C');
        $pdf->Cell(30, 8, date('d M Y', strtotime($row['tgl_checkin'])), 1, 0, 'C');
        $pdf->Cell(30, 8, date('d M Y', strtotime($row['tgl_checkout'])), 1, 0, 'C');
        $pdf->Cell(30, 8, number_format($row['total_harga'], 0, ',', '.'), 1, 0, 'R'); // 'R' = Rata kanan
        $pdf->Cell(32, 8, ucfirst(htmlspecialchars($row['status_pembayaran'])), 1, 0, 'C');
        $pdf->Cell(20, 8, $row['reservasi_id'], 1, 1, 'C'); // '1' di akhir -> baris baru
    }
} else {
    $pdf->Cell(277, 10, 'Tidak ada data reservasi.', 1, 1, 'C');
}

$conn->close();
// 'D' = Force Download
// 'I' = Tampilkan di browser
$pdf->Output('I', 'laporan_reservasi_hotel.pdf');
exit;

?>