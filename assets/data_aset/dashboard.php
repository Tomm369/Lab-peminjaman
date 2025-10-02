<?php
if (!isset($_SESSION)) {
    session_start();
}
// File: dashboard.php

// Aktifkan error reporting untuk debugging (hapus saat production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include file header - Diasumsikan sudah memuat Bootstrap 5 CSS & JS, Font Awesome
include_once('../../UI/header.php');

// Koneksi Database
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// --- Pagination untuk Tabel Aset ---
$items_per_page = 25;
$current_page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

// --- Pencarian ---
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";
$whereClause = "";
if (!empty($search)) {
    $whereClause = "WHERE nama_barang LIKE '%$search%' OR kategori_aset LIKE '%$search%'";
}

$where = [];

// Proses pencarian/filter
if (!empty($_GET['nama_barang'])) {
    $nama_barang = mysqli_real_escape_string($conn, $_GET['nama_barang']);
    $where[] = "nama_barang LIKE '%$nama_barang%'";
}

if (!empty($_GET['site'])) {
    $site = mysqli_real_escape_string($conn, $_GET['site']);
    $where[] = "site = '$site'";
}

if (!empty($_GET['merk'])) {
    $merk = mysqli_real_escape_string($conn, $_GET['merk']);
    $where[] = "merk LIKE '%$merk%'";
}

if (!empty($_GET['kategori_aset'])) {
    $kategori_aset = mysqli_real_escape_string($conn, $_GET['kategori_aset']);
    $where[] = "kategori_aset = '$kategori_aset'";
}

if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where[] = "status = '$status'";
}

// Gabungkan filter jika ada
$whereSQL = "";
if (count($where) > 0) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}

// --- Hitung total baris di tb_aset sesuai filter ---
$query_total_aset = "SELECT COUNT(*) AS total_rows FROM tb_aset $whereSQL";
$result = $conn->query($query_total_aset);
$total_rows = 0;
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_rows = $row['total_rows'];
}
$total_pages_aset = ceil($total_rows / $items_per_page);

// --- Ambil data aset sesuai filter + pagination ---
$queryAset = "SELECT id_aset, site, nama_barang, merk, tipe_model, serial_nomor, 
       kalibrasi_current, kalibrasi_next, sertifikat_kalibrasi, 
       foto_barang, barcode, kategori_aset, jumlah_aset, satuan_aset, status 
       FROM tb_aset 
       $whereSQL
       ORDER BY id_aset DESC
       LIMIT $items_per_page OFFSET $offset";

$resultAset = $conn->query($queryAset);

