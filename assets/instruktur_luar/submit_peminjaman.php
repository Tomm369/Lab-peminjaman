<?php
// Koneksi database
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "asiaap";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form (SAMAKAN dengan atribut name di form)
$nama_instruktur   = $_POST['nama_instruktur'] ?? '';
$wa_instruktur     = $_POST['no_wa_instruktur'] ?? '';   // hidden input: no_wa_instruktur
$judul_praktik     = $_POST['judul_praktikum'] ?? '';    // hidden input: judul_praktikum
$tgl_praktik       = $_POST['tanggal_praktikum'] ?? '';  // hidden input: tanggal_praktikum
$tgl_minjam        = $_POST['tgl_minjam'] ?? '';
$waktu_minjam      = $_POST['waktu_minjam'] ?? '';
$ruang_guna        = $_POST['ruang_guna'] ?? '';
$gedung_guna       = $_POST['gedung_guna'] ?? '';
$barang_minjam     = $_POST['barang_minjam'] ?? '';
$jumlah_minjam     = (int) ($_POST['jumlah_minjam'] ?? 0);
$satuan_jumlah     = $_POST['satuan_jumlah'] ?? '';
$status_minjam     = "Pending"; // default status

// Validasi sederhana
if (empty($nama_instruktur) || empty($judul_praktik) || empty($tgl_praktik)) {
    echo "<script>
            alert('Harap lengkapi data penting sebelum submit!');
            window.history.back();
          </script>";
    exit;
}

// Simpan ke tabel tb_minjam
$sql = "INSERT INTO tb_minjam 
        (nama_instruktur, wa_instruktur, judul_praktik, tgl_praktik, 
         tgl_minjam, waktu_minjam, ruang_guna, gedung_guna, 
         barang_minjam, jumlah_minjam, satuan_jumlah, status_minjam) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssssssdss",  // d = integer untuk jumlah_minjam
    $nama_instruktur,
    $wa_instruktur,
    $judul_praktik,
    $tgl_praktik,
    $tgl_minjam,
    $waktu_minjam,
    $ruang_guna,
    $gedung_guna,
    $barang_minjam,
    $jumlah_minjam,
    $satuan_jumlah,
    $status_minjam
);

// Eksekusi query
if ($stmt->execute()) {
    // Rapikan ID biar urut
    $conn->query("SET @num := 0");
    $conn->query("UPDATE tb_minjam SET id_minjam = (@num := @num + 1) ORDER BY id_minjam");
    $conn->query("ALTER TABLE tb_minjam AUTO_INCREMENT = 1");

    // Redirect balik ke halaman utama
    echo "<script>
            alert('Data peminjaman berhasil disimpan dengan status Pending!');
            window.location.href = 'luar_minjam_aset.php';
          </script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
