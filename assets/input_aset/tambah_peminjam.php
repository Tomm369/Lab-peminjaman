<?php
// Koneksi Database
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_peminjam = $_POST['nama_peminjam'];
    $no_wa         = $_POST['no_wa'];
    $instansi      = $_POST['instansi'];

    // query insert ke tabel tb_peminjam
    $query = "INSERT INTO tb_peminjam (nama_peminjam, no_wa, instansi) 
              VALUES ('$nama_peminjam', '$no_wa', '$instansi')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: form_minjam_aset.php?success=1");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
