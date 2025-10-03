<?php
// Konfigurasi koneksi database
$host = "localhost";
$username = "root";        // Sesuaikan dengan konfigurasi Anda
$password = "";            // Sesuaikan dengan konfigurasi Anda
$database = "asiaap";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form
    $nama_operator = $_POST['nama_operator'];

    // Gabungkan tanggal jadi format YYYY-MM-DD
    $tgl = str_pad($_POST['tanggal'], 2, "0", STR_PAD_LEFT); // tambahkan 0 depan kalau <10
    $bln = str_pad($_POST['bulan'], 2, "0", STR_PAD_LEFT);   // bulan sudah angka (01,02,...)
    $thn = $_POST['tahun'];
    $tanggal = "$thn-$bln-$tgl";

    // Pra-pengoperasian (que1 - que7)
    $que1 = $_POST['kebersihan_sekitar'];
    $que2 = $_POST['leveling_oli'];
    $que3 = $_POST['volume_coolant'];
    $que4 = $_POST['leveling_bbm'];
    $que5 = $_POST['filter_udara'];
    $que6 = $_POST['fuel_hose'];
    $que7 = $_POST['tegangan_accu'];
    $ket_pra = $_POST['keterangan_pra_pengoperasian'];

    // Langkah Pengoperasian (que8 - que18)
    $que8  = $_POST['cek_panel'];
    $que9  = $_POST['tekan_manual'];
    $que10 = $_POST['tombol_start'];
    $que11 = $_POST['genset_avaliable'];
    $que12 = $_POST['close_gen'];
    $que13 = $_POST['genset_onload'];
    $que14 = $_POST['open_gen'];
    $que15 = $_POST['tombol_stop_alarm'];
    $que16 = $_POST['cooling_down'];
    $que17 = $_POST['tombol_stop'];
    $que18 = $_POST['safety_delay'];
    $ket_ope = $_POST['catatan_pengoperasian'];

    // Query insert
    $sql = "INSERT INTO tb_caterpillar (
                nama_operator, tanggal_operasi, 
                que1, que2, que3, que4, que5, que6, que7, ket_pra,
                que8, que9, que10, que11, que12, que13, que14, que15, que16, que17, que18,
                ket_ope
            ) VALUES (
                '$nama_operator', '$tanggal',
                '$que1', '$que2', '$que3', '$que4', '$que5', '$que6', '$que7', '$ket_pra',
                '$que8', '$que9', '$que10', '$que11', '$que12', '$que13', '$que14', '$que15', '$que16', '$que17', '$que18',
                '$ket_ope'
            )";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='tampil_data_caterpillar';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
