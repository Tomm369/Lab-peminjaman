<?php
// ======================= Koneksi Database ======================= //
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// ======================= Ambil Filter dari URL ======================= //
$format   = $_GET['format']   ?? 'pdf';
$start    = $_GET['start']    ?? null;
$end      = $_GET['end']      ?? null;
$kategori = $_GET['kategori'] ?? null;
$site     = $_GET['site']     ?? null; // Filter site

// ======================= Query Dasar ======================= //
$query = "SELECT * FROM tb_aset WHERE 1=1";

// Filter tanggal
if ($start && $end) {
    $start = $conn->real_escape_string($start);
    $end   = $conn->real_escape_string($end);
    $query .= " AND kalibrasi_current BETWEEN '$start' AND '$end'";
}

// Filter kategori
if ($kategori) {
    $kategori = $conn->real_escape_string($kategori);
    $query .= " AND kategori_aset = '$kategori'";
}

// Filter site
if ($site) {
    $site = $conn->real_escape_string($site);
    $query .= " AND site = '$site'";
}

$result = mysqli_query($conn, $query);

// ======================= Ambil Data ======================= //
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Hitung status kalibrasi
    $today = date("Y-m-d");
    if (!empty($row['kalibrasi_next'])) {
        $row['status_kalibrasi'] = ($row['kalibrasi_next'] < $today) 
            ? "Kadaluarsa" 
            : "Sudah Dikalibrasi";
    } else {
        $row['status_kalibrasi'] = "Tidak Ada Data";
    }

    // Status barang default "Tersedia" jika kosong
    $row['status_barang'] = $row['status_barang'] ?? "Tersedia";

    $data[] = $row;
}

if (empty($data)) {
    die("Tidak ada data sesuai filter.");
}

// ======================= EXPORT PDF ======================= //
require('../../config/fpdf/fpdf.php');

// Extend FPDF untuk header & footer
class PDF extends FPDF {
    function Header() {
        $pageWidth = $this->GetPageWidth();
        $logoWidth = 30; 
        $yPos = 8;

        // Logo kiri (PLN)
        $this->Image('../../Logo_PLN2.png', 20, $yPos, $logoWidth);

        // Logo tengah (Asiaap)
        $this->Image('../../images/Logo_ASIAAP.png', ($pageWidth - $logoWidth) / 2, $yPos, $logoWidth);

        // Logo kanan (Danantara)
        $this->Image('../../images/Logo_Danantara.png', $pageWidth - 40, $yPos, $logoWidth);

        // Geser posisi Y ke bawah logo
        $this->SetY(35);

        // Garis atas
        $this->Line(10, 35, $pageWidth - 10, 35);

        // Nama instansi
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 8, 'PT PLN (Persero)', 0, 1, 'C');
        $this->SetFont('Arial', '', 11);
        $this->Cell(0, 6, 'Unit Pelaksana Pendidikan dan Pelatihan Bogor', 0, 1, 'C');

        // Garis bawah
        $this->Line(10, 52, $pageWidth - 10, 52);

        $this->Ln(10);
    }

    function Footer() {
        // Posisi 1,5 cm dari bawah
        $this->SetY(-15);
        $this->SetFont('Arial','',8);

        // Tanggal cetak kiri
        $this->Cell(0, 10, 'Dicetak pada tanggal: ' . date('d/m/Y'), 0, 0, 'L');

        // Nomor halaman kanan
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . ' / {nb}', 0, 0, 'R');
    }
}

// ======================= Buat PDF ======================= //
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AliasNbPages(); 
$pdf->AddPage();

// Judul laporan
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Laporan Data Aset - Alat Ukur', 0, 1, 'C');
$pdf->Ln(3);

// Header tabel
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetFillColor(199, 199, 199); // #c7c7c7
$pdf->Cell(8, 7, 'No', 1, 0, 'C', true);
$pdf->Cell(30, 7, 'Nama Barang', 1, 0, 'C', true);
$pdf->Cell(20, 7, 'Merk', 1, 0, 'C', true);
$pdf->Cell(22, 7, 'Tipe Model', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Serial No', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Site', 1, 0, 'C', true);
$pdf->Cell(12, 7, 'Jml', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Kategori', 1, 0, 'C', true);
$pdf->Cell(30, 7, 'Kalibrasi Terakhir', 1, 0, 'C', true);
$pdf->Cell(32, 7, 'Kalibrasi Berikutnya', 1, 0, 'C', true);
$pdf->Cell(28, 7, 'Status Kalibrasi', 1, 0, 'C', true);
$pdf->Cell(20, 7, 'Status Barang', 1, 1, 'C', true);

// Isi tabel
$pdf->SetFont('Arial', '', 8);
foreach ($data as $i => $d) {
    $rowNum = $i + 1;

    // Tentukan warna baris berdasarkan nomor (No)
    if ($rowNum % 2 == 0) {
        $pdf->SetFillColor(229, 229, 229); // genap -> #e5e5e5
    } else {
        $pdf->SetFillColor(255, 255, 255); // ganjil -> putih
    }

    // Cetak baris dengan fill
    $pdf->Cell(8, 6, $rowNum, 1, 0, 'C', true);
    $pdf->Cell(30, 6, $d['nama_barang'], 1, 0, 'L', true);
    $pdf->Cell(20, 6, $d['merk'], 1, 0, 'L', true);
    $pdf->Cell(22, 6, $d['tipe_model'], 1, 0, 'L', true);
    $pdf->Cell(25, 6, $d['serial_nomor'], 1, 0, 'L', true);
    $pdf->Cell(25, 6, $d['site'], 1, 0, 'L', true);
    $pdf->Cell(12, 6, $d['jumlah_aset'], 1, 0, 'C', true);
    $pdf->Cell(25, 6, $d['kategori_aset'], 1, 0, 'L', true);
    $pdf->Cell(30, 6, $d['kalibrasi_current'], 1, 0, 'C', true);
    $pdf->Cell(32, 6, $d['kalibrasi_next'], 1, 0, 'C', true);
    $pdf->Cell(28, 6, $d['status_kalibrasi'], 1, 0, 'C', true);
    $pdf->Cell(20, 6, $d['status_barang'], 1, 1, 'C', true);
}


$pdf->Output();
?>
