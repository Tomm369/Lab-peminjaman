<?php
$conn = new mysqli("localhost", "root", "", "asiaap");

// Cek Koneksi
if ($conn->connect_error) {
    die("conn gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang       = $conn->real_escape_string($_POST['nama_barang'] ?? '');
    $merk              = $conn->real_escape_string($_POST['merk'] ?? '');
    $tipe_model        = $conn->real_escape_string($_POST['tipe_model'] ?? '');
    $serial_nomor      = $conn->real_escape_string($_POST['serial_nomor'] ?? '');
    $site              = $conn->real_escape_string($_POST['site'] ?? '');
    $kategori_aset     = $conn->real_escape_string($_POST['kategori_aset'] ?? '');
    $jumlah_aset       = (int)($_POST['jumlah_aset'] ?? 0);
    $kalibrasi_current = $_POST['kalibrasi_current'] ?? '';
    $kalibrasi_next    = $_POST['kalibrasi_next'] ?? '';
    $status            = $conn->real_escape_string($_POST['status'] ?? '');

    // ================== UPLOAD FILE ==================
    $foto = "";
    if (!empty($_FILES["foto_barang"]["name"])) {
        $target_dir = "images/upload/data_aset/barang_foto/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($_FILES["foto_barang"]["name"]));
        $foto = $target_dir . $filename;

        if (!move_uploaded_file($_FILES["foto_barang"]["tmp_name"], $foto)) {
            $foto = "";
        }
    }

    $sertifikat = "";
    if (!empty($_FILES["sertifikat_kalibrasi"]["name"])) {
        $target_dir = "images/upload/data_aset/sertifikat/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($_FILES["sertifikat_kalibrasi"]["name"]));
        $sertifikat = $target_dir . $filename;

        if (!move_uploaded_file($_FILES["sertifikat_kalibrasi"]["tmp_name"], $sertifikat)) {
            $sertifikat = "";
        }
    }

    $barcode = "";
    if (!empty($_FILES["barcode"]["name"])) {
        $target_dir = "images/upload/data_aset/barcode/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($_FILES["barcode"]["name"]));
        $barcode = $target_dir . $filename;

        if (!move_uploaded_file($_FILES["barcode"]["tmp_name"], $barcode)) {
            $barcode = "";
        }
    }

    // ================== INSERT DB ==================
    $sql = "INSERT INTO tb_aset 
            (nama_barang, merk, tipe_model, serial_nomor, site, kategori_aset, jumlah_aset, 
             kalibrasi_current, kalibrasi_next, sertifikat_kalibrasi, foto_barang, barcode, status) 
            VALUES 
            ('$nama_barang', '$merk', '$tipe_model', '$serial_nomor', '$site', '$kategori_aset', '$jumlah_aset', 
             '$kalibrasi_current', '$kalibrasi_next', '$sertifikat', '$foto', '$barcode', '$status')";

    if ($conn->query($sql) === TRUE) {
        // ================== RAPATKAN ID ==================
        $conn->query("SET @num := 0");
        $conn->query("UPDATE tb_aset SET id_aset = (@num := @num + 1) ORDER BY id_aset");
        $conn->query("ALTER TABLE tb_aset AUTO_INCREMENT = 1");

        echo "<script>alert('Data barang berhasil ditambahkan!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
