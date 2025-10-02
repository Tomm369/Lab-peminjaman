<?php
// simpan_tl_kelas.php

$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id_name = $_POST['id_name'];
$rencana_tanggal_perbaikan = $_POST['rencana_tanggal_perbaikan'];
$rencana_perbaikan_sipil = $_POST['rencana_perbaikan_sipil'];
$rencana_perbaikan_umum = $_POST['rencana_perbaikan_umum'];
$rencana_perbaikan_lain_lain = isset($_POST['rencana_perbaikan_lain_lain']) ? $_POST['rencana_perbaikan_lain_lain'] : '';

// Ambil data bulan dan tahun dari POST
$bulan_tl = $_POST['bulan_tl'];
$tahun_tl = $_POST['tahun_tl'];

// Hapus titik dari nilai input sebelum disimpan ke database
$rencana_rab_sipil = str_replace('.', '', $_POST['rencana_rab_sipil']);
$rencana_rab_umum = str_replace('.', '', $_POST['rencana_rab_umum']);
$rencana_rab_lain_lain = isset($_POST['rencana_rab_lain_lain']) ? str_replace('.', '', $_POST['rencana_rab_lain_lain']) : '';

// **Bagian baru: Cek apakah data sudah ada**
$check_sql = "SELECT COUNT(*) AS total FROM tabel_tindak_lanjut WHERE id_name = '$id_name' AND bulan = '$bulan_tl' AND tahun = '$tahun_tl'";
$check_result = $conn->query($check_sql);
$row = $check_result->fetch_assoc();

if ($row['total'] > 0) {
    // Data sudah ada, tampilkan pop-up peringatan
    echo "<script>";
    echo "alert('Data untuk ID Name, Bulan, dan Tahun ini sudah ada. Silakan periksa kembali.');";
    echo "window.location.href = 'rencana_tl_kelas.php';"; // Kembali ke halaman input
    echo "</script>";
} else {
    // Data belum ada, lanjutkan dengan INSERT
    $sql = "INSERT INTO tabel_tindak_lanjut
            (id_name, rencana_tanggal_perbaikan, rencana_perbaikan_sipil, rencana_perbaikan_umum, rencana_perbaikan_lain_lain, rencana_rab_sipil, rencana_rab_umum, rencana_rab_lain_lain, bulan, tahun)
            VALUES
            ('$id_name', '$rencana_tanggal_perbaikan', '$rencana_perbaikan_sipil', '$rencana_perbaikan_umum', '$rencana_perbaikan_lain_lain', '$rencana_rab_sipil', '$rencana_rab_umum', '$rencana_rab_lain_lain', '$bulan_tl', '$tahun_tl')";

    if ($conn->query($sql) === TRUE) {
        // Tampilkan pop-up sukses
        echo "<script>";
        echo "alert('Data Berhasil Diinput, silahkan klik OK untuk melanjutkan pengisian data selanjutnya');";
        echo "window.location.href = 'rencana_tl_kelas.php';"; // Arahkan kembali ke halaman input
        echo "</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>