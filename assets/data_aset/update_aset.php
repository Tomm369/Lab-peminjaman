<?php
// =============================
// Koneksi Database
// =============================
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// =============================
// Ambil data dari form
// =============================
$id_aset           = isset($_POST['id_aset']) ? $conn->real_escape_string($_POST['id_aset']) : '';
$nama_barang       = isset($_POST['nama_barang']) ? $conn->real_escape_string($_POST['nama_barang']) : '';
$merk              = isset($_POST['merk']) ? $conn->real_escape_string($_POST['merk']) : '';
$tipe_model        = isset($_POST['tipe_model']) ? $conn->real_escape_string($_POST['tipe_model']) : '';
$serial_nomor      = isset($_POST['serial_nomor']) ? $conn->real_escape_string($_POST['serial_nomor']) : '';
$jumlah_aset       = isset($_POST['jumlah_aset']) ? $conn->real_escape_string($_POST['jumlah_aset']) : '';
$kalibrasi_current = isset($_POST['kalibrasi_current']) ? $conn->real_escape_string($_POST['kalibrasi_current']) : '';
$kalibrasi_next    = isset($_POST['kalibrasi_next']) ? $conn->real_escape_string($_POST['kalibrasi_next']) : '';
$site              = isset($_POST['site']) ? $conn->real_escape_string($_POST['site']) : '';
$kategori_aset     = isset($_POST['kategori_aset']) ? $conn->real_escape_string($_POST['kategori_aset']) : '';

// =============================
// Folder upload
// =============================
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// =============================
// Ambil data lama
// =============================
$res = $conn->query("SELECT foto_barang, sertifikat_kalibrasi, barcode FROM tb_aset WHERE id_aset='$id_aset'");
$row = $res->fetch_assoc();

// =============================
// Fungsi upload file
// =============================
function uploadFile($fieldName, $oldFile, $target_dir) {
    if (!empty($_FILES[$fieldName]['name'])) {
        $ext = pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION);
        $fileName = time() . "_" . uniqid() . "." . $ext;
        $targetFile = $target_dir . $fileName;

        // cek apakah file berhasil diupload
        if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetFile)) {
            // hapus file lama jika ada dan berbeda
            if (!empty($oldFile) && file_exists($oldFile)) {
                unlink($oldFile);
            }
            return $targetFile;
        }
    }
    return $oldFile;
}

// =============================
// Update file jika ada upload baru
// =============================
$foto_barang = uploadFile('foto_barang', $row['foto_barang'], $target_dir);
$sertifikat  = uploadFile('sertifikat_kalibrasi', $row['sertifikat_kalibrasi'], $target_dir);
$barcode     = uploadFile('barcode', $row['barcode'], $target_dir);

// =============================
// Query update aset
// =============================
$update = "UPDATE tb_aset SET 
    nama_barang = '$nama_barang',
    merk = '$merk',
    tipe_model = '$tipe_model',
    serial_nomor = '$serial_nomor',
    jumlah_aset = '$jumlah_aset',
    kalibrasi_current = '$kalibrasi_current',
    kalibrasi_next = '$kalibrasi_next',
    site = '$site',
    kategori_aset = '$kategori_aset',
    foto_barang = '$foto_barang',
    sertifikat_kalibrasi = '$sertifikat',
    barcode = '$barcode'
    WHERE id_aset = '$id_aset'";

// =============================
// Eksekusi query
// =============================
if ($conn->query($update) === TRUE) {
    echo "<script>alert('✅ Data aset berhasil diupdate');window.location.href='dashboard.php';</script>";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
