<?php
// rencana_realisasi_tl.php
// Load UI components
foreach (glob("../UI/*.php") as $uiFile) {
include_once($uiFile);
}
$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
die("Koneksi gagal: " . $conn->connect_error);
}
$bulan_list = [
1=>"Januari",2=>"Februari",3=>"Maret",4=>"April",5=>"Mei",6=>"Juni",7=>"Juli",8=>"Agustus",9=>"September",10=>"Oktober",11=>"November",12=>"Desember"
];
// Ambil nilai filter dari parameter GET
$filter_year= isset($_GET['filter_year'])? $conn->real_escape_string($_GET['filter_year']): '';
$filter_month= isset($_GET['filter_month'])? $conn->real_escape_string($_GET['filter_month']):'';
$filter_day= isset($_GET['filter_day'])? $conn->real_escape_string($_GET['filter_day']): '';
$filter_id_name = isset($_GET['filter_id_name'])? $conn->real_escape_string($_GET['filter_id_name']) : '';
$filter_site= isset($_GET['filter_site'])? $conn->real_escape_string($_GET['filter_site']): '';
$filter_category = isset($_GET['filter_category'])? $conn->real_escape_string($_GET['filter_category']) : ''; // Tambah filter category

// --- Visibility Flags ---
$show_rencana_table = false;
$show_realisasi_form = false;
$show_realisasi_table = false;

// Determine if any main filter is active (excluding pagination and prefill/show flags)
$main_filters_active = false;
foreach ($_GET as $key => $value) {
if (!in_array($key, ['page_rencana', 'page_realisasi', 'prefill_id_name', 'show_realisasi_table', 'tindak_lanjut_id']) && !empty($value)) {
    $main_filters_active = true;
    break;
  }
}

if ($main_filters_active) {
  $show_rencana_table = true;
}

if (isset($_GET['prefill_id_name']) && !empty($_GET['prefill_id_name'])) {
  $show_realisasi_form = true;
  $show_rencana_table = true; // Rencana table should also be visible if form is shown
}

if (isset($_GET['show_realisasi_table']) && $_GET['show_realisasi_table'] === 'true') {
  $show_realisasi_table = true;
  $show_rencana_table = true; // Rencana table should also be visible if realisasi table is shown
}

// Pagination settings
$limit = 5; // Number of records per page

// Current page for Rencana table
$page_rencana = isset($_GET['page_rencana']) ? (int)$_GET['page_rencana'] : 1;
if ($page_rencana < 1) $page_rencana = 1;
$offset_rencana = ($page_rencana - 1) * $limit;

// Current page for Realisasi table
$page_realisasi = isset($_GET['page_realisasi']) ? (int)$_GET['page_realisasi'] : 1;
if ($page_realisasi < 1) $page_realisasi = 1;
$offset_realisasi = ($page_realisasi - 1) * $limit;


// --- Query Tabel Rencana ---
// Modified to include status_tl and filter for NULL/empty/On Progress
$sqlRencana = "SELECT t.* FROM tabel_tindak_lanjut t
        LEFT JOIN data_asset d ON t.id_name = d.id_name
        WHERE (t.status_tl IS NULL OR t.status_tl = '' OR t.status_tl = 'On Progress')";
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
if (!empty($filter_category)) { // Tambah kondisi filter category
  $conditionsRencana[] = "d.category = '$filter_category'";
}
if (count($conditionsRencana) > 0) {
  $sqlRencana .= " AND " . implode(" AND ", $conditionsRencana); // Changed WHERE to AND here
}

// Get total records for Rencana table (for pagination)
$sqlCountRencana = "SELECT COUNT(*) AS total FROM tabel_tindak_lanjut t
            LEFT JOIN data_asset d ON t.id_name = d.id_name
            WHERE (t.status_tl IS NULL OR t.status_tl = '' OR t.status_tl = 'On Progress')"; // Add status_tl filter
if (count($conditionsRencana) > 0) {
  $sqlCountRencana .= " AND " . implode(" AND ", $conditionsRencana); // Changed WHERE to AND here
}
$resultCountRencana = $conn->query($sqlCountRencana);
$totalRecordsRencana = $resultCountRencana->fetch_assoc()['total'];
$totalPagesRencana = ceil($totalRecordsRencana / $limit);

$sqlRencana .= " LIMIT $limit OFFSET $offset_rencana";
$resultRencana = $conn->query($sqlRencana);


