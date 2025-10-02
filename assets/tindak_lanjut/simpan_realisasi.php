<?php
// simpan_realisasi.php

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form POST
$id_name = $_POST['id_name'];
$tindak_lanjut_id = $_POST['tindak_lanjut_id']; // Ambil ID unik dari form
$tanggal_realisasi_perbaikan = $_POST['tanggal_realisasi_perbaikan'];
$realisasi_perbaikan_sipil = $_POST['realisasi_perbaikan_sipil'];
$realisasi_perbaikan_umum = $_POST['realisasi_perbaikan_umum'];
$realisasi_perbaikan_lain_lain = isset($_POST['realisasi_perbaikan_lain_lain']) ? $_POST['realisasi_perbaikan_lain_lain'] : '';
$realisasi_rab_sipil = $_POST['realisasi_rab_sipil'];
$realisasi_rab_umum = $_POST['realisasi_rab_umum'];
$realisasi_rab_lain_lain = isset($_POST['realisasi_rab_lain_lain']) ? $_POST['realisasi_rab_lain_lain'] : '';
$status_tl = $_POST['status_tl']; // Ambil status_tl dari form

// Collect filter parameters from POST to pass back to the main page
$redirect_params = [];
foreach ($_POST as $key => $value) {
    // Exclude specific form fields related to realisasi data
    if (!in_array($key, [
        'id_name', 'tanggal_realisasi_perbaikan', 'realisasi_perbaikan_sipil',
        'realisasi_perbaikan_umum', 'realisasi_perbaikan_lain_lain',
        'realisasi_rab_sipil', 'realisasi_rab_umum', 'realisasi_rab_lain_lain',
        'status_tl', 'tindak_lanjut_id' // Tambahkan tindak_lanjut_id agar tidak masuk ke parameter redirect
    ])) {
        $redirect_params[$key] = $value;
    }
}
$redirect_params['show_realisasi_table'] = 'true'; // Flag to show realisasi table
$redirect_url = "rencana_realisasi_tl.php?" . http_build_query($redirect_params);

// Proses upload file foto realisasi
$foto_path = "";
if (isset($_FILES['foto_realisasi_perbaikan']) && $_FILES['foto_realisasi_perbaikan']['error'] == UPLOAD_ERR_OK) {
    $upload_dir = "uploads/";
    // Buat folder uploads jika belum ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    // Buat nama file unik menggunakan waktu dan nama file asli
    $filename = basename($_FILES['foto_realisasi_perbaikan']['name']);
    $target_file = $upload_dir . time() . "_" . $filename;
    
    if (move_uploaded_file($_FILES['foto_realisasi_perbaikan']['tmp_name'], $target_file)) {
        $foto_path = $target_file; // Misal: "uploads/1670000000_namafoto.jpg"
    } else {
        $message = "Error uploading file.";
        echo "<script>alert('$message'); window.location.href = '$redirect_url';</script>";
        exit();
    }
} else {
    $error_message = "Error in file upload: " . $_FILES['foto_realisasi_perbaikan']['error'];
    echo "<script>alert('$error_message'); window.location.href = '$redirect_url';</script>";
    exit();
}

// Update data realisasi pada tabel_tindak_lanjut berdasarkan Nomor
$sql = "UPDATE tabel_tindak_lanjut SET 
            tanggal_realisasi_perbaikan = '$tanggal_realisasi_perbaikan',
            realisasi_perbaikan_sipil = '$realisasi_perbaikan_sipil',
            realisasi_perbaikan_umum = '$realisasi_perbaikan_umum',
            realisasi_perbaikan_lain_lain = '$realisasi_perbaikan_lain_lain',
            realisasi_rab_sipil = '$realisasi_rab_sipil',
            realisasi_rab_umum = '$realisasi_rab_umum',
            realisasi_rab_lain_lain = '$realisasi_rab_lain_lain',
            foto_realisasi_perbaikan = '$foto_path',
            status_tl = '$status_tl'
        WHERE Nomor = '$tindak_lanjut_id'"; // Perbaikan di sini: ganti id_name menjadi Nomor

if ($conn->query($sql) === TRUE) {
    $message = "Data realisasi berhasil disimpan!";
    echo "<script>alert('$message'); window.location.href = '$redirect_url';</script>";
} else {
    $error_message = "Error: " . $sql . "<br>" . $conn->error;
    echo "<script>alert('$error_message'); window.location.href = '$redirect_url';</script>";
}

$conn->close();
?>