<?php
// submit_korektif.php

// Konfigurasi koneksi database
$host     = "localhost";
$username = "root";        // Sesuaikan dengan konfigurasi Anda
$password = "";            // Sesuaikan dengan konfigurasi Anda
$database = "ebgr";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Pastikan request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_fasilitas = $_POST['nama_fasilitas'];
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $usulan_perbaikan = $_POST['usulan_perbaikan'];
    $foto_ketidaksesuaian = null; // Default null

    // Tangani unggah file
    if (isset($_FILES['foto_ketidaksesuaian']) && $_FILES['foto_ketidaksesuaian']['error'] == 0) {
        $target_dir = "uploads/"; // Pastikan folder 'uploads' ada dan dapat ditulis
        $file_name = uniqid() . "_" . basename($_FILES["foto_ketidaksesuaian"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

        // Periksa apakah file adalah gambar asli
        $check = getimagesize($_FILES["foto_ketidaksesuaian"]["tmp_name"]);
        if($check !== false) {
            // Izinkan format file tertentu
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
            && $imageFileType != "gif" ) {
                echo "Maaf, hanya file JPG, JPEG, PNG & GIF yang diizinkan.";
            } else {
                if (move_uploaded_file($_FILES["foto_ketidaksesuaian"]["tmp_name"], $target_file)) {
                    $foto_ketidaksesuaian = $file_name;
                } else {
                    echo "Maaf, terjadi kesalahan saat mengunggah file Anda.";
                }
            }
        } else {
            echo "File bukan gambar.";
        }
    }

    // Prepare an insert statement
    $sql_insert = "INSERT INTO tabel_tindak_lanjut (nama_fasilitas, bulan, tahun, usulan_perbaikan, foto_ketidaksesuaian, recently_update) VALUES (?, ?, ?, ?, ?, NOW())";

    if ($stmt = $conn->prepare($sql_insert)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("sssss", $nama_fasilitas, $bulan, $tahun, $usulan_perbaikan, $foto_ketidaksesuaian);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            echo "<script>alert('Data tindak lanjut korektif berhasil disimpan!'); window.location.href='input_korektif.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

// Close connection
$conn->close();
?>