// --- Query Tabel Realisasi ---
// Ambil baris yang memiliki nilai pada tanggal_realisasi_perbaikan
// Modified to filter for status_tl = 'On Progress' or 'Selesai'
$sqlRealisasi = "SELECT t.* FROM tabel_tindak_lanjut t
         LEFT JOIN data_asset d ON t.id_name = d.id_name
         WHERE t.tanggal_realisasi_perbaikan IS NOT NULL
         AND (t.status_tl = 'On Progress' OR t.status_tl = 'Selesai')"; // Add status_tl filter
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
if (!empty($filter_category)) { // Tambah kondisi filter category
  $conditionsRealisasi[] = "d.category = '$filter_category'";
}
if (count($conditionsRealisasi) > 0) {
  $sqlRealisasi .= " AND " . implode(" AND ", $conditionsRealisasi);
}

// Get total records for Realisasi table (for pagination)
$sqlCountRealisasi = "SELECT COUNT(*) AS total FROM tabel_tindak_lanjut t
             LEFT JOIN data_asset d ON t.id_name = d.id_name
             WHERE t.tanggal_realisasi_perbaikan IS NOT NULL
             AND (t.status_tl = 'On Progress' OR t.status_tl = 'Selesai')"; // Add status_tl filter
if (count($conditionsRealisasi) > 0) {
  $sqlCountRealisasi .= " AND " . implode(" AND ", $conditionsRealisasi);
}
$resultCountRealisasi = $conn->query($sqlCountRealisasi);
$totalRecordsRealisasi = $resultCountRealisasi->fetch_assoc()['total'];
$totalPagesRealisasi = ceil($totalRecordsRealisasi / $limit);

$sqlRealisasi .= " LIMIT $limit OFFSET $offset_realisasi";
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

// Query untuk mendapatkan daftar kategori unik
$category_list = [];
$category_query = $conn->query("SELECT DISTINCT category FROM data_asset ORDER BY category ASC");
if ($category_query) {
  while ($row = $category_query->fetch_assoc()) {
    $category_list[] = $row['category'];
  }
}


// Fungsi untuk memformat angka ke format Rupiah
function formatRupiah($angka) {
  if (!is_numeric($angka)) {
    return $angka;
  }
  return "Rp " . number_format($angka, 0, ',', '.');
}

// Function to generate pagination links
function generatePaginationLinks($totalPages, $currentPage, $paramName) {
  $links = '';
  $currentQuery = $_GET; // Get all current GET parameters

  if ($currentPage > 1) {
    $currentQuery[$paramName] = $currentPage - 1;
    $links .= '<a href="?' . http_build_query($currentQuery) . '">&laquo; Previous</a> ';
  }

  for ($i = 1; $i <= $totalPages; $i++) {
    $currentQuery[$paramName] = $i;
    $activeClass = ($i == $currentPage) ? 'active' : '';
    $links .= '<a class="' . $activeClass . '" href="?' . http_build_query($currentQuery) . '">' . $i . '</a> ';
  }

  if ($currentPage < $totalPages) {
    $currentQuery[$paramName] = $currentPage + 1;
    $links .= '<a href="?' . http_build_query($currentQuery) . '">Next &raquo;</a>';
  }
  return $links;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rencana Realisasi Tindaklanjut</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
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
  display: flex; /* Mengatur item di dalamnya (div.form-group) secara horizontal */
  flex-wrap: wrap; /* Memungkinkan item pindah ke baris baru jika lebar tidak cukup */
  gap: 16px; /* Memberi jarak antar item (baik horizontal maupun vertikal saat wrap) */
  justify-content: center; /* Mengatur perataan item di baris (opsional, bisa flex-start) */
  align-items: flex-end; /* Penting: Selaraskan item (div.form-group) ke bagian bawah baris. Ini membuat tombol sejajar dengan dropdown yang lebih tinggi. */
  /* ... aturan styling lain seperti padding, border-radius, background, box-shadow ... */
  padding: 16px; /* Contoh padding */
  background: #f5f5f5; /* Contoh background */
  border-radius: 8px; /* Contoh border-radius */
  max-width: 900px; /* Contoh lebar maksimum form filter */
  width: 100%; /* Mengisi lebar yang tersedia hingga max-width */
  margin-left: auto; /* Untuk menengahkan form jika lebar kurang dari max-width */
  margin-right: auto; /* Untuk menengahkan form jika lebar kurang dari max-width */
}