if (!$resultAset) {
    die("Query error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="design.css" rel="stylesheet" >
</head>

<body>
    <div id="wrapper">
        <?php include_once('../../UI/sidebar.php'); ?>
        <div class="content-page">
            <div class="content">
                <?php include_once('../../UI/navbar.php'); ?>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ASIAAP</a></li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card p-3" style="background-color: #007074; border: none;">
                        <form method="GET">
                            <div class="row mb-3">
                                <!-- Nama Barang -->
                                <div class="col-md-3">
                                    <label class="text-white">Nama Barang :</label>
                                    <input type="text" name="nama_barang" class="form-control"
                                        placeholder="Cari Nama Barang"
                                        value="<?= htmlspecialchars($_GET['nama_barang'] ?? '') ?>">
                                </div>

                                <!-- Site -->
                                <div class="col-md-2">
                                    <label class="text-white">Site :</label>
                                    <select name="site" class="form-control">
                                        <option value="">-- Semua Site --</option>
                                        <option value="Lab Distribusi" <?= (($_GET['site'] ?? '') == 'Lab Distribusi') ? 'selected' : '' ?>>Lab Distribusi</option>
                                        <option value="Lab Transmisi" <?= (($_GET['site'] ?? '') == 'Lab Transmisi') ? 'selected' : '' ?>>Lab Transmisi</option>
                                        <option value="Lab PLTD" <?= (($_GET['site'] ?? '') == 'Lab PLTD') ? 'selected' : '' ?>>Lab PLTD</option>
                                        <option value="Lab Proyek" <?= (($_GET['site'] ?? '') == 'Lab Proyek') ? 'selected' : '' ?>>Lab Proyek</option>
                                        <option value="Gudang" <?= (($_GET['site'] ?? '') == 'Gudang') ? 'selected' : '' ?>>Gudang</option>
                                    </select>
                                </div>

                                <!-- Merek -->
                                <div class="col-md-2">
                                    <label class="text-white">Merk :</label>
                                    <input type="text" name="merk" class="form-control" placeholder="Cari Merek"
                                        value="<?= htmlspecialchars($_GET['merk'] ?? '') ?>">
                                </div>

                                <!-- Kategori Aset -->
                                <div class="col-md-3">
                                    <label class="text-white">Kategori Aset :</label>
                                    <select name="kategori_aset" class="form-control">
                                        <option value="">-- Semua Kategori --</option>
                                        <option value="Toolbox" <?= (($_GET['kategori_aset'] ?? '') == 'Toolbox') ? 'selected' : '' ?>>Toolbox</option>
                                        <option value="Alat Ukur" <?= (($_GET['kategori_aset'] ?? '') == 'Alat Ukur') ? 'selected' : '' ?>>Alat Ukur</option>
                                        <option value="Komponen Elektronik" <?= (($_GET['kategori_aset'] ?? '') == 'Komponen Elektronik') ? 'selected' : '' ?>>Komponen Elektronik
                                        </option>
                                        <option value="Barang Elektronik" <?= (($_GET['kategori_aset'] ?? '') == 'Barang Elektronik') ? 'selected' : '' ?>>Barang Elektronik</option>
                                    </select>
                                </div>

                                <!-- Status -->
                                <div class="col-md-2">
                                    <label class="text-white">Status :</label>
                                    <select name="status" class="form-control">
                                        <option value="">-- Semua Status --</option>
                                        <option value="Tersedia" <?= (($_GET['status'] ?? '') == 'Tersedia') ? 'selected' : '' ?>>Tersedia</option>
                                        <option value="Dipinjam" <?= (($_GET['status'] ?? '') == 'Dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
                                        <option value="Rusak" <?= (($_GET['status'] ?? '') == 'Rusak') ? 'selected' : '' ?>>
                                            Rusak</option>
                                    </select>
                                </div>

                                <!-- Tombol Cari -->
                                <div class="col-md-12 mt-3">
                                    <button type="submit" class="btn btn-dark w-100">
                                        <i class="fa fa-search"></i> Cari
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="mb-0">Data Barang Laboratorium</h4>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-info" data-bs-toggle="modal"
                                            data-bs-target="#tambahBarangModal">
                                            <i class="fa fa-plus"></i> Tambah
                                        </button>
                                        <button class="btn btn-success" id="btnUpload">
                                            <i class="fa fa-upload"></i> Upload
                                        </button>
                                        <button class="btn btn-warning" id="btnCetak">
                                            <i class="fa fa-print"></i> Cetak
                                        </button>
                                        <button class="btn btn-danger" id="btnHapus">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col">No</th>
                                                    <th scope="col">Nama Barang</th>
                                                    <th scope="col">Merk</th>
                                                    <th scope="col">Tipe/Model</th>
                                                    <th scope="col">Serial Nomor</th>
                                                    <th scope="col">Site</th>
                                                    <th scope="col">Kategori</th>
                                                    <th scope="col">Jumlah</th>
                                                    <th scope="col">Kalibrasi Terakhir</th>
                                                    <th scope="col">Kalibrasi Berikutnya</th>
                                                    <th scope="col">Status Kalibrasi</th>
                                                    <th scope="col">Sertifikat</th>
                                                    <th scope="col">Foto</th>
                                                    <th scope="col">Barcode</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Aksi</th> <!-- Tambahan -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if ($resultAset && $resultAset->num_rows > 0):
                                                    $nomor_aset = ($current_page - 1) * $items_per_page + 1;
                                                    while ($row_aset = $resultAset->fetch_assoc()): ?>
                                                        <tr>
                                                            <td><?= $nomor_aset++ ?></td>
                                                            <td><?= htmlspecialchars($row_aset['nama_barang'] ?? '-') ?></td>
                                                            <td><?= htmlspecialchars($row_aset['merk'] ?? '-') ?></td>
                                                            <td><?= htmlspecialchars($row_aset['tipe_model'] ?? '-') ?></td>
                                                            <td><?= htmlspecialchars($row_aset['serial_nomor'] ?? '-') ?></td>
                                                            <td><?= htmlspecialchars($row_aset['site'] ?? '-') ?></td>
                                                            <td><?= htmlspecialchars($row_aset['kategori_aset'] ?? '-') ?></td>
                                                            <td><?= htmlspecialchars(($row_aset['jumlah_aset'] ?? '-') . ' ' . ($row_aset['satuan_aset'] ?? '')) ?></td>
                                                            <td><?= htmlspecialchars($row_aset['kalibrasi_current'] ?? '-') ?></td>
                                                            <td><?= htmlspecialchars($row_aset['kalibrasi_next'] ?? '-') ?></td>
                                                            <td>
                                                                <?php
                                                                $countdown_class = 'status-hijau';
                                                                $countdown_text = '-';

                                                                if (!empty($row_aset['kalibrasi_next'])) {
                                                            $today  = new DateTime();
                                                            $target = new DateTime($row_aset['kalibrasi_next']);
                                                            $diff   = $today->diff($target);
                                                            $days   = ($today <= $target) ? $diff->days : -$diff->days;

                                                            if ($days > 30) {
                                                                $countdown_class = 'status-hijau';
                                                                $countdown_text  = $days . ' hari lagi';
                                                            } elseif ($days > 0) {
                                                                $countdown_class = 'status-kuning';
                                                                $countdown_text  = $days . ' hari lagi';
                                                            } elseif ($days == 0) {
                                                                $countdown_class = 'status-kuning';
                                                                $countdown_text  = 'Hari ini kalibrasi';
                                                            } else {
                                                                $countdown_class = 'status-merah';
                                                                $countdown_text  = 'Kadaluarsa (' . abs($days) . ' hari)';
                                                            }
                                                        }
                                                        ?>
                                                        <span class="status-badge <?= $countdown_class; ?>">
                                                            <?= $countdown_text; ?>
                                                        </span>

                                                        <!-- Sertifikat -->
                                                        <td>
                                                            <?php if (!empty($row_aset['sertifikat_kalibrasi'])): ?>
                                                                <button type="button" class="btn btn-sm btn-info"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#sertifikatModal<?= $row_aset['id_aset']; ?>">
                                                                    <i class="bi bi-file-earmark"></i>
                                                                </button>

                                                                <div class="modal fade"
                                                                    id="sertifikatModal<?= $row_aset['id_aset']; ?>"
                                                                    tabindex="-1"
                                                                    aria-labelledby="sertifikatLabel<?= $row_aset['id_aset']; ?>"
                                                                    aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered modal-xl">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title"
                                                                                    id="sertifikatLabel<?= $row_aset['id_aset']; ?>">
                                                                                    Sertifikat -
                                                                                    <?= htmlspecialchars($row_aset['nama_barang'], ENT_QUOTES); ?>
                                                                                </h5>
                                                                                <button type="button" class="btn-close"
                                                                                    data-bs-dismiss="modal"></button>
                                                                            </div>
                                                                            <div class="modal-body text-center">
                                                                                <?php
                                                                                $filePath = htmlspecialchars($row_aset['sertifikat_kalibrasi'], ENT_QUOTES);
                                                                                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                                                ?>
                                                                                <?php if ($ext === 'pdf'): ?>
                                                                                    <!-- Preview PDF -->
                                                                                    <iframe src="<?= $filePath; ?>" 
                                                                                            style="width:100%;height:80vh;border:none;" 
                                                                                            title="Sertifikat PDF"></iframe>
                                                                                <?php else: ?>
                                                                                    <!-- Preview Gambar -->
                                                                                    <img src="<?= $filePath; ?>"
                                                                                        alt="Sertifikat <?= htmlspecialchars($row_aset['nama_barang'], ENT_QUOTES); ?>"
                                                                                        class="img-fluid rounded"
                                                                                        style="max-height: 80vh;">
                                                                                <?php endif; ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>

                                                        <!-- Foto -->
                                                        <td>
                                                            <?php if (!empty($row_aset['foto_barang'])): ?>
                                                                <button type="button" class="btn btn-sm btn-info"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#fotoModal<?= $row_aset['id_aset']; ?>">
                                                                    <i class="bi bi-eye"></i>
                                                                </button>

                                                                <div class="modal fade"
                                                                    id="fotoModal<?= $row_aset['id_aset']; ?>" tabindex="-1"
                                                                    aria-labelledby="fotoLabel<?= $row_aset['id_aset']; ?>"
                                                                    aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title"
                                                                                    id="fotoLabel<?= $row_aset['id_aset']; ?>">
                                                                                    Foto -
                                                                                    <?= htmlspecialchars($row_aset['nama_barang'], ENT_QUOTES); ?>
                                                                                </h5>
                                                                                <button type="button" class="btn-close"
                                                                                    data-bs-dismiss="modal"></button>
                                                                            </div>
                                                                            <div class="modal-body text-center">
                                                                                <img src="<?= htmlspecialchars($row_aset['foto_barang'], ENT_QUOTES); ?>"
                                                                                    alt="Foto <?= htmlspecialchars($row_aset['nama_barang'], ENT_QUOTES); ?>"
                                                                                    class="img-fluid rounded"
                                                                                    style="max-height: 80vh;">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>

                                                        <!-- Barcode -->
                                                        <td>
                                                            <?php if (!empty($row_aset['barcode'])): ?>
                                                                <button type="button" class="btn btn-sm btn-info"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#barcodeModal<?= $row_aset['id_aset']; ?>">
                                                                    <i class="bi bi-upc-scan"></i>
                                                                </button>

                                                                <div class="modal fade"
                                                                    id="barcodeModal<?= $row_aset['id_aset']; ?>" tabindex="-1"
                                                                    aria-labelledby="barcodeLabel<?= $row_aset['id_aset']; ?>"
                                                                    aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered modal-sm">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title"
                                                                                    id="barcodeLabel<?= $row_aset['id_aset']; ?>">
                                                                                    Barcode -
                                                                                    <?= htmlspecialchars($row_aset['nama_barang'], ENT_QUOTES); ?>
                                                                                </h5>
                                                                                <button type="button" class="btn-close"
                                                                                    data-bs-dismiss="modal"></button>
                                                                            </div>
                                                                            <div class="modal-body text-center">
                                                                                <img src="<?= htmlspecialchars($row_aset['barcode'], ENT_QUOTES); ?>"
                                                                                    alt="Barcode <?= htmlspecialchars($row_aset['nama_barang'], ENT_QUOTES); ?>"
                                                                                    class="img-fluid rounded"
                                                                                    style="max-height: 80vh;">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>


                                                            <!-- Status -->
                                                            <td>
                                                                <?php
                                                                $status_class = 'status-tersedia';
                                                                $rawStatus = strtolower($row_aset['status'] ?? '');
                                                                if (strpos($rawStatus, 'tersedia') !== false)
                                                                    $status_class = 'status-tersedia';
                                                                elseif (strpos($rawStatus, 'dipinjam') !== false)
                                                                    $status_class = 'status-dipinjam';
                                                                elseif (strpos($rawStatus, 'rusak') !== false)
                                                                    $status_class = 'status-rusak';
                                                                ?>
                                                                <span
                                                                    class="status-badge <?= $status_class; ?>"><?= htmlspecialchars($row_aset['status'] ?? '-') ?></span>
                                                            </td>

                                                            <!-- Aksi -->
                                                            <td class="text-center">
                                                                <button class="btn btn-warning btn-sm me-1" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#editModal<?= $row_aset['id_aset'] ?>">
                                                                    <i class="fa fa-edit"></i>
                                                                </button>

                                                                <a href="hapus.php?id=<?= $row_aset['id_aset'] ?>"
                                                                    onclick="return confirm('Yakin mau hapus data ini?')"
                                                                    class="btn btn-danger btn-sm">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </td>
                                                            </tr>

                                                        <!-- Modal Edit (satu form, enctype ditambahkan) -->
                                                        <div class="modal fade" id="editModal<?= $row_aset['id_aset'] ?>"
                                                            tabindex="-1" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content">
                                                                    <form action="update_aset.php" method="POST"
                                                                        enctype="multipart/form-data">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title">Edit Data Aset</h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <input type="hidden" name="id_aset"
                                                                                value="<?= htmlspecialchars($row_aset['id_aset']) ?>">

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Nama Barang</label>
                                                                                <input type="text" name="nama_barang"
                                                                                    class="form-control"
                                                                                    value="<?= htmlspecialchars($row_aset['nama_barang'] ?? '') ?>">
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Merk</label>
                                                                                <input type="text" name="merk"
                                                                                    class="form-control"
                                                                                    value="<?= htmlspecialchars($row_aset['merk'] ?? '') ?>">
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Tipe/Model</label>
                                                                                <input type="text" name="tipe_model"
                                                                                    class="form-control"
                                                                                    value="<?= htmlspecialchars($row_aset['tipe_model'] ?? '') ?>">
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Serial Nomor</label>
                                                                                <input type="text" name="serial_nomor"
                                                                                    class="form-control"
                                                                                    value="<?= htmlspecialchars($row_aset['serial_nomor'] ?? '') ?>">
                                                                            </div>

                                                                            <!-- Site -->
                                                                            <div class="mb-3">
                                                                                <label for="site" class="form-label">Site</label>
                                                                                <select class="form-control" id="site" name="site" required>
                                                                                    <option value="">-- Pilih Site --</option>
                                                                                    <option value="Lab Soetomo" <?= ($row_aset['site'] == 'Lab Soetomo') ? 'selected' : '' ?>>Lab Soetomo</option>
                                                                                    <option value="Lab Soetami" <?= ($row_aset['site'] == 'Lab Soetami') ? 'selected' : '' ?>>Lab Soetami</option>
                                                                                    <option value="Lab PLTD" <?= ($row_aset['site'] == 'Lab PLTD') ? 'selected' : '' ?>>Lab PLTD</option>
                                                                                </select>
                                                                            </div>

                                                                            <!-- Kategori Aset -->
                                                                            <label>Kategori Aset</label>
                                                                            <select name="kategori_aset" class="form-control" required>
                                                                                 <option value="Peralatan Kerja" <?= (isset($row_aset['kategori_aset']) && $row_aset['kategori_aset'] == 'Peralatan Kerja') ? 'selected' : '' ?>>Peralatan Kerja</option>
                                                                                <option value="Alat Ukur" <?= (isset($row_aset['kategori_aset']) && $row_aset['kategori_aset'] == 'Alat Ukur') ? 'selected' : '' ?>>Alat Ukur</option>
                                                                                <option value="Simulator" <?= (isset($row_aset['kategori_aset']) && $row_aset['kategori_aset'] == 'Simulator') ? 'selected' : '' ?>>Simulator</option>
                                                                                <option value="APD" <?= (isset($row_aset['kategori_aset']) && $row_aset['kategori_aset'] == 'APD') ? 'selected' : '' ?>>APD</option>
                                                                                <option value="Material" <?= (isset($row_aset['kategori_aset']) && $row_aset['kategori_aset'] == 'Material') ? 'selected' : '' ?>>Material</option>
                                                                            </select>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Jumlah Aset</label>
                                                                                <input type="number" name="jumlah_aset"
                                                                                    class="form-control"
                                                                                    value="<?= htmlspecialchars($row_aset['jumlah_aset'] ?? 1) ?>">
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Kalibrasi
                                                                                    Terakhir</label>
                                                                                <input type="date" name="kalibrasi_current"
                                                                                    class="form-control"
                                                                                    value="<?= htmlspecialchars($row_aset['kalibrasi_current'] ?? '') ?>">
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Kalibrasi
                                                                                    Berikutnya</label>
                                                                                <input type="date" name="kalibrasi_next"
                                                                                    class="form-control"
                                                                                    value="<?= htmlspecialchars($row_aset['kalibrasi_next'] ?? '') ?>">
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Foto Barang
                                                                                    (jpg/png)</label>
                                                                                <input type="file" name="foto_barang"
                                                                                    class="form-control">
                                                                                <?php if (!empty($row_aset['foto_barang'])): ?>
                                                                                    <small>File saat ini:
                                                                                        <?= htmlspecialchars($row_aset['foto_barang']); ?></small>
                                                                                <?php endif; ?>
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Sertifikat Kalibrasi
                                                                                    (jpg/png/pdf)</label>
                                                                                <input type="file" name="sertifikat_kalibrasi"
                                                                                    class="form-control">
                                                                                <?php if (!empty($row_aset['sertifikat_kalibrasi'])): ?>
                                                                                    <small>File saat ini:
                                                                                        <?= htmlspecialchars($row_aset['sertifikat_kalibrasi']); ?></small>
                                                                                <?php endif; ?>
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label">Barcode
                                                                                    (jpg/png)</label>
                                                                                <input type="file" name="barcode"
                                                                                    class="form-control">
                                                                                <?php if (!empty($row_aset['barcode'])): ?>
                                                                                    <small>File saat ini:
                                                                                        <?= htmlspecialchars($row_aset['barcode']); ?></small>
                                                                                <?php endif; ?>
                                                                            </div>

                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">Batal</button>
                                                                            <button type="submit" class="btn btn-primary">Simpan
                                                                                Perubahan</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    <?php endwhile;
                                                else: ?>
                                                    <tr>
                                                        <td colspan="15" class="text-center">Tidak ada data aset.</td>
                                                    </tr>
                                                <?php endif; ?>

                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <nav class="mt-3">
                                        <ul class="pagination justify-content-center">
                                            <?php $table_id = 'aset-table'; ?>
                                            <?php if ($current_page > 1): ?>
                                                <li class="page-item">
                                                    <a class="page-link"
                                                        href="?page=<?= $current_page - 1 ?>#<?= $table_id ?>"
                                                        aria-label="Previous">
                                                        <span aria-hidden="true">&laquo;</span>
                                                    </a>
                                                </li>
                                            <?php else: ?>
                                                <li class="page-item disabled">
                                                    <a class="page-link" href="#"><span
                                                            aria-hidden="true">&laquo;</span></a>
                                                </li>
                                            <?php endif; ?>

                                            <?php for ($i = 1; $i <= $total_pages_aset; $i++): ?>
                                                <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
                                                    <a class="page-link"
                                                        href="?page=<?= $i ?>#<?= $table_id ?>"><?= $i ?></a>
                                                </li>
                                            <?php endfor; ?>

                                            <?php if ($current_page < $total_pages_aset): ?>
                                                <li class="page-item">
                                                    <a class="page-link"
                                                        href="?page=<?= $current_page + 1 ?>#<?= $table_id ?>"
                                                        aria-label="Next">
                                                        <span aria-hidden="true">&raquo;</span>
                                                    </a>
                                                </li>
                                            <?php else: ?>
                                                <li class="page-item disabled">
                                                    <a class="page-link" href="#"><span
                                                            aria-hidden="true">&raquo;</span></a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Tambah Data Aset -->
                    <div class="modal fade" id="tambahBarangModal" tabindex="-1"
                        aria-labelledby="tambahBarangModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-slide-down">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="tambahBarangModalLabel">Tambah Data Aset</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="tambah_barang.php" method="POST" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <!-- Kiri -->
                                            <div class="col-md-6">
                                                <label class="form-label">Nama Barang :</label>
                                                <input type="text" name="nama_barang" class="form-control"
                                                    placeholder="Masukkan Nama Barang" required>

                                                <label class="form-label mt-3">Merk :</label>
                                                <input type="text" name="merk" class="form-control"
                                                    placeholder="Masukkan Merk">

                                                <label class="form-label mt-3">Tipe/Model :</label>
                                                <input type="text" name="tipe_model" class="form-control"
                                                    placeholder="Masukkan Tipe/Model">

                                                <label class="form-label mt-3">Serial Nomor :</label>
                                                <input type="text" name="serial_nomor" class="form-control"
                                                    placeholder="Masukkan Serial Nomor">

                                                <!-- Site -->
                                                <div class="form-group">
                                                    <label for="site">Site</label>
                                                    <select name="site" id="site" class="form-control" required>
                                                        <option value="">-- Pilih Site --</option>
                                                        <option value="Lab Soetomo">Lab Soetomo</option>
                                                        <option value="Lab Soetami">Lab Soetami</option>
                                                        <option value="Lab PLTD">Lab PLTD</option>
                                                    </select>
                                                </div>

                                                <label class="form-label mt-3">Kategori Aset :</label>
                                                <select name="kategori_aset" class="form-control">
                                                     <option value="Peralatan Kerja" <?= (($_GET['kategori_aset'] ?? '') == 'Peralatan Kerja') ? 'selected' : '' ?>>Peralatan Kerja</option>
                                                    <option value="Alat Ukur" <?= (($_GET['kategori_aset'] ?? '') == 'Alat Ukur') ? 'selected' : '' ?>>Alat Ukur</option>
                                                    <option value="Simulator" <?= (($_GET['kategori_aset'] ?? '') == 'Simulator') ? 'selected' : '' ?>>Simulator</option>
                                                    <option value="APD" <?= (($_GET['kategori_aset'] ?? '') == 'APD') ? 'selected' : '' ?>>APD</option>
                                                    <option value="Material" <?= (($_GET['kategori_aset'] ?? '') == 'Material') ? 'selected' : '' ?>>Material</option>
                                                </select>
                                            </div>

                                            <!-- Kanan -->
                                            <div class="col-md-6">
                                                <label class="form-label">Jumlah Aset :</label>
                                                <input type="number" name="jumlah_aset" class="form-control"
                                                    placeholder="Jumlah" min="1" required>

                                                <label class="form-label mt-3">Kalibrasi Terakhir :</label>
                                                <input type="date" name="kalibrasi_current" class="form-control">

                                                <label class="form-label mt-3">Kalibrasi Berikutnya :</label>
                                                <input type="date" name="kalibrasi_next" class="form-control">

                                                <label class="form-label mt-3">Sertifikat Kalibrasi (jpg/png/pdf)
                                                    :</label>
                                                <input type="file" name="sertifikat_kalibrasi"
                                                    accept=".jpg,.jpeg,.png,.pdf" class="form-control">

                                                <label class="form-label mt-3">Foto Barang :</label>
                                                <input type="file" name="foto_barang" accept="image/*"
                                                    class="form-control" onchange="previewFoto(this)">

                                                <!-- Thumbnail kecil -->
                                                <img id="previewImg" src="https://via.placeholder.com/80" alt="Preview"
                                                    class="mt-2 rounded border"
                                                    style="width:80px;height:80px;object-fit:cover; cursor:pointer;"
                                                    onclick="lihatPreview()">

                                                <!-- Modal untuk preview besar -->
                                                <div class="modal fade" id="modalPreviewFoto" tabindex="-1"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-body text-center">
                                                                <img id="modalPreviewImg"
                                                                    src="https://via.placeholder.com/300"
                                                                    class="img-fluid rounded border"
                                                                    alt="Preview Besar">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <script>
                                                    function previewFoto(input) {
                                                        const file = input.files[0];
                                                        if (file) {
                                                            const reader = new FileReader();
                                                            reader.onload = function (e) {
                                                                document.getElementById("previewImg").src = e.target.result;
                                                                document.getElementById("modalPreviewImg").src = e.target.result;
                                                            }
                                                            reader.readAsDataURL(file);
                                                        }
                                                    }

                                                    function lihatPreview() {
                                                        var modal = new bootstrap.Modal(document.getElementById('modalPreviewFoto'));
                                                        modal.show();
                                                    }
                                                </script>


                                                <label class="form-label mt-3">Barcode (jpg/png) :</label>
                                                <input type="file" name="barcode" accept="image/*" class="form-control">

                                                <label class="form-label mt-3">Status :</label>
                                                <select name="status" class="form-control">
                                                    <option value="Tersedia">Tersedia</option>
                                                    <option value="Dipinjam">Dipinjam</option>
                                                    <option value="Rusak">Rusak</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Tombol -->
                                        <div class="mt-4 text-end">
                                            <button type="submit" class="btn btn-success"><i class="fa fa-plus"></i>
                                                Simpan</button>
                                            <button type="reset" class="btn btn-warning text-white"><i
                                                    class="fa fa-refresh"></i> Reset</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <?php include_once('../../UI/footer.php'); ?>
        </div>
    </div>

    <!-- Hidden form untuk upload -->
    <form id="uploadForm" action="upload_excel_aset.php" method="POST" enctype="multipart/form-data"
        style="display:none;">
        <input type="file" name="file_excel" id="fileExcel" accept=".xls,.xlsx" required>
    </form>
</body>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Tombol Cetak Data
    document.getElementById('btnCetak').addEventListener('click', function () {
        Swal.fire({
            title: 'Cetak Data',
            html: `
            <div style="text-align:left">
                <label><b>Tanggal Kalibrasi:</b></label><br>
                <input type="date" id="startDate" class="swal2-input" placeholder="Tanggal Awal">
                <input type="date" id="endDate" class="swal2-input" placeholder="Tanggal Akhir"><br>

                <label><b>Kategori Aset:</b></label><br>
                <select id="kategori" class="swal2-select">
                    <option value="">-- Semua Kategori --</option>
                    <option value="Toolbox">Toolbox</option>
                    <option value="Alat Ukur">Alat Ukur</option>
                    <option value="Komponen Elektronik">Komponen Elektronik</option>
                    <option value="Barang Elektronik">Barang Elektronik</option>
                    <option value="Material">Material</option>
                    <option value="Simulator">Simulator</option>
                    <option value="APD">APD</option>
                    <option value="Peralatan Kerja">Peralatan Kerja</option>
                </select><br>

                <label><b>Format Cetak:</b></label><br>
                <select id="formatCetak" class="swal2-select">
                    <option value="pdf">PDF</option>
                    <option value="excel">Excel</option>
                </select>
            </div>
        `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Cetak',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const startDate = document.getElementById('startDate').value;
                const endDate = document.getElementById('endDate').value;
                const kategori = document.getElementById('kategori').value;
                const format = document.getElementById('formatCetak').value;

                let url = `cetak.php?format=${format}`;
                if (startDate) url += `&start=${startDate}`;
                if (endDate) url += `&end=${endDate}`;
                if (kategori) url += `&kategori=${encodeURIComponent(kategori)}`;

                window.location.href = url;
            }
        });
    });


    // Tombol Hapus Data
    document.getElementById('btnHapus').addEventListener('click', function () {
        Swal.fire({
            title: 'Hapus Data',
            html: `
                <div style="text-align:left">
                    <label><b>Tanggal Kalibrasi:</b></label><br>
                    <input type="date" id="hapusStartDate" class="swal2-input" placeholder="Tanggal Awal">
                    <input type="date" id="hapusEndDate" class="swal2-input" placeholder="Tanggal Akhir"><br>
                    
                    <label><b>Nomor Data (ID Aset):</b></label><br>
                    <input type="number" id="hapusIdStart" class="swal2-input" placeholder="Dari Nomor">
                    <input type="number" id="hapusIdEnd" class="swal2-input" placeholder="Sampai Nomor">
                </div>
            `,
            icon: 'warning',
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const startDate = document.getElementById('hapusStartDate').value;
                const endDate = document.getElementById('hapusEndDate').value;
                const idStart = document.getElementById('hapusIdStart').value;
                const idEnd = document.getElementById('hapusIdEnd').value;

                let url = `hapus_aset.php?`;
                if (startDate) url += `&start=${startDate}`;
                if (endDate) url += `&end=${endDate}`;
                if (idStart) url += `&id_start=${idStart}`;
                if (idEnd) url += `&id_end=${idEnd}`;

                Swal.fire({
                    title: 'Konfirmasi',
                    text: 'Apakah Anda yakin ingin menghapus data sesuai filter?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((confirmResult) => {
                    if (confirmResult.isConfirmed) {
                        window.location.href = url;
                    }
                });
            }
        });
    });

    // Tombol Upload Excel
    document.getElementById('btnUpload').addEventListener('click', function () {
        Swal.fire({
            title: 'Upload Data Excel',
            html: `<input type="file" id="swalFile" class="form-control" accept=".xls,.xlsx">`,
            confirmButtonText: 'Upload',
            showCancelButton: true,
            preConfirm: () => {
                const fileInput = document.getElementById('swalFile');
                if (!fileInput || !fileInput.files.length) {
                    Swal.showValidationMessage('Silakan pilih file Excel terlebih dahulu!');
                    return false;
                }
                return fileInput.files[0];
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const file = result.value;
                const form = document.getElementById('uploadForm');
                const hiddenInput = document.getElementById('fileExcel');

                if (form && hiddenInput) {
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    hiddenInput.files = dataTransfer.files;

                    form.submit();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Form tidak ditemukan',
                        text: 'Form upload tidak tersedia di halaman.'
                    });
                }
            }
        });
    });
