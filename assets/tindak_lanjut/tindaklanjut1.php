<?php
// rencana_realisasi_tindak_lanjut.php
// Load UI components
foreach (glob("../UI/*.php") as $uiFile) {
 include_once($uiFile);
}
$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil nilai filter dari parameter GET
$filter_year    = isset($_GET['filter_year'])    ? $conn->real_escape_string($_GET['filter_year'])    : '';
$filter_month   = isset($_GET['filter_month'])   ? $conn->real_escape_string($_GET['filter_month'])   : '';
$filter_day     = isset($_GET['filter_day'])     ? $conn->real_escape_string($_GET['filter_day'])     : '';
$filter_id_name = isset($_GET['filter_id_name']) ? $conn->real_escape_string($_GET['filter_id_name']) : '';
$filter_site    = isset($_GET['filter_site'])    ? $conn->real_escape_string($_GET['filter_site'])    : '';

// --- Query Tabel Rencana ---
$sqlRencana = "SELECT t.* 
               FROM tabel_tindak_lanjut t
               LEFT JOIN data_asset d ON t.id_name = d.id_name";
$conditionsRencana = array();
if (!empty($filter_year)) {
    $conditionsRencana[] = "YEAR(t.rencana_tanggal_perbaikan) = '$filter_year'";
}
if (!empty($filter_month)) {
    $conditionsRencana[] = "MONTH(t.rencana_tanggal_perbaikan) = '$filter_month'";
}
if (!empty($filter_day)) {
    $conditionsRencana[] = "DAY(t.rencana_tanggal_perbaikan) = '$filter_day'";
}
if (!empty($filter_id_name)) {
    $conditionsRencana[] = "t.id_name = '$filter_id_name'";
}
if (!empty($filter_site)) {
    $conditionsRencana[] = "d.site = '$filter_site'";
}
if (count($conditionsRencana) > 0) {
    $sqlRencana .= " WHERE " . implode(" AND ", $conditionsRencana);
}
$resultRencana = $conn->query($sqlRencana);

// --- Query Tabel Realisasi ---
// Ambil baris yang memiliki nilai pada tanggal_realisasi_perbaikan
$sqlRealisasi = "SELECT t.* 
                 FROM tabel_tindak_lanjut t
                 LEFT JOIN data_asset d ON t.id_name = d.id_name
                 WHERE t.tanggal_realisasi_perbaikan IS NOT NULL";
$conditionsRealisasi = array();
if (!empty($filter_year)) {
    $conditionsRealisasi[] = "YEAR(t.tanggal_realisasi_perbaikan) = '$filter_year'";
}
if (!empty($filter_month)) {
    $conditionsRealisasi[] = "MONTH(t.tanggal_realisasi_perbaikan) = '$filter_month'";
}
if (!empty($filter_day)) {
    $conditionsRealisasi[] = "DAY(t.tanggal_realisasi_perbaikan) = '$filter_day'";
}
if (!empty($filter_id_name)) {
    $conditionsRealisasi[] = "t.id_name = '$filter_id_name'";
}
if (!empty($filter_site)) {
    $conditionsRealisasi[] = "d.site = '$filter_site'";
}
if (count($conditionsRealisasi) > 0) {
    $sqlRealisasi .= " AND " . implode(" AND ", $conditionsRealisasi);
}
$resultRealisasi = $conn->query($sqlRealisasi);

// --- Query untuk Dropdown ID Name di Form Realisasi ---
// Ambil ID Name yang tersedia di Tabel Rencana berdasarkan filter yang sama
$sqlRencanaId = "SELECT DISTINCT t.id_name 
                 FROM tabel_tindak_lanjut t
                 LEFT JOIN data_asset d ON t.id_name = d.id_name";
if (count($conditionsRencana) > 0) {
    $sqlRencanaId .= " WHERE " . implode(" AND ", $conditionsRencana);
}
$resultRencanaId = $conn->query($sqlRencanaId);

// Fungsi untuk memformat angka ke format Rupiah
function formatRupiah($angka) {
    if (!is_numeric($angka)) {
        return $angka;
    }
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        /* Gaya default untuk layar lebar (sesuaikan jika ada konflik dengan gaya lain) */
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f8f9fa;
  overflow-x: hidden;
  margin: 0; /* Pastikan margin body 0 default */
  padding: 0; /* Pastikan padding body 0 default */
  transition: background-color 0.3s, color 0.3s;
  color: #333;
}

.sidebar {
  position: fixed; /* Sidebar tetap fixed */
  top: 20px;
  left: 20px;
  bottom: 20px;
  width: 220px; /* Lebar sidebar */
  height: calc(100vh - 40px);
  background: linear-gradient(to bottom right, #1f726d, #237f84);
  color: #fff;
  padding: 20px;
  border-radius: 8px;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
  transition: all 0.3s ease; /* Tambahkan ease untuk transisi lebih halus */
  z-index: 1000; /* Atur z-index agar sidebar di depan konten */
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.main-content {
  /* Memberi ruang di kiri untuk sidebar pada layar besar */
  margin-left: 260px; /* Sesuaikan margin-left: 220px (lebar sidebar) + 20px (left sidebar) + 20px (jarak tambahan) = 260px. Sesuaikan jika layout belum pas */
  padding: 20px;
  transition: margin-left 0.3s ease;
  z-index: 1; /* Pastikan main-content di belakang sidebar */
}

/* --- Media Query untuk Layar Kecil --- */
@media (max-width: 768px) {
  /* Sembunyikan sidebar pada layar kecil */
  .sidebar {
    /* display: none; */ /* Opsi 1: Langsung sembunyikan */

    /* Opsi 2: Geser ke kiri keluar layar (jika ingin diaktifkan via tombol hamburger) */
    left: -260px; /* Geser sidebar keluar layar (lebar + left) */
    /* z-index tetap 1000 agar saat muncul tetap di depan */
  }

  .main-content {
    /* Hapus margin kiri agar main-content mengambil lebar penuh */
    margin-left: 0;
    /* Sesuaikan padding agar konten tidak terlalu mepet ke tepi layar */
    padding: 15px; /* Contoh padding 15px di semua sisi */
  }

  /* Tambahan untuk responsivitas tabel jika isinya lebar */
  table {
    display: block; /* Membuat tabel berperilaku seperti block element */
    overflow-x: auto; /* Munculkan scroll horizontal jika tabel melebihi lebar container */
    white-space: nowrap; /* Mencegah teks di dalam sel tabel wrap */
  }

  /* Menyesuaikan elemen form agar tersusun vertikal */
  form label,
  form select,
  form input[type="text"],
  form input[type="date"],
  form input[type="number"],
  form input[type="file"],
  form button[type="submit"] {
    display: block; /* Membuat elemen form jadi block */
    width: 100%; /* Mengambil lebar penuh container */
    margin-bottom: 10px; /* Memberi jarak antar elemen form */
    box-sizing: border-box; /* Padding dan border dihitung dalam lebar 100% */
  }

  /* Beberapa elemen select mungkin perlu penyesuaian width jika 100% terlalu lebar */
  form select {
    width: auto; /* Biarkan lebar sesuai isi atau atur manual */
    max-width: 100%; /* Pastikan tidak melebihi lebar container */
  }

   /* Sesuaikan tampilan logo PLN di sidebar pada layar kecil */
  .sidebar img {
    height: 30px; /* Perkecil tinggi logo */
    margin-right: 0; /* Hapus margin kanan */
    margin-bottom: 10px; /* Beri jarak bawah */
  }

   /* Sesuaikan teks brand di sidebar pada layar kecil */
  .sidebar .brand-main-text {
     font-size: 1rem; /* Perkecil ukuran font */
  }

  .sidebar .brand-sub-text {
    font-size: 0.6em; /* Perkecil ukuran font sub-text */
  }
}

/* Tambahan: gaya untuk icon dropdown */
.dropdown-icon {
  margin-left: auto; /* Dorong icon ke kanan */
  transition: transform 0.3s ease;
}

.dropdown-icon.rotate-180 {
  transform: rotate(180deg);
}

/* Jika menggunakan overlay */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Warna semi-transparan */
    z-index: 999; /* Di bawah sidebar, di atas konten utama */
    display: none; /* Defaultnya tersembunyi */
}
    .filter-form {margin-left: 260px; margin-bottom: 20px; }
    table { margin-left: 260px;font-size: 13px; width: 100%; border-collapse: collapse; margin-top: 20px; background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    th, td { margin-left: 260px;border: 1px solid #ddd; padding: 8px 12px; text-align: left; vertical-align: middle; }
    th { margin-left: 260px;background-color: #007074; color: white; font-size: 13px; font-weight: 600; text-transform: capitalize; }
    td { margin-left: 260px;color: #333; font-size: 12.5px; }
    .chart-container {margin-left: 260px; width: 100%; overflow-x: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 30px; animation: fadeIn 1s ease-in-out; }
    button[type="submit"] { background-color: #007074; color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-size: 12px; cursor: pointer; transition: background-color 0.3s; }
    button[type="submit"]:hover { background-color: #005f5b; }
    select { padding: 6px 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; margin-right: 10px; }
    h1, h2 {text-align: center;margin-left: 260px; font-size: 18px; font-weight: 600; color: #333; margin-bottom: 16px; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .tooltip-inner {
    white-space: normal; /* Mengizinkan baris baru */
}
</style>
    <title>Rencana dan Realisasi Tindak Lanjut</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { padding: 8px 12px; border: 1px solid #ccc; text-align: left; }
        h1, h2 { margin-top: 30px; }
        form { margin-bottom: 30px; }
    </style>
</head>
<body>
    <h1>Rencana dan Realisasi Tindak Lanjut</h1> 
    
    <!-- Form Filter -->
    <form method="GET" action="rencana_realisasi_tindak_lanjut.php">
        <!-- Filter berdasarkan Tanggal -->
        <label for="filter_year">Year:</label>
        <select name="filter_year" id="filter_year">
            <option value="">-- All Years --</option>
            <?php
            for ($y = 2000; $y <= date('Y'); $y++) {
                $sel = ($filter_year == $y) ? "selected" : "";
                echo "<option value='$y' $sel>$y</option>";
            }
            ?>
        </select>
        <label for="filter_month">Month:</label>
        <select name="filter_month" id="filter_month">
            <option value="">-- All Months --</option>
            <?php
            for ($m = 1; $m <= 12; $m++) {
                $sel = ($filter_month == $m) ? "selected" : "";
                echo "<option value='$m' $sel>$m</option>";
            }
            ?>
        </select>
        <label for="filter_day">Day:</label>
        <select name="filter_day" id="filter_day">
            <option value="">-- All Days --</option>
            <?php
            for ($d = 1; $d <= 31; $d++) {
                $sel = ($filter_day == $d) ? "selected" : "";
                echo "<option value='$d' $sel>$d</option>";
            }
            ?>
        </select>
        <br><br>
        <!-- Filter berdasarkan ID Name -->
        <label for="filter_id_name">ID Name:</label>
        <select name="filter_id_name" id="filter_id_name">
            <option value="">-- All ID Names --</option>
            <?php
            $idQuery = "SELECT DISTINCT id_name FROM data_asset";
            $idResult = $conn->query($idQuery);
            if ($idResult->num_rows > 0) {
                while ($row = $idResult->fetch_assoc()) {
                    $sel = ($filter_id_name == $row['id_name']) ? "selected" : "";
                    echo "<option value='" . $row['id_name'] . "' $sel>" . $row['id_name'] . "</option>";
                }
            }
            ?>
        </select>
        <br><br>
        <!-- Filter berdasarkan Site -->
        <label for="filter_site">Site:</label>
        <select name="filter_site" id="filter_site">
            <option value="">-- All Sites --</option>
            <?php
            $siteQuery = "SELECT DISTINCT site FROM data_asset";
            $siteResult = $conn->query($siteQuery);
            if ($siteResult->num_rows > 0) {
                while ($row = $siteResult->fetch_assoc()) {
                    $sel = ($filter_site == $row['site']) ? "selected" : "";
                    echo "<option value='" . $row['site'] . "' $sel>" . $row['site'] . "</option>";
                }
            }
            ?>
        </select>
        <br><br>
        <button type="submit">Apply Filters</button>
    </form>
    
    <br>
    
    <!-- Tabel Rencana -->
    <h2>Tabel Rencana</h2>
    <table>
        <tr>
            <th>ID Name</th>
            <th>Rencana Tanggal Perbaikan</th>
            <th>Rencana Perbaikan Sipil</th>
            <th>Rencana Perbaikan Umum</th>
            <th>Rencana Perbaikan Lain-Lain</th>
            <th>Rencana RAB Sipil</th>
            <th>Rencana RAB Umum</th>
            <th>Rencana RAB Lain-Lain</th>
            <th>Total RAB</th>
        </tr>
        <?php
        if ($resultRencana->num_rows > 0) {
            // Inisialisasi total penjumlahan
            $sum_rab_sipil = 0;
            $sum_rab_umum  = 0;
            $sum_rab_lain  = 0;
            $sum_total     = 0;
            while ($row = $resultRencana->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id_name'] . "</td>";
                echo "<td>" . $row['rencana_tanggal_perbaikan'] . "</td>";
                echo "<td>" . $row['rencana_perbaikan_sipil'] . "</td>";
                echo "<td>" . $row['rencana_perbaikan_umum'] . "</td>";
                echo "<td>" . $row['rencana_perbaikan_lain_lain'] . "</td>";
                $rab_sipil = floatval($row['rencana_rab_sipil']);
                $rab_umum  = floatval($row['rencana_rab_umum']);
                $rab_lain  = floatval($row['rencana_rab_lain_lain']);
                $total = $rab_sipil + $rab_umum + $rab_lain;
                echo "<td>" . formatRupiah($rab_sipil) . "</td>";
                echo "<td>" . formatRupiah($rab_umum) . "</td>";
                echo "<td>" . formatRupiah($rab_lain) . "</td>";
                echo "<td>" . formatRupiah($total) . "</td>";
                
                // Akumulasi untuk summary
                $sum_rab_sipil += $rab_sipil;
                $sum_rab_umum  += $rab_umum;
                $sum_rab_lain  += $rab_lain;
                $sum_total     += $total;
                echo "</tr>";
            }
            echo "<tr style='font-weight:bold;'>";
            echo "<td colspan='5' align='center'>Total Keseluruhan</td>";
            echo "<td>" . formatRupiah($sum_rab_sipil) . "</td>";
            echo "<td>" . formatRupiah($sum_rab_umum) . "</td>";
            echo "<td>" . formatRupiah($sum_rab_lain) . "</td>";
            echo "<td>" . formatRupiah($sum_total) . "</td>";
            echo "</tr>";
        } else {
            echo "<tr><td colspan='9'>Tidak ada data rencana.</td></tr>";
        }
        ?>
    </table>
    
    <br>
    
    <br>
    
    <!-- Tabel Realisasi -->
    <h2>Tabel Realisasi</h2>
    <table>
        <tr>
            <th>ID Name</th>
            <th>Tanggal Realisasi Perbaikan</th>
            <th>Realisasi Perbaikan Sipil</th>
            <th>Realisasi Perbaikan Umum</th>
            <th>Realisasi Perbaikan Lain-Lain</th>
            <th>Realisasi RAB Sipil</th>
            <th>Realisasi RAB Umum</th>
            <th>Realisasi RAB Lain-Lain</th>
            <th>Foto Realisasi Perbaikan</th>
        </tr>
        <?php
        if ($resultRealisasi->num_rows > 0) {
            while ($row = $resultRealisasi->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id_name'] . "</td>";
                echo "<td>" . $row['tanggal_realisasi_perbaikan'] . "</td>";
                echo "<td>" . $row['realisasi_perbaikan_sipil'] . "</td>";
                echo "<td>" . $row['realisasi_perbaikan_umum'] . "</td>";
                echo "<td>" . $row['realisasi_perbaikan_lain_lain'] . "</td>";
                echo "<td>" . formatRupiah($row['realisasi_rab_sipil']) . "</td>";
                echo "<td>" . formatRupiah($row['realisasi_rab_umum']) . "</td>";
                echo "<td>" . formatRupiah($row['realisasi_rab_lain_lain']) . "</td>";
                if (!empty($row['foto_realisasi_perbaikan'])) {
                    echo "<td><img src='" . $row['foto_realisasi_perbaikan'] . "' alt='Foto Realisasi' width='100'></td>";
                } else {
                    echo "<td>Tidak ada foto</td>";
                }
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9'>Tidak ada data realisasi.</td></tr>";
        }
        $conn->close();
        ?>
    </table>
    
    <br>

        <!-- Form Realisasi -->
        <h2>Form Realisasi</h2>
    <form method="POST" action="simpan_realisasi.php" enctype="multipart/form-data">
        <table>
            <tr>
                <td><label for="id_name">ID Name:</label></td>
                <td>
                    <select name="id_name" id="id_name" required>
                        <option value="">-- Pilih ID Name (dari Tabel Rencana) --</option>
                        <?php
                        if ($resultRencanaId->num_rows > 0) {
                            while ($row = $resultRencanaId->fetch_assoc()) {
                                echo "<option value='" . $row['id_name'] . "'>" . $row['id_name'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="tanggal_realisasi_perbaikan">Tanggal Realisasi Perbaikan:</label></td>
                <td><input type="date" id="tanggal_realisasi_perbaikan" name="tanggal_realisasi_perbaikan" required></td>
            </tr>
            <tr>
                <td><label for="realisasi_perbaikan_sipil">Realisasi Perbaikan Sipil:</label></td>
                <td><input type="text" id="realisasi_perbaikan_sipil" name="realisasi_perbaikan_sipil" required></td>
            </tr>
            <tr>
                <td><label for="realisasi_perbaikan_umum">Realisasi Perbaikan Umum:</label></td>
                <td><input type="text" id="realisasi_perbaikan_umum" name="realisasi_perbaikan_umum" required></td>
            </tr>
            <tr>
                <td><label for="realisasi_perbaikan_lain_lain">Realisasi Perbaikan Lain-Lain:</label></td>
                <td><input type="text" id="realisasi_perbaikan_lain_lain" name="realisasi_perbaikan_lain_lain"></td>
            </tr>
            <tr>
                <td><label for="realisasi_rab_sipil">Realisasi RAB Sipil:</label></td>
                <td><input type="number" id="realisasi_rab_sipil" name="realisasi_rab_sipil" step="0.01" min="0" required></td>
            </tr>
            <tr>
                <td><label for="realisasi_rab_umum">Realisasi RAB Umum:</label></td>
                <td><input type="number" id="realisasi_rab_umum" name="realisasi_rab_umum" step="0.01" min="0" required></td>
            </tr>
            <tr>
                <td><label for="realisasi_rab_lain_lain">Realisasi RAB Lain-Lain:</label></td>
                <td><input type="number" id="realisasi_rab_lain_lain" name="realisasi_rab_lain_lain" step="0.01" min="0"></td>
            </tr>
            <tr>
                <td><label for="foto_realisasi_perbaikan">Foto Realisasi Perbaikan:</label></td>
                <td><input type="file" id="foto_realisasi_perbaikan" name="foto_realisasi_perbaikan" accept="image/*" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <button type="submit">Simpan Realisasi</button>
                </td>
            </tr>
        </table>
    </form>
    
    <a href="tindaklanjut_index.php">Kembali ke Menu Utama</a>
    
    <br><br>
    <!-- Tombol Download Excel -->
    <a href="export_tindak_lanjut.php"><button>Unduh Tabel Excel</button></a>


</body>
</html>