/* Aturan untuk setiap grup filter (label + select/input) */
.filter-form .form-group {
  display: flex; /* Mengatur label dan select di dalamnya (vertikal) */
  flex-direction: column; /* Membuat label di atas select/input */
  flex: 1; /* Memungkinkan form-group tumbuh dan menyusut */
  min-width: 150px; /* Lebar minimum untuk setiap kolom filter sebelum wrapping terjadi */
  max-width: 200px; /* Lebar maksimum untuk setiap kolom filter */
  /* ... aturan styling lain seperti margin-bottom pada label ... */
}

/* Aturan untuk select/input agar mengisi lebar div.form-group */
.filter-form select,
.filter-form input[type="text"],
.filter-form input[type="date"] {
  width: 100%; /* Mengisi penuh lebar container div.form-group */
  box-sizing: border-box; /* Agar padding/border tidak menambah lebar */
  /* ... aturan styling font-size, padding, border-radius, border ... */
}

/* Aturan untuk tombol agar tidak memanjang selebar form-group */
.filter-form .form-group button {
  width: auto; /* Biarkan lebar tombol sesuai kontennya */
  align-self: flex-start; /* Selaraskan tombol ke kiri dalam form-group-nya */
  /* Atau gunakan align-self: center; atau align-self: flex-end; */
  /* Jika align-items: flex-end; di form.filter-form, maka margin-top: auto; pada tombol akan mendorongnya ke bawah */
  margin-top: auto; /* Penting untuk menyejajarkan tombol ke dasar jika align-items: flex-end; di form induk */
  /* ... aturan styling button lain ... */
  padding: 8px 20px; /* Contoh padding tombol */
}

