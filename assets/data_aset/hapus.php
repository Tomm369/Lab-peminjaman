<?php
// Koneksi database
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Pastikan ada parameter id
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // amankan input

    // Hapus hanya data dengan id ini
    $sql = "DELETE FROM tb_aset WHERE id_aset = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil dihapus'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "ID aset tidak ditemukan.";
}

$conn->close();
?>
