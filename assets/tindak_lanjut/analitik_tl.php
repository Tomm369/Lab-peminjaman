<?php
// rencana_realisasi_tindak_lanjut.php

// Load UI components
// Pastikan path '../UI/*.php' benar relatif terhadap lokasi file ini
foreach (glob("../UI/*.php") as $uiFile) {
    // Menggunakan require_once lebih disarankan daripada include_once
    // agar error fatal jika file UI tidak ditemukan
    require_once($uiFile);
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "ebgr");

// Check connection
if ($conn->connect_error) {
    // Sebaiknya log error ini daripada hanya menampilkan die() di production
    die("Koneksi gagal: " . $conn->connect_error);
}

$bulan_list = [
    1=>"Januari",2=>"Februari",3=>"Maret",4=>"April",5=>"Mei",6=>"Juni",
    7=>"Juli",8=>"Agustus",9=>"September",10=>"Oktober",11=>"November",12=>"Desember"
];

// Ambil nilai filter dari parameter GET dan sanitasi input
$filter_year    = isset($_GET['filter_year'])    ? $conn->real_escape_string($_GET['filter_year'])    : '';
$filter_month   = isset($_GET['filter_month'])   ? $conn->real_escape_string($_GET['filter_month'])   : '';
$filter_day     = isset($_GET['filter_day'])     ? $conn->real_escape_string($_GET['filter_day'])     : '';
$filter_site    = isset($_GET['filter_site'])    ? $conn->real_escape_string($_GET['filter_site'])    : '';
$filter_id_name = isset($_GET['filter_id_name']) ? $conn->real_escape_string($_GET['filter_id_name']) : '';


// --- Setup Pagination ---
$limit = 5; // Maksimal 5 baris per halaman

// Ambil halaman saat ini untuk Rencana dari parameter GET, default ke 1
$page_rencana = isset($_GET['page_rencana']) ? (int)$_GET['page_rencana'] : 1;
// Pastikan halaman tidak kurang dari 1
if ($page_rencana < 1) $page_rencana = 1;
// Hitung offset untuk Rencana
$offset_rencana = ($page_rencana - 1) * $limit;

// Ambil halaman saat ini untuk Realisasi dari parameter GET, default ke 1
$page_realisasi = isset($_GET['page_realisasi']) ? (int)$_GET['page_realisasi'] : 1;
// Pastikan halaman tidak kurang dari 1
if ($page_realisasi < 1) $page_realisasi = 1;
// Hitung offset untuk Realisasi
$offset_realisasi = ($page_realisasi - 1) * $limit;


// --- Bangun Kondisi WHERE untuk kedua Query (Rencana & Realisasi) ---
// Kita bangun string WHERE clause sekali untuk digunakan di query hitung dan query data

$whereClausesRencana = array();
if (!empty($filter_id_name)) {
    $whereClausesRencana[] = "t.id_name = '$filter_id_name'";
}
if (!empty($filter_site)) {
    $whereClausesRencana[] = "d.site = '$filter_site'";
}
// Tambahkan filter tahun dan bulan ke klausa WHERE Rencana
// KOREKSI UTAMA: Menggunakan kolom "tahun" dan "bulan" dari tabel
if (!empty($filter_year)) {
    $whereClausesRencana[] = "t.tahun = '$filter_year'";
}
if (!empty($filter_month)) {
    // KOREKSI UTAMA: Mengonversi nilai numerik bulan ke nama bulan (string)
    $bulan_string = isset($bulan_list[(int)$filter_month]) ? $bulan_list[(int)$filter_month] : '';
    if (!empty($bulan_string)) {
        $whereClausesRencana[] = "t.bulan = '$bulan_string'";
    }
}
$whereRencana = (count($whereClausesRencana) > 0) ? " WHERE " . implode(" AND ", $whereClausesRencana) : "";


$whereClausesRealisasi = array();
// Kondisi dasar untuk Realisasi SELALU ada (tanggal_realisasi_perbaikan IS NOT NULL)
$whereClausesRealisasi[] = "t.tanggal_realisasi_perbaikan IS NOT NULL";

if (!empty($filter_id_name)) {
    $whereClausesRealisasi[] = "t.id_name = '$filter_id_name'";
}
if (!empty($filter_site)) {
    // Pastikan join ke data_asset terjadi
    $whereClausesRealisasi[] = "d.site = '$filter_site'";
}
// Tambahkan filter tahun dan bulan ke klausa WHERE Realisasi
// KOREKSI UTAMA: Menggunakan kolom "tahun" dan "bulan" dari tabel
if (!empty($filter_year)) {
    $whereClausesRealisasi[] = "t.tahun = '$filter_year'";
}
if (!empty($filter_month)) {
    // KOREKSI UTAMA: Mengonversi nilai numerik bulan ke nama bulan (string)
    $bulan_string = isset($bulan_list[(int)$filter_month]) ? $bulan_list[(int)$filter_month] : '';
    if (!empty($bulan_string)) {
        $whereClausesRealisasi[] = "t.bulan = '$bulan_string'";
    }
}