/* Media query untuk mengatur perilaku di layar kecil */
@media (max-width: 768px) {
  .filter-form .form-group {
    flex-basis: 100%; /* Di layar sempit, setiap filter mengambil satu baris penuh */
    min-width: auto; /* Reset min-width */
    max-width: none; /* Reset max-width */
 }
 .filter-form .form-group button {
    width: 100%; /* Tombol juga mengambil lebar penuh */
    align-self: stretch; /* Regangkan tombol */
 }
}
  /* Aturan untuk div pembungkus form filter */
 .filter-wrapper {
      display: flex;
      justify-content: center;
      margin-bottom: 0px;margin-top: 0px;
    }
    form.filter-form {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
      background: #f5f5f5;
      padding: 16px;
      border-radius: 8px;
      max-width: 720px;
      width: 100%;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    form.filter-form label {
      font-weight: 600;font-size: 12px;
    }
    form.filter-form select,
    form.filter-form button {
      font-size: 12px;
      padding: 6px;
      border-radius: 4px;
      border: 1px solid #ccc;
      width: 100%;
    }
    form.filter-form button {
      background-color: rgb(7, 80, 86);
      color: white;
      border: none;
      font-weight: 500;
    }
    .filter-form .form-group {
      flex: 1;
      min-width: 160px;
    }

  table {
    font-size: 13px;
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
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

  

  button[type="submit"] {
    background-color: #007074;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 11px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  button[type="submit"]:hover {
    background-color: #005f5b;
  }

  select {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 11px;
    margin-right: 10px;
  }

  h1,
  h2 {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 16px;
    text-align: center; /* Sudah ditambahkan sebelumnya */
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @media (max-width: 768px) {
    .main-content {
      margin-left: 60px;
    }
     /* Di layar kecil, filter-form mungkin perlu disesuaikan margin-nya jika tidak ada sidebar */
     .filter-form {
       margin-left: auto;
       margin-right: auto;
       /* Mungkin perlu max-width yang berbeda di layar kecil */
       max-width: 95%; /* Contoh */
     }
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
  .pagination {
    display: flex;
    justify-content: center;
    padding: 20px 0;
  }
  .pagination a {
    color: #007074;
    padding: 8px 16px;
    text-decoration: none;
    border: 1px solid #ddd;
    margin: 0 4px;
    border-radius: 4px;
  }
  .pagination a.active {
    background-color: #007074;
    color: white;
    border: 1px solid #007074;
  }
  .pagination a:hover:not(.active) {
    background-color: #f2f2f2;
  }
</style>
</head>

<body>
<div class="main-content">
<h1>Rencana Realisasi Tindaklanjut Bulan </h1>

<div class="filter-wrapper">
  <form method="GET" action="rencana_realisasi_tl.php" class="filter-form">

    <div class="form-group">
    <label for="filter_year">Tahun:</label>
    <select name="filter_year" id="filter_year">
      <option value="">-- All Years --</option>
      <?php
      for ($y = 2023; $y <= date('Y'); $y++) {
        $sel = ($filter_year == $y) ? "selected" : "";
        echo "<option value='$y' $sel>$y</option>";
      }
      ?>
    </select>
    </div>
      <div class="form-group">
  <label for="filter_month">Bulan:</label>
  <select name="filter_month" id="filter_month">
    <option value="">-- All Months --</option>
    <?php
    for ($m = 1; $m <= 12; $m++) {
      // Tentukan apakah opsi ini terpilih
      $sel = ($filter_month == $m) ? "selected" : "";

      // Dapatkan nama bulan dari array $bulan_list
      $nama_bulan = $bulan_list[$m];

      // Cetak opsi dengan value angka bulan ($m) dan teks nama bulan ($nama_bulan)
      echo "<option value='$m' $sel>$nama_bulan</option>";
    }
    ?>
  </select>
</div>
      <div class="form-group">
    <label for="filter_day">Tanggal:</label>
    <select name="filter_day" id="filter_day">
      <option value="">-- All Days --</option>
      <?php
      for ($d = 1; $d <= 31; $d++) {
        $sel = ($filter_day == $d) ? "selected" : "";
        echo "<option value='$d' $sel>$d</option>";
      }
      ?>
    </select>
    </div>
    <div class="form-group">
    <label for="filter_site">Nama Gedung:</label>
    <select name="filter_site" id="filter_site">
      <option value="">-- All Sites --</option>
      <?php
      // Assume $conn is your mysqli connection object
      // Assume $filter_site and $filter_id_name are already defined
      // e.g., $filter_site = isset($_GET['filter_site']) ? $_GET['filter_site'] : '';
      // e.g., $filter_id_name = isset($_GET['filter_id_name']) ? $_GET['filter_id_name'] : '';

      $siteQuery = "SELECT DISTINCT site FROM data_asset";
      $siteResult = $conn->query($siteQuery);
      if ($siteResult && $siteResult->num_rows > 0) { // Added check for $siteResult to be not false
        while ($row = $siteResult->fetch_assoc()) {
          $sel = (isset($filter_site) && $filter_site == $row['site']) ? "selected" : ""; // Added isset check for $filter_site
          echo "<option value='" . htmlspecialchars($row['site']) . "' $sel>" . htmlspecialchars($row['site']) . "</option>"; // Added htmlspecialchars for security
        }
      }
      ?>
    </select>
    </div>
    <div class="form-group">
     <label for="filter_id_name">Nama Kamar:</label>
    <select name="filter_id_name" id="filter_id_name">
      <option value="">-- All ID Names --</option>
      <?php
      // Corrected query for id_name:
      // - Used $filter_site to filter id_name
      // - Added quotes around the site value in the WHERE clause
      // - Used prepared statements or mysqli_real_escape_string for security if filtering is applied
      // - Added error checking for the query execution
      $idQuery = "SELECT DISTINCT id_name FROM data_asset";
      $params = [];
      $types = '';

      if (!empty($filter_site)) {
        $idQuery .= " WHERE site = ?";
        $params[] = $filter_site;
        $types .= 's';
      }

      $stmt = $conn->prepare($idQuery);
      if ($stmt) {
        if (!empty($params)) {
          $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $idResult = $stmt->get_result();

        if ($idResult && $idResult->num_rows > 0) { // Added check for $idResult to be not false
          while ($row = $idResult->fetch_assoc()) {
            $sel = (isset($filter_id_name) && $filter_id_name == $row['id_name']) ? "selected" : ""; // Added isset check for $filter_id_name
            echo "<option value='" . htmlspecialchars($row['id_name']) . "' $sel>" . htmlspecialchars($row['id_name']) . "</option>"; // Added htmlspecialchars for security
          }
        }
        $stmt->close();
      } else {
        // Handle prepare error if necessary
        echo "<option value=''>Error preparing statement: " . htmlspecialchars($conn->error) . "</option>";
      }
      ?>
    </select>
    </div>
    
    <br><br>
    <button type="submit">Apply Filters</button>
  </form>
</div>


<?php if ($show_rencana_table) { ?>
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
        <th>Status Tindaklanjut</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($resultRencana && $resultRencana->num_rows > 0) {
        $nomor = $offset_rencana + 1; // Inisialisasi nomor urut dengan offset
        $sum_rab_sipil = 0;
        $sum_rab_umum = 0;
        $sum_rab_lain = 0;
        $sum_total = 0;

        while ($row = $resultRencana->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . $row['Nomor'] . "</td>"; // Menggunakan kolom 'Nomor' dari database
          echo "<td>" . htmlspecialchars($row['id_name']) . "</td>";
          echo "<td>" . htmlspecialchars($row['rencana_tanggal_perbaikan']) . "</td>";
          echo "<td>" . htmlspecialchars($row['rencana_perbaikan_sipil']) . "</td>";
          echo "<td>" . htmlspecialchars($row['rencana_perbaikan_umum']) . "</td>";
          echo "<td>" . htmlspecialchars($row['rencana_perbaikan_lain_lain']) . "</td>";

          $rab_sipil = floatval($row['rencana_rab_sipil']);
          $rab_umum = floatval($row['rencana_rab_umum']);
          $rab_lain = floatval($row['rencana_rab_lain_lain']);
          $total = $rab_sipil + $rab_umum + $rab_lain;

          echo "<td>" . formatRupiah($rab_sipil) . "</td>";
          echo "<td>" . formatRupiah($rab_umum) . "</td>";
          echo "<td>" . formatRupiah($rab_lain) . "</td>";
          echo "<td>" . formatRupiah($total) . "</td>";
          // Display status_tl, default to "Belum Ditindaklanjuti" if empty/NULL
          $status_tl_rencana = empty($row['status_tl']) ? 'Belum Ditindaklanjuti' : htmlspecialchars($row['status_tl']);
          echo "<td>" . $status_tl_rencana . "</td>"; // New column data
          // Action button
          $current_filters = array_diff_key($_GET, array_flip(['prefill_id_name', 'page_rencana', 'page_realisasi', 'show_realisasi_table', 'tindak_lanjut_id']));
          $query_params = http_build_query(array_merge($current_filters, ['prefill_id_name' => $row['id_name'], 'tindak_lanjut_id' => $row['Nomor']]));
          echo "<td><a href='?" . $query_params . "#form_realisasi_section' class='btn-action'>Input Tindaklanjut</a></td>";

          $sum_rab_sipil += $rab_sipil;
          $sum_rab_umum += $rab_umum;
          $sum_rab_lain += $rab_lain;
          $sum_total += $total;

          echo "</tr>";
        }

        echo "<tr style='font-weight:bold;'>";
        echo "<td colspan='6' style='text-align:center;'>Total Keseluruhan Rencana (Halaman Ini)</td>";
        echo "<td>" . formatRupiah($sum_rab_sipil) . "</td>";
        echo "<td>" . formatRupiah($sum_rab_umum) . "</td>";
        echo "<td>" . formatRupiah($sum_rab_lain) . "</td>";
        echo "<td>" . formatRupiah($sum_total) . "</td>";
        echo "<td></td>"; // Empty cell for Status Tindaklanjut total row
        echo "<td></td>"; // Empty cell for Aksi total row
        echo "</tr>";

      } else {
        echo "<tr><td colspan='12'>Tidak ada data rencana yang sesuai dengan filter.</td></tr>"; // colspan increased
      }
      ?>
    </tbody>
  </table>
  <div class="pagination">
    <?php echo generatePaginationLinks($totalPagesRencana, $page_rencana, 'page_rencana'); ?>
  </div>
</div>
<?php } ?>
    

    <br>
  
  <br>
  
  <?php if ($show_realisasi_table) { ?>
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
        <th>Foto Realisasi Perbaikan</th>
        <th>Status Tindaklanjut</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $nomor_realisasi = $offset_realisasi + 1; // Inisialisasi nomor urut dengan offset
      $sum_rab_sipil_realisasi = 0;
      $sum_rab_umum_realisasi = 0;
      $sum_rab_lain_realisasi = 0;
      $sum_total_realisasi = 0;


      if ($resultRealisasi && $resultRealisasi->num_rows > 0) {
        while ($row = $resultRealisasi->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . $nomor_realisasi++ . "</td>";
          echo "<td>" . htmlspecialchars($row['id_name']) . "</td>";
          echo "<td>" . htmlspecialchars($row['tanggal_realisasi_perbaikan']) . "</td>";
          echo "<td>" . htmlspecialchars($row['realisasi_perbaikan_sipil']) . "</td>";
          echo "<td>" . htmlspecialchars($row['realisasi_perbaikan_umum']) . "</td>";
          echo "<td>" . htmlspecialchars($row['realisasi_perbaikan_lain_lain']) . "</td>";

          $rab_sipil_realisasi = floatval($row['realisasi_rab_sipil']);
          $rab_umum_realisasi = floatval($row['realisasi_rab_umum']);
          $rab_lain_realisasi = floatval($row['realisasi_rab_lain_lain']);
          $total_realisasi = $rab_sipil_realisasi + $rab_umum_realisasi + $rab_lain_realisasi;

          echo "<td>" . formatRupiah($rab_sipil_realisasi) . "</td>";
          echo "<td>" . formatRupiah($rab_umum_realisasi) . "</td>";
          echo "<td>" . formatRupiah($rab_lain_realisasi) . "</td>";


          if (!empty($row['foto_realisasi_perbaikan'])) {
            echo "<td><img src='" . htmlspecialchars($row['foto_realisasi_perbaikan']) . "' alt='Foto Realisasi' style='max-width:100px; height:auto;'></td>";
          } else {
            echo "<td>Tidak ada foto</td>";
          }
          // Display status_tl, default to "Belum Ditindaklanjuti" if empty/NULL
          $status_tl_realisasi = empty($row['status_tl']) ? 'Belum Ditindaklanjuti' : htmlspecialchars($row['status_tl']);
          echo "<td>" . $status_tl_realisasi . "</td>"; // New column data
          echo "</tr>";

          $sum_rab_sipil_realisasi += $rab_sipil_realisasi;
          $sum_rab_umum_realisasi += $rab_umum_realisasi;
          $sum_rab_lain_realisasi += $rab_lain_realisasi;
          $sum_total_realisasi += $total_realisasi;
        }

        echo "<tr style='font-weight:bold;'>";
        echo "<td colspan='6' style='text-align:center;'>Total Keseluruhan Realisasi (Halaman Ini)</td>";
        echo "<td>" . formatRupiah($sum_rab_sipil_realisasi) . "</td>";
        echo "<td>" . formatRupiah($sum_rab_umum_realisasi) . "</td>";
        echo "<td>" . formatRupiah($sum_rab_lain_realisasi) . "</td>";
        echo "<td></td>"; // Empty cell for Foto Realisasi Perbaikan total row
        echo "<td></td>"; // Empty cell for Status Tindaklanjut total row
        echo "</tr>";


      } else {
        echo "<tr><td colspan='11'>Tidak ada data realisasi yang sesuai dengan filter.</td></tr>"; // colspan increased
      }

      ?>
    </tbody>
  </table>
  <div class="pagination">
    <?php echo generatePaginationLinks($totalPagesRealisasi, $page_realisasi, 'page_realisasi'); ?>
  </div>
</div>
<?php } ?>
  
  <br>

  <?php if ($show_realisasi_form) { ?>
  <div id="form_realisasi_section"> <h2>Form Input Data Realisasi</h2>
    <form method="POST" action="simpan_realisasi.php" enctype="multipart/form-data">
      <?php
      $current_filters_for_form = array_diff_key($_GET, array_flip(['page_rencana', 'page_realisasi', 'prefill_id_name', 'show_realisasi_table', 'tindak_lanjut_id']));
      foreach ($current_filters_for_form as $key => $value):
        echo '<input type="hidden" name="' . htmlspecialchars($key) . '" value="' . htmlspecialchars($value) . '">';
      endforeach;
      ?>
      <input type="hidden" name="tindak_lanjut_id" value="<?php echo htmlspecialchars($_GET['tindak_lanjut_id'] ?? ''); ?>">
      <table>
        <tr>
          <td><label for="id_name">ID Name:</label></td>
          <td>
            <input type="text" id="id_name" name="id_name" 
               value="<?php echo htmlspecialchars($_GET['prefill_id_name'] ?? ''); ?>" readonly required>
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
          <td><label for="status_tl">Status Tindaklanjut:</label></td>
          <td>
            <select name="status_tl" id="status_tl" required>
              <option value="On Progress">On Progress</option>
              <option value="Selesai">Selesai</option>
            </select>
          </td>
        </tr>
        <tr>
          <td colspan="2" align="center">
            <button type="submit">Simpan Realisasi</button>
          </td>
        </tr>
      </table>
    </form>
  </div>
  <?php } ?>
</body>
</html>