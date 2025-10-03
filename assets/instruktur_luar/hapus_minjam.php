<?php
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID peminjaman tidak ditemukan.");
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM tb_minjam WHERE id_minjam = $id";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Data berhasil dihapus'); window.location='luar_minjam_aset.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
