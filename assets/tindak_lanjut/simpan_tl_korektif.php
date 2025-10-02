<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Memeriksa apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Mengambil data dari form dan sanitasi
    // id_name tetap diambil, tetapi validasinya dihilangkan
    $id_name = isset($_POST['id_name']) ? mysqli_real_escape_string($conn, $_POST['id_name']) : '';
    
    // Mengambil data dari input baru
    $rencana_tanggal_perbaikan = isset($_POST['rencana_tanggal_perbaikan']) ? mysqli_real_escape_string($conn, $_POST['rencana_tanggal_perbaikan']) : NULL;
    $rencana_perbaikan_sipil = isset($_POST['rencana_perbaikan_sipil']) ? mysqli_real_escape_string($conn, $_POST['rencana_perbaikan_sipil']) : '';
    $rencana_perbaikan_umum = isset($_POST['rencana_perbaikan_umum']) ? mysqli_real_escape_string($conn, $_POST['rencana_perbaikan_umum']) : '';
    $rencana_perbaikan_lain_lain = isset($_POST['rencana_perbaikan_lain_lain']) ? mysqli_real_escape_string($conn, $_POST['rencana_perbaikan_lain_lain']) : '';
    $rencana_rab_sipil = isset($_POST['rencana_rab_sipil']) ? mysqli_real_escape_string($conn, $_POST['rencana_rab_sipil']) : 0;
    $rencana_rab_umum = isset($_POST['rencana_rab_umum']) ? mysqli_real_escape_string($conn, $_POST['rencana_rab_umum']) : 0;
    $rencana_rab_lain_lain = isset($_POST['rencana_rab_lain_lain']) ? mysqli_real_escape_string($conn, $_POST['rencana_rab_lain_lain']) : 0;
    
    // TIDAK ADA LAGI VALIDASI id_name DI SINI
    
    // Query untuk memperbarui data
    // Catatan: usulan_perbaikan tidak lagi dimasukkan dalam query UPDATE
    $sql = "UPDATE tabel_tindak_lanjut 
            SET status_tl = 'Selesai',
                rencana_tanggal_perbaikan = '$rencana_tanggal_perbaikan',
                rencana_perbaikan_sipil = '$rencana_perbaikan_sipil',
                rencana_perbaikan_umum = '$rencana_perbaikan_umum',
                rencana_perbaikan_lain_lain = '$rencana_perbaikan_lain_lain',
                rencana_rab_sipil = '$rencana_rab_sipil',
                rencana_rab_umum = '$rencana_rab_umum',
                rencana_rab_lain_lain = '$rencana_rab_lain_lain'
            WHERE id_name = '$id_name'";
    
    if ($conn->query($sql) === TRUE) {
        // Jika berhasil, tampilkan pop-up dan redirect
        echo "<script>alert('Data telah berhasil diinput!');</script>";
        echo "<script>window.location.href = 'rencana_tl_korektif.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Tutup koneksi
$conn->close();
?>