$whereRealisasi = " WHERE " . implode(" AND ", $whereClausesRealisasi); // Selalu ada WHERE karena kondisi dasar "IS NOT NULL"


// --- Hitung Total Records untuk Pagination DAN Summary Cards ---

// Query Hitung Rencana
$sqlCountRencana = "SELECT COUNT(*) as total FROM tabel_tindak_lanjut t LEFT JOIN data_asset d ON t.id_name = d.id_name" . $whereRencana;
$countResultRencana = $conn->query($sqlCountRencana);
if ($countResultRencana === FALSE) {
    die("Error counting Rencana records: " . $conn->error);
}
$total_records_rencana = $countResultRencana->fetch_assoc()['total'];
$total_pages_rencana = ceil($total_records_rencana / $limit);

// Pastikan halaman Rencana saat ini tidak melebihi total halaman yang ada
if ($page_rencana > $total_pages_rencana && $total_pages_rencana > 0) {
    $page_rencana = $total_pages_rencana;
    $offset_rencana = ($page_rencana - 1) * $limit; // Hitung ulang offset
} elseif ($total_pages_rencana == 0) {
     $offset_rencana = 0; // Tidak ada data, offset 0
}


// Query Hitung Realisasi
$sqlCountRealisasi = "SELECT COUNT(*) as total FROM tabel_tindak_lanjut t LEFT JOIN data_asset d ON t.id_name = d.id_name" . $whereRealisasi; // Corrected: d->id_name to d.id_name
$countResultRealisasi = $conn->query($sqlCountRealisasi);
if ($countResultRealisasi === FALSE) {
    die("Error counting Realisasi records: " . $conn->error);
}
$total_records_realisasi = $countResultRealisasi->fetch_assoc()['total'];
$total_pages_realisasi = ceil($total_records_realisasi / $limit);

// Pastikan halaman Realisasi saat ini tidak melebihi total halaman yang ada
if ($page_realisasi > $total_pages_realisasi && $total_pages_realisasi > 0) {
    $page_realisasi = $total_pages_realisasi;
     $offset_realisasi = ($page_realisasi - 1) * $limit; // Hitung ulang offset
} elseif ($total_pages_realisasi == 0) {
    $offset_realisasi = 0; // Tidak ada data, offset 0
}


// --- Hitung Persentase Realisasi terhadap Rencana ---
$percentage_realisasi = 0; // Default 0%
if ($total_records_rencana > 0) {
    $percentage_realisasi = ($total_records_realisasi / $total_records_rencana) * 100;
}
$formatted_percentage = number_format($percentage_realisasi, 2) . '%'; // Format persentase dengan 2 desimal


// --- Query Data dengan Pagination ---

// Query Data Rencana dengan LIMIT dan OFFSET
$sqlRencanaData = "SELECT t.*
                     FROM tabel_tindak_lanjut t
                     LEFT JOIN data_asset d ON t.id_name = d.id_name"
                     . $whereRencana // WHERE clause yang sudah dibangun
                     . " LIMIT $offset_rencana, $limit"; // Tambahkan LIMIT/OFFSET

// Eksekusi query Data Rencana
$resultRencana = $conn->query($sqlRencanaData);

// Tambahkan pengecekan error query
if ($resultRencana === FALSE) {
    die("Error executing query Rencana Data: " . $conn->error);
}


// Query Data Realisasi dengan LIMIT dan OFFSET
$sqlRealisasiData = "SELECT t.*
                     FROM tabel_tindak_lanjut t
                     LEFT JOIN data_asset d ON t.id_name = d.id_name" // Corrected: d->id_name to d.id_name
                     . $whereRealisasi // WHERE clause yang sudah dibangun
                     . " LIMIT $offset_realisasi, $limit"; // Tambahkan LIMIT/OFFSET

// Eksekusi query Data Realisasi
$resultRealisasi = $conn->query($sqlRealisasiData);

// Tambahkan pengecekan error query
if ($resultRealisasi === FALSE) {
    die("Error executing query Realisasi Data: " . $conn->error);
}