</script>

<script>
    var tambahModalEl = document.getElementById('tambahBarangModal');
    if (tambahModalEl) {
        tambahModalEl.addEventListener('shown.bs.modal', function () {
            var firstInput = this.querySelector('input[name="nama_barang"]');
            if (firstInput) firstInput.focus();
        });
    }
</script>

<script>
    function previewFoto(input) {
        const preview = document.getElementById('previewImg');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { preview.src = e.target.result; };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<script>
// Notifikasi hasil upload Excel
<?php if (isset($_GET['upload']) && $_GET['upload'] == 'success'): ?>
    <?php if (isset($_SESSION['upload_message'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Upload Berhasil!',
            html: '<?= addslashes($_SESSION['upload_message']) ?>',
            confirmButtonText: 'OK'
        });
        <?php 
        unset($_SESSION['upload_message']); 
        ?>
    <?php endif; ?>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <?php 
    $errorMsg = 'Terjadi kesalahan saat upload';
    if ($_GET['error'] == 'invalid_format') {
        $errorMsg = 'Format file tidak valid! Gunakan file .xls atau .xlsx';
    } elseif (isset($_GET['error'])) {
        $errorMsg = htmlspecialchars($_GET['error']);
    }
    ?>
    Swal.fire({
        icon: 'error',
        title: 'Upload Gagal',
        text: '<?= addslashes($errorMsg) ?>',
        confirmButtonText: 'OK'
    });
<?php endif; ?>
</script>

</html>