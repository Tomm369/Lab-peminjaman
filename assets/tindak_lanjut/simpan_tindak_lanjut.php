<?php
// simpan_tindak_lanjut.php

$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id_name = $_POST['id_name'];
$bulan_kamar = $_POST['bulan_kamar'];
$tahun_kamar = $_POST['tahun_kamar']; // NEW: Ambil nilai tahun dari POST
$rencana_tanggal_perbaikan = $_POST['rencana_tanggal_perbaikan'];
$rencana_perbaikan_sipil = $_POST['rencana_perbaikan_sipil'];
$rencana_perbaikan_umum = $_POST['rencana_perbaikan_umum'];
$rencana_perbaikan_lain_lain = isset($_POST['rencana_perbaikan_lain_lain']) ? $_POST['rencana_perbaikan_lain_lain'] : '';

// Hapus titik dari nilai input sebelum disimpan ke database
$rencana_rab_sipil = str_replace('.', '', $_POST['rencana_rab_sipil']);
$rencana_rab_umum = str_replace('.', '', $_POST['rencana_rab_umum']);
$rencana_rab_lain_lain = isset($_POST['rencana_rab_lain_lain']) ? str_replace('.', '', $_POST['rencana_rab_lain_lain']) : '';

// --- BAGIAN UPDATED: Pemeriksaan Duplikat (menambahkan tahun) ---
$check_sql = "SELECT COUNT(*) AS count FROM tabel_tindak_lanjut WHERE id_name = ? AND bulan = ? AND tahun = ?";
$stmt_check = $conn->prepare($check_sql);
$stmt_check->bind_param("ssi", $id_name, $bulan_kamar, $tahun_kamar); // 'i' untuk integer tahun
$stmt_check->execute();
$check_result = $stmt_check->get_result();
$row = $check_result->fetch_assoc();
$count = $row['count'];
$stmt_check->close();

if ($count > 0) {
    // Data duplikat ditemukan
    echo "<script>
            alert('Gagal menyimpan data: Data tindak lanjut untuk ID Kamar \\\'" . htmlspecialchars($id_name, ENT_QUOTES) . "\\\', Bulan \\\'" . htmlspecialchars($bulan_kamar, ENT_QUOTES) . "\\\' dan Tahun \\\'" . htmlspecialchars($tahun_kamar, ENT_QUOTES) . "\\\' sudah ada.');
            window.location.href = 'rencana_tl.php';
          </script>";
} else {
    // Data tidak duplikat, lakukan penyisipan
    $sql = "INSERT INTO tabel_tindak_lanjut
            (id_name, bulan, tahun, rencana_tanggal_perbaikan, rencana_perbaikan_sipil, rencana_perbaikan_umum, rencana_perbaikan_lain_lain, rencana_rab_sipil, rencana_rab_umum, rencana_rab_lain_lain)
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"; // UPDATED: Menambahkan placeholder untuk tahun

    $stmt = $conn->prepare($sql);
    // UPDATED: Menambahkan 'i' untuk tahun di bind_param
    $stmt->bind_param("ssisssssii",
                      $id_name,
                      $bulan_kamar,
                      $tahun_kamar, // NEW: Parameter untuk tahun
                      $rencana_tanggal_perbaikan,
                      $rencana_perbaikan_sipil,
                      $rencana_perbaikan_umum,
                      $rencana_perbaikan_lain_lain,
                      $rencana_rab_sipil,
                      $rencana_rab_umum,
                      $rencana_rab_lain_lain);

    if ($stmt->execute()) {
        echo "<script>
                if (confirm('Data Berhasil Diinput, silahkan klik OK untuk melanjutkan pengisian data selanjutnya')) {
                    window.location.href = 'rencana_tl.php'; // Kembali ke halaman rencana_tl.php
                } else {
                    window.location.href = 'rencana_tl.php'; // Atau tetap kembali meskipun Cancel
                }
              </script>";
    } else {
        echo "<script>
                alert('Error: " . htmlspecialchars($stmt->error, ENT_QUOTES) . "');
                window.location.href = 'rencana_tl.php';
              </script>";
    }
    $stmt->close();
}
$conn->close();
?>