// Fungsi untuk memformat angka ke format Rupiah (tetap sama)
function formatRupiah($angka) {
    if (!is_numeric($angka)) {
        return $angka;
    }
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi helper untuk membangun URL pagination (mempertahankan filter dan halaman tabel lain)
function buildPaginationUrl($base_page, $page_var_name, $page_number, $existing_get) {
    $params = array();
    // Pertahankan semua parameter GET yang ada kecuali parameter halaman saat ini
    foreach ($existing_get as $key => $value) {
        if ($key !== $page_var_name) {
            // Gunakan http_build_query untuk handle spasi dll. pada nilai
            $params[] = urlencode($key) . '=' . urlencode($value);
        }
    }
    // Tambahkan parameter halaman yang baru
    $params[] = urlencode($page_var_name) . '=' . urlencode($page_number);

    // Gabungkan semua parameter
    return $base_page . '?' . implode('&', $params);
}

// URL dasar untuk pagination (menggunakan halaman ini sendiri)
$base_pagination_url = htmlspecialchars($_SERVER['PHP_SELF']); // Menggunakan $_SERVER['PHP_SELF'] lebih aman

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rencana Realisasi Tindaklanjut Kamar</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    /* Gabungkan semua aturan CSS di sini */

    /* Aturan untuk main content, sesuaikan margin-left jika lebar sidebar berubah */
    .main-content {
        margin-left: 250px; /* Sesuaikan dengan lebar sidebar */
        padding: 20px;
        transition: margin-left 0.3s ease;
    }

    .sidebar.collapsed + .main-content {
        margin-left: 60px;
    }

    /* Aturan untuk form filter secara keseluruhan */
    form.filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        justify-content: center;
        align-items: flex-end;
        padding: 16px;
        background: #f5f5f5;
        border-radius: 8px;
        max-width: 900px;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .filter-form label { /* Aturan untuk label filter */
        font-weight: 600;
        font-size: 12px; /* Ukuran font label */
        display: block; /* Membuat label berada di barisnya sendiri di atas input */
        margin-bottom: 4px; /* Jarak bawah label */
    }


    /* Aturan untuk setiap grup filter (label + select/input) */
    .filter-form .form-group {
        display: flex;
        flex-direction: column; /* Membuat label di atas select/input */
        flex: 1;
        min-width: 150px;
        max-width: 200px;
    }

    /* Aturan untuk select/input agar mengisi lebar div.form-group */
    .filter-form select,
    .filter-form input[type="text"],
    .filter-form input[type="date"] {
        width: 100%;
        box-sizing: border-box;
        font-size: 12px;
        padding: 6px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    /* Aturan untuk tombol agar tidak memanjang selebar form-group */
    .filter-form .form-group button {
        width: 100%; /* Mengisi penuh lebar container div.form-group */
        margin-top: auto;
        padding: 8px 20px;
        background-color: rgb(7, 80, 86);
        color: white;
        border: none;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s;
        font-size: 12px;
        border-radius: 4px;
    }
     form.filter-form button:hover {
        background-color: #005f5b;
    }


    /* Media query untuk mengatur perilaku di layar kecil */
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
        }
        .sidebar.collapsed + .main-content {
             margin-left: 60px;
        }
        .filter-form .form-group {
            flex-basis: 100%;
            min-width: auto;
            max-width: none;
        }
        .filter-form .form-group button {
            width: 100%;
            align-self: stretch;
        }
        .filter-form {
             margin-left: auto;
             margin-right: auto;
             max-width: 95%;
        }
        /* Pada layar kecil, buat card summary menumpuk vertikal */
        .summary-cards {
            flex-direction: column;
            align-items: center; /* Pusatkan card saat menumpuk */
        }
        .summary-cards .card {
            flex-basis: 100%; /* Card mengambil lebar penuh */
            max-width: 95%; /* Batasi lebar agar tidak terlalu lebar */
        }
    }

    /* Aturan untuk div pembungkus form filter */
    .filter-wrapper {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
        margin-top: 0px;
    }

    /* --- CSS untuk Summary Cards --- */
    .summary-cards {
        display: flex; /* Mengatur card secara horizontal */
        justify-content: center; /* Pusatkan card secara horizontal */
        gap: 20px; /* Jarak antar card */
        margin-top: 20px;
        margin-bottom: 20px;
        flex-wrap: wrap; /* Memungkinkan card pindah baris jika tidak cukup lebar */
    }

    .summary-cards .card {
        flex: 1; /* Memungkinkan card tumbuh dan menyusut */
        min-width: 200px; /* Lebar minimum card */
        max-width: 300px; /* Lebar maksimum card */
        background-color: #fff;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        text-align: center; /* Pusatkan teks di dalam card */
    }

    .summary-cards .card-title {
        font-size: 14px;
        color: #555;
        margin-bottom: 8px;
    }

    .summary-cards .card-value {
        font-size: 24px;
        font-weight: bold;
        color: #007074; /* Warna utama */
    }


    /* Aturan untuk tabel */
    table {
        font-size: 13px;
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px; /* Jarak dari card summary */
        background-color: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 8px 12px;
        text-align: left;
        vertical-align: middle;
    }

     /* Center align untuk kolom No. */
    td:nth-child(1) {
        text-align: center;
    }
     th:nth-child(1) {
        text-align: center;
    }
     /* Right align untuk kolom RAB di Rencana (kolom 7-10) */
    .table-responsive:nth-of-type(1) td:nth-child(7),
    .table-responsive:nth-of-type(1) td:nth-child(8),
    .table-responsive:nth-of-type(1) td:nth-child(9),
    .table-responsive:nth-of-type(1) td:nth-child(10) {
        text-align: right;
    }
    .table-responsive:nth-of-type(1) th:nth-child(7),
    .table-responsive:nth-of-type(1) th:nth-child(8),
    .table-responsive:nth-of-type(1) th:nth-child(9),
    .table-responsive:nth-of-type(1) th:nth-child(10) {
         text-align: center;
    }

    /* Right align untuk kolom RAB di Realisasi (kolom 7-10) */
     .table-responsive:nth-of-type(2) td:nth-child(7),
    .table-responsive:nth-of-type(2) td:nth-child(8),
    .table-responsive:nth-of-type(2) td:nth-child(9),
    .table-responsive:nth-of-type(2) td:nth-child(10) {
        text-align: right;
    }
     .table-responsive:nth-of-type(2) th:nth-child(7),
    .table-responsive:nth-of-type(2) th:nth-child(8),
    .table-responsive:nth-of-type(2) th:nth-child(9),
    .table-responsive:nth-of-type(2) th:nth-child(10) {
         text-align: center;
    }


    th {
        background-color: #007074;
        color: white;
        font-size: 13px;
        font-weight: 600;
        text-transform: capitalize;
    }

    td {
        color: #333;
        font-size: 12.5px;
    }

    h1,
    h2 {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 16px;
        text-align: center;
    }

    /* Style untuk Pagination */
    .pagination {
        margin-top: 20px;
        text-align: center;
    }

    .pagination a {
        display: inline-block;
        padding: 8px 12px;
        margin: 0 4px;
        border: 1px solid #ccc;
        border-radius: 4px;
        text-decoration: none;
        color: #007074;
        background-color: #fff;
        transition: background-color 0.3s, color 0.3s;
    }

    .pagination a:hover {
        background-color: #007074;
        color: white;
    }

    .pagination span.current-page {
        display: inline-block;
        padding: 8px 12px;
        margin: 0 4px;
        border: 1px solid #007074;
        border-radius: 4px;
        background-color: #007074;
        color: white;
        font-weight: bold;
    }

     .pagination span.disabled {
        display: inline-block;
        padding: 8px 12px;
        margin: 0 4px;
        border: 1px solid #eee;
        border-radius: 4px;
        color: #ccc;
        pointer-events: none; /* Non-aktifkan klik */
        background-color: #f9f9f9;
    }


    /* Tambahan untuk pewarnaan sel tabel */
    .status-tidak-bisa {
        color: red;
    }

    .kenyamanan-perlu-perhatian {
        color: red;
    }

    .kelengkapan-perlu-perbaikan {
        color: red;
    }

    /* Aturan untuk mewarnai kolom Aksi (sel <td>-nya) */
    .aksi-cell {
        background-color: rgb(30, 1, 22); /* Contoh: warna abu-abu muda */
    }
</style>
</head>

<body>
<?php
// Asumsikan sidebar dan header UI dimuat dari file di ../UI/
// Misalnya ada file sidebar.php dan header.php
// require_once('../UI/sidebar.php');
// require_once('../UI/header.php');
?>

<div class="main-content">
<h1>Rencana Realisasi Tindaklanjut Kamar</h1>
<?php
$judul_bulan = !empty($filter_month) && isset($bulan_list[(int)$filter_month]) ? $bulan_list[(int)$filter_month] : '';
$judul_tahun = !empty($filter_year) ? $filter_year : '';

if (!empty($judul_bulan) || !empty($judul_tahun)) {
    echo "<h2>Periode: ";
    if (!empty($filter_day)) echo $filter_day . " ";
    if (!empty($judul_bulan)) echo $judul_bulan . " ";
    if (!empty($judul_tahun)) echo $judul_tahun;
    echo "</h2>";
} else {
    echo "<h2>Semua Periode</h2>";
}
?>


<div class="filter-wrapper">
    <form method="GET" action="" class="filter-form">

        <div class="form-group">
            <label for="filter_year">Tahun:</label>
            <select name="filter_year" id="filter_year">
                <option value="">-- Semua Tahun --</option>
                <?php
                // KOREKSI: Mengambil tahun dari database (kolom tahun) agar dinamis
                $yearQuery = "SELECT DISTINCT tahun FROM tabel_tindak_lanjut WHERE tahun IS NOT NULL ORDER BY tahun DESC";
                $yearResult = $conn->query($yearQuery);
                if ($yearResult->num_rows > 0) {
                    while ($row = $yearResult->fetch_assoc()) {
                        $year_value = htmlspecialchars($row['tahun']);
                        $sel = ($filter_year === $year_value) ? "selected" : "";
                        echo "<option value='" . $year_value . "' $sel>" . $year_value . "</option>";
                    }
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="filter_month">Bulan:</label>
            <select name="filter_month" id="filter_month">
                <option value="">-- Semua Bulan --</option>
                <?php
                for ($m = 1; $m <= 12; $m++) {
                    $sel = ((string)$filter_month === (string)$m) ? "selected" : "";
                    $nama_bulan = $bulan_list[$m];
                    echo "<option value='$m' $sel>$nama_bulan</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="filter_site">Nama Gedung:</label>
            <select name="filter_site" id="filter_site">
                <option value="">-- Semua Gedung --</option>
                <?php
                $siteQuery = "SELECT DISTINCT site FROM data_asset ORDER BY site";
                $siteResult = $conn->query($siteQuery);

                if ($siteResult === FALSE) {
                     die("Error fetching sites: " . $conn->error);
                }

                if ($siteResult->num_rows > 0) {
                    while ($row = $siteResult->fetch_assoc()) {
                        $site_value = htmlspecialchars($row['site']);
                        $sel = ($filter_site === $site_value) ? "selected" : "";
                        echo "<option value='" . $site_value . "' $sel>" . $site_value . "</option>";
                    }
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="filter_id_name">Nama Kamar/Kelas:</label>
            <select name="filter_id_name" id="filter_id_name">
                <option value="">-- Semua Kamar --</option>
            </select>
            
        </div>

        <div class="form-group">
            <button type="submit">Terapkan Filter</button>
        </div>
    </form>
</div>

<div class="summary-cards">
    <div class="card">
        <div class="card-title">Jumlah Rencana Perbaikan</div>
        <div class="card-value"><?php echo $total_records_rencana; ?></div>
    </div>
    <div class="card">
        <div class="card-title">Jumlah Realisasi Perbaikan</div>
        <div class="card-value"><?php echo $total_records_realisasi; ?></div>
    </div>
    <div class="card">
        <div class="card-title">Persentase Realisasi vs Rencana</div>
        <div class="card-value"><?php echo $formatted_percentage; ?></div>
    </div>
</div>
<div class="table-responsive">
    <h2>Tabel Rencana</h2>
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kamar</th>
                <th>Rencana Tanggal Perbaikan</th>
                <th>Rencana Perbaikan Sipil</th>
                <th>Rencana Perbaikan Umum</th>
                <th>Rencana Perbaikan Lain-Lain</th>
                <th>Rencana RAB Sipil</th>
                <th>Rencana RAB Umum</th>
                <th>Rencana RAB Lain-Lain</th>
                <th>Total RAB</th>
                <th>Status Tindaklanjut</th> </tr>
        </thead>
<tbody>
            <?php
            if ($resultRencana->num_rows > 0) {
                // Nomor urut dimulai dari offset + 1
                $nomor = $offset_rencana + 1;

                // Inisialisasi total penjumlahan (untuk halaman ini)
                $sum_rab_sipil = 0;
                $sum_rab_umum  = 0;
                $sum_rab_lain  = 0;
                $sum_total     = 0;

                // --- Anda bisa menambahkan query terpisah di sini untuk menghitung total RAB SELURUH data jika diinginkan ---
                /*
                $sqlSumAllRencana = "SELECT
                                                SUM(t.rencana_rab_sipil) AS total_sipil_all,
                                                SUM(t.rencana_rab_umum) AS total_umum_all,
                                                SUM(t.rencana_rab_lain_lain) AS total_lain_all
                                                FROM tabel_tindak_lanjut t LEFT JOIN data_asset d ON t.id_name = d.id_name"
                                                . $whereRencana;
                $resultSumAllRencana = $conn->query($sqlSumAllRencana);
                 $sum_all_rencana = $resultSumAllRencana->fetch_assoc();
                $total_rab_all_rencana = $sum_all_rencana['total_sipil_all'] + $sum_all_rencana['total_umum_all'] + $sum_all_rencana['total_lain_all'];
                */
                // --- Akhir query total seluruh data (opsional) ---


                while ($row = $resultRencana->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $nomor++ . "</td>"; // Tampilkan nomor urut dan increment

                    echo "<td>" . htmlspecialchars($row['id_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['rencana_tanggal_perbaikan']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['rencana_perbaikan_sipil']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['rencana_perbaikan_umum']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['rencana_perbaikan_lain_lain']) . "</td>";

                    $rab_sipil = floatval($row['rencana_rab_sipil']);
                    $rab_umum  = floatval($row['rencana_rab_umum']);
                    $rab_lain  = floatval($row['rencana_rab_lain_lain']);
                    $total = $rab_sipil + $rab_umum + $rab_lain;

                    echo "<td>" . formatRupiah($rab_sipil) . "</td>";
                    echo "<td>" . formatRupiah($rab_umum) . "</td>";
                    echo "<td>" . formatRupiah($rab_lain) . "</td>";
                    echo "<td>" . formatRupiah($total) . "</td>";
                    
                    // Display Status Tindaklanjut
                    $status_tl_rencana = !empty($row['status_tl']) ? htmlspecialchars($row['status_tl']) : 'Belum Ditindaklanjuti';
                    echo "<td>" . $status_tl_rencana . "</td>";

                    // Akumulasi untuk summary (hanya menghitung yang TAMPIL di halaman ini)
                    $sum_rab_sipil += $rab_sipil;
                    $sum_rab_umum  += $rab_umum;
                    $sum_rab_lain  += $rab_lain;
                    $sum_total     += $total;

                    echo "</tr>";
                }

                // Baris Total untuk data yang ditampilkan di halaman ini
                echo "<tr style='font-weight:bold;'>";
                echo "<td colspan='6' style='text-align:right;'>Total Halaman Ini:</td>";
                echo "<td>" . formatRupiah($sum_rab_sipil) . "</td>";
                echo "<td>" . formatRupiah($sum_rab_umum) . "</td>";
                echo "<td>" . formatRupiah($sum_rab_lain) . "</td>";
                echo "<td>" . formatRupiah($sum_total) . "</td>";
                echo "<td></td>"; // Empty cell for Status Tindaklanjut
                echo "</tr>";

                 /*
                 // Contoh menampilkan total seluruh data (jika query SUM terpisah dijalankan)
                 if (isset($total_rab_all_rencana)):
                     echo "<tr style='font-weight:bold; background-color: #e9e9e9;'>";
                     echo "<td colspan='6' style='text-align:right;'>Total Seluruh Data:</td>";
                     echo "<td>" . formatRupiah($sum_all_rencana['total_sipil_all']) . "</td>";
                     echo "<td>" . formatRupiah($sum_all_rencana['total_umum_all']) . "</td>";
                     echo "<td>" . formatRupiah($sum_all_rencana['total_lain_all']) . "</td>";
                     echo "<td>" . formatRupiah($total_rab_all_rencana) . "</td>";
                     echo "</tr>";
                 endif;
                 */


            } else {
                 // Colspan = jumlah kolom header = 11 (10 + 1 for new column)
                echo "<tr><td colspan='11'>Tidak ada data rencana yang sesuai dengan filter atau di halaman ini.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="pagination">
        <?php if ($total_pages_rencana > 1): ?>
            <?php
            // Ambil semua parameter GET yang ada kecuali parameter halaman rencana
            $existing_get_params = $_GET;
            // Jangan sertakan parameter halaman rencana saat membangun URL base
            unset($existing_get_params['page_rencana']);
            // Pastikan parameter halaman realisasi tetap ada
            $existing_get_params['page_realisasi'] = $page_realisasi;


            // Link ke halaman sebelumnya
            if ($page_rencana > 1) {
                $prev_page = $page_rencana - 1;
                $url = buildPaginationUrl($base_pagination_url, 'page_rencana', $prev_page, $existing_get_params);
                echo "<a href='{$url}'>&laquo; Sebelumnya</a> ";
            } else {
                 echo "<span class='disabled'>&laquo; Sebelumnya</span> ";
            }

            // Tampilkan link halaman (misalnya 1 2 3 ... N)
            // Bisa ditambahkan logika untuk hanya menampilkan beberapa halaman di sekitar halaman saat ini
            $start_page = max(1, $page_rencana - 2);
            $end_page = min($total_pages_rencana, $page_rencana + 2);

            if ($start_page > 1) {
                 $url_first = buildPaginationUrl($base_pagination_url, 'page_rencana', 1, $existing_get_params);
                 echo "<a href='{$url_first}'>1</a> ";
                 if ($start_page > 2) echo "<span>...</span> ";
            }

            for ($i = $start_page; $i <= $end_page; $i++) {
                if ($i == $page_rencana) {
                    echo "<span class='current-page'>{$i}</span> ";
                } else {
                    $url = buildPaginationUrl($base_pagination_url, 'page_rencana', $i, $existing_get_params);
                    echo "<a href='{$url}'>{$i}</a> ";
                }
            }

             if ($end_page < $total_pages_rencana) {
                 if ($end_page < $total_pages_rencana - 1) echo "<span>...</span> ";
                 $url_last = buildPaginationUrl($base_pagination_url, 'page_rencana', $total_pages_rencana, $existing_get_params);
                 echo "<a href='{$url_last}'>{$total_pages_rencana}</a> ";
             }

            // Link ke halaman berikutnya
            if ($page_rencana < $total_pages_rencana) {
                $next_page = $page_rencana + 1;
                $url = buildPaginationUrl($base_pagination_url, 'page_rencana', $next_page, $existing_get_params);
                echo "<a href='{$url}'>Berikutnya &raquo;</a> ";
            } else {
                 echo "<span class='disabled'>Berikutnya &raquo;</span> ";
            }
            ?>
        <?php endif; ?>
        <?php if ($total_records_rencana > 0): ?>
            <p>Menampilkan <?php echo min($limit, $resultRencana->num_rows); ?> dari <?php echo $total_records_rencana; ?> entri</p>
        <?php endif; ?>
    </div>
</div>

<div class="table-responsive">
    <h2>Tabel Realisasi</h2>
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kamar</th>
                <th>Tanggal Realisasi Perbaikan</th>
                <th>Realisasi Perbaikan Sipil</th>
                <th>Realisasi Perbaikan Umum</th>
                <th>Realisasi Perbaikan Lain-Lain</th>
                <th>Realisasi RAB Sipil</th>
                <th>Realisasi RAB Umum</th>
                <th>Realisasi RAB Lain-Lain</th>
                <th>Total RAB</th>
                <th>Status Tindaklanjut</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($resultRealisasi->num_rows > 0) {
                 $nomor = $offset_realisasi + 1;

                 $sum_rab_sipil_r = 0;
                 $sum_rab_umum_r  = 0;
                 $sum_rab_lain_r  = 0;
                 $sum_total_r     = 0;

                 while ($row = $resultRealisasi->fetch_assoc()) {
                     echo "<tr>";
                     echo "<td>" . $nomor++ . "</td>";
                     echo "<td>" . htmlspecialchars($row['id_name']) . "</td>";
                     echo "<td>" . htmlspecialchars($row['tanggal_realisasi_perbaikan']) . "</td>";
                     echo "<td>" . htmlspecialchars($row['realisasi_perbaikan_sipil']) . "</td>";
                     echo "<td>" . htmlspecialchars($row['realisasi_perbaikan_umum']) . "</td>";
                     echo "<td>" . htmlspecialchars($row['realisasi_perbaikan_lain_lain']) . "</td>";

                     $rab_sipil_r = floatval($row['realisasi_rab_sipil']);
                     $rab_umum_r  = floatval($row['realisasi_rab_umum']);
                     $rab_lain_r  = floatval($row['realisasi_rab_lain_lain']);
                     $total_r = $rab_sipil_r + $rab_umum_r + $rab_lain_r;
                     
                     echo "<td>" . formatRupiah($rab_sipil_r) . "</td>";
                     echo "<td>" . formatRupiah($rab_umum_r) . "</td>";
                     echo "<td>" . formatRupiah($rab_lain_r) . "</td>";
                     echo "<td>" . formatRupiah($total_r) . "</td>";
                     
                     // Display Status Tindaklanjut
                     $status_tl_realisasi = !empty($row['status_tl']) ? htmlspecialchars($row['status_tl']) : '-';
                     echo "<td>" . $status_tl_realisasi . "</td>";

                     // Akumulasi untuk summary
                     $sum_rab_sipil_r += $rab_sipil_r;
                     $sum_rab_umum_r  += $rab_umum_r;
                     $sum_rab_lain_r  += $rab_lain_r;
                     $sum_total_r     += $total_r;

                     echo "</tr>";
                 }
                 // Baris Total untuk data yang ditampilkan di halaman ini
                 echo "<tr style='font-weight:bold;'>";
                 echo "<td colspan='6' style='text-align:right;'>Total Halaman Ini:</td>";
                 echo "<td>" . formatRupiah($sum_rab_sipil_r) . "</td>";
                 echo "<td>" . formatRupiah($sum_rab_umum_r) . "</td>";
                 echo "<td>" . formatRupiah($sum_rab_lain_r) . "</td>";
                 echo "<td>" . formatRupiah($sum_total_r) . "</td>";
                 echo "<td></td>";
                 echo "</tr>";


             } else {
                 // Colspan = jumlah kolom header = 11
                 echo "<tr><td colspan='11'>Tidak ada data realisasi yang sesuai dengan filter atau di halaman ini.</td></tr>";
             }
             ?>
        </tbody>
    </table>

     <div class="pagination">
        <?php if ($total_pages_realisasi > 1): ?>
            <?php
            $existing_get_params = $_GET;
            unset($existing_get_params['page_realisasi']);
            $existing_get_params['page_rencana'] = $page_rencana;


            if ($page_realisasi > 1) {
                $prev_page = $page_realisasi - 1;
                $url = buildPaginationUrl($base_pagination_url, 'page_realisasi', $prev_page, $existing_get_params);
                echo "<a href='{$url}'>&laquo; Sebelumnya</a> ";
            } else {
                 echo "<span class='disabled'>&laquo; Sebelumnya</span> ";
            }

            $start_page = max(1, $page_realisasi - 2);
            $end_page = min($total_pages_realisasi, $page_realisasi + 2);

            if ($start_page > 1) {
                 $url_first = buildPaginationUrl($base_pagination_url, 'page_realisasi', 1, $existing_get_params);
                 echo "<a href='{$url_first}'>1</a> ";
                 if ($start_page > 2) echo "<span>...</span> ";
            }

            for ($i = $start_page; $i <= $end_page; $i++) {
                if ($i == $page_realisasi) {
                    echo "<span class='current-page'>{$i}</span> ";
                } else {
                    $url = buildPaginationUrl($base_pagination_url, 'page_realisasi', $i, $existing_get_params);
                    echo "<a href='{$url}'>{$i}</a> ";
                }
            }

             if ($end_page < $total_pages_realisasi) {
                 if ($end_page < $total_pages_realisasi - 1) echo "<span>...</span> ";
                 $url_last = buildPaginationUrl($base_pagination_url, 'page_realisasi', $total_pages_realisasi, $existing_get_params);
                 echo "<a href='{$url_last}'>{$total_pages_realisasi}</a> ";
             }


            // Link ke halaman berikutnya
            if ($page_realisasi < $total_pages_realisasi) {
                $next_page = $page_realisasi + 1;
                $url = buildPaginationUrl($base_pagination_url, 'page_realisasi', $next_page, $existing_get_params);
                echo "<a href='{$url}'>Berikutnya &raquo;</a> ";
            } else {
                 echo "<span class='disabled'>Berikutnya &raquo;</span> ";
            }
            ?>
        <?php endif; ?>
        <?php if ($total_records_realisasi > 0): ?>
            <p>Menampilkan <?php echo min($limit, $resultRealisasi->num_rows); ?> dari <?php echo $total_records_realisasi; ?> entri</p>
        <?php endif; ?>
    </div>
</div>

</div>
</body>

<script>
    // Dapatkan elemen dropdown Nama Gedung dan Nama Kamar
    const filterSiteSelect = document.getElementById('filter_site');
    const filterIdNameSelect = document.getElementById('filter_id_name');

    // Fungsi untuk memuat Nama Kamar berdasarkan Nama Gedung yang dipilih
    function loadIdNames(selectedSite) {
        // Menampilkan status "Memuat..." saat proses berlangsung
        filterIdNameSelect.innerHTML = '<option value="">-- Memuat Kamar --</option>'; 

        let url = 'get_id_names.php';
        if (selectedSite !== "") {
            url += '?site=' + encodeURIComponent(selectedSite);
        }

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Jaringan tidak responsif');
                }
                return response.json();
            })
            .then(data => {
                // Setelah data diterima, reset opsi dan tambahkan data baru
                filterIdNameSelect.innerHTML = '<option value="">-- Semua Kamar --</option>';

                // Tambahkan opsi Nama Kamar dari data yang diterima
                data.forEach(function(item) {
                    const option = document.createElement('option');
                    option.value = item.id_name;
                    option.textContent = item.id_name;
                    filterIdNameSelect.appendChild(option);
                });

                // Pertahankan nilai filter_id_name yang sudah ada dari PHP (jika ada)
                const currentIdName = '<?php echo $filter_id_name; ?>';
                if (currentIdName) {
                    const optionToSelect = filterIdNameSelect.querySelector(`option[value="${currentIdName}"]`);
                    if (optionToSelect) {
                        optionToSelect.selected = true;
                    }
                }
            })
            .catch(error => {
                console.error('Error fetching ID Names:', error);
                // Menampilkan status "Gagal memuat" jika terjadi error
                filterIdNameSelect.innerHTML = '<option value="">-- Gagal memuat Kamar --</option>';
            });
    }

    // Tambahkan event listener ke dropdown Nama Gedung
    // Ini akan memanggil fungsi loadIdNames setiap kali pilihan Nama Gedung berubah
    filterSiteSelect.addEventListener('change', function() {
        loadIdNames(this.value);
    });

    // Jalankan saat DOMContentLoaded untuk memastikan Nama Kamar dimuat dengan benar
    // Ini penting jika halaman dimuat dengan filter Nama Gedung yang sudah ada di URL
    document.addEventListener('DOMContentLoaded', function() {
        if (filterSiteSelect.value !== "" || '<?php echo $filter_id_name; ?>' !== "") {
            loadIdNames(filterSiteSelect.value);
        }
    });
</script>
</html>