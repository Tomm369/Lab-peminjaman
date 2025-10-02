<?php
// Koneksi Database
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil filter
$start    = $_GET['start'] ?? null;
$end      = $_GET['end'] ?? null;
$id_start = $_GET['id_start'] ?? null;
$id_end   = $_GET['id_end'] ?? null;

$query = "DELETE FROM tb_aset WHERE 1=1";

// Filter tanggal
if ($start && $end) {
    $start = $conn->real_escape_string($start);
    $end   = $conn->real_escape_string($end);
    $query .= " AND kalibrasi_current BETWEEN '$start' AND '$end'";
}

// Filter ID
if ($id_start && $id_end) {
    $id_start = (int)$id_start;
    $id_end   = (int)$id_end;
    $query .= " AND id_aset BETWEEN $id_start AND $id_end";
}

if (mysqli_query($conn, $query)) {
    // ================== RAPATKAN ID ==================
    $conn->query("SET @num := 0");
    $conn->query("UPDATE tb_aset SET id_aset = (@num := @num + 1) ORDER BY id_aset");
    $conn->query("ALTER TABLE tb_aset AUTO_INCREMENT = 1");

    echo "<script>alert('Data berhasil dihapus sesuai filter!'); window.location.href='dashboard.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>
