<?php
// form_minjam_aset.php

// Koneksi Database
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Amankan input dari form
  $nama_instruktur = $conn->real_escape_string($_POST['nama_instruktur']);
  $wa_instruktur = $conn->real_escape_string($_POST['wa_instruktur']);
  $judul_praktik = $conn->real_escape_string($_POST['judul_praktik']);
  $tgl_praktik = $conn->real_escape_string($_POST['tgl_praktik']);
  $tgl_minjam = $conn->real_escape_string($_POST['tgl_minjam']);
  $waktu_minjam = $conn->real_escape_string($_POST['waktu_minjam']);
  $ruang_guna = $conn->real_escape_string($_POST['ruang_guna']);
  $gedung_guna = $conn->real_escape_string($_POST['gedung_guna']);
  $barang_minjam = $conn->real_escape_string($_POST['barang_minjam']);
  $jumlah_minjam = (int) $_POST['jumlah_minjam'];
  $satuan_jumlah = $conn->real_escape_string($_POST['satuan_jumlah']);
  $status_minjam = "Pending"; // default

  // Query insert ke tb_minjam
  $sqlInsert = "INSERT INTO tb_minjam 
        (nama_instruktur, wa_instruktur, judul_praktik, tgl_praktik, 
         tgl_minjam, waktu_minjam, ruang_guna, gedung_guna, 
         barang_minjam, jumlah_minjam, satuan_jumlah, status_minjam)
        VALUES 
        ('$nama_instruktur', '$wa_instruktur', '$judul_praktik', '$tgl_praktik', 
         '$tgl_minjam', '$waktu_minjam', '$ruang_guna', '$gedung_guna',
         '$barang_minjam', $jumlah_minjam, '$satuan_jumlah', '$status_minjam')";

  if ($conn->query($sqlInsert) === TRUE) {
    echo "Data berhasil disimpan dengan status Pending!";
  } else {
    echo "Error: " . $conn->error;
  }
}

$conn->close();

// Jika masih ingin include file UI dari folder ../UI/
foreach (glob("../../UI/*.php") as $uiFile) {
  include_once($uiFile);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Peminjaman Barang</title>
  <!-- Google Fonts (Poppins) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- CSS Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- JS Bootstrap (bundle termasuk Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
  <script src="plugin_peminjaman.js"></script>
  <style>
    /* Global Styles */
    body {
      font-family: "Poppins", sans-serif;
      background-color: #f4f7fa;
      overflow-x: hidden;
      margin: 0;
      padding: 0;
      transition: background-color 0.3s, color 0.3s;
    }

    body.dark-theme {
      background-color: #222;
      color: #eee;
    }

    body.dark-theme .navbar-custom {
      /* Removed !important */
      background-color: rgba(17, 17, 17, 0.8);
      color: #fff;
    }

    body.dark-theme .navbar-custom a {
      /* Removed !important */
      color: #fff;
    }

    body.dark-theme .sidebar {
      background: linear-gradient(135deg, #000, #333);
    }

    body.dark-theme .content,
    body.dark-theme .form-card {
      background-color: #333;
      color: #eee;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 20px;
      left: 20px;
      bottom: 20px;
      width: 250px;
      height: calc(100vh - 40px);
      background: linear-gradient(135deg, #151515, #2a2a2a);
      color: #fff;
      padding: 20px;
      border-radius: 8px;
      display: flex;
      flex-direction: column;
      transition: all 0.3s;
      z-index: 1000;
      /* Adjusted z-index */
    }

    .sidebar .brand {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 2rem;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
      /* Perubahan: gunakan flex-grow untuk mendorong tombol Keluar ke bawah */
      flex-grow: 1;
    }

    .sidebar .nav-link {
      color: #cfcfcf;
      margin-bottom: 0.8rem;
      padding: 8px 12px;
      border-radius: 8px;
      text-decoration: none;
      transition: background 0.2s;
      display: flex;
      align-items: center;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: rgba(255, 255, 255, 0.1);
      color: #fff;
    }

    .sidebar .nav-link i {
      margin-right: 12px;
      width: 20px;
      text-align: center;
    }

    .sidebar .logout {
      margin-top: auto;
    }

    /* Navbar */
    .navbar-custom {
      position: fixed;
      top: 20px;
      left: 20px;
      right: 20px;
      z-index: 1100;
      background-color: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(10px);
      color: #333;
      border-radius: 8px;
      padding: 10px 20px;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .navbar-custom a {
      /* Removed !important */
      color: #333;
      text-decoration: none;
    }

    .navbar-left {
      display: flex;
      align-items: center;
    }

    .navbar-left .toggle-btn {
      margin-right: 10px;
      border: none;
      background: none;
      font-size: 1rem;
      cursor: pointer;
      color: #333;
    }

    .navbar-left .navbar-brand {
      font-weight: 600;
      /* Removed !important */
      color: #333;
      text-decoration: none;
    }

    /* Content */
    .content {
      /* Adjusted margin to account for sidebar width + padding */
      margin: 100px 20px 20px calc(250px + 40px + 20px);
      /* sidebar-width + sidebar-padding + margin-right */
      transition: margin 0.3s;
    }

    .content .content-wrapper {
      max-width: 900px;
      margin: 0 auto;
      padding: 0 15px;
    }

    /* Form Image */
    .form-image {
      width: 100%;
      height: 250px;
      object-fit: cover;
      display: block;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }

    /* Form Card */
    .form-card {
      background: #fff;
      border-radius: 8px;
      padding: 2rem;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .form-card h2 {
      margin-bottom: 1.5rem;
      text-align: center;
      font-weight: 600;
      color: #333;
    }

    fieldset {
      border: 1px solid #ccc;
      border-radius: 4px;
      padding: 1rem;
      margin-bottom: 1.5rem;
    }

    legend {
      font-weight: 600;
      padding: 0 10px;
      color: #238eb1ff;
    }

    .informasi-dasar .form-group {
      margin-bottom: 1rem;
    }

    #last_update {
      background-color: #e9ecef;
    }

    .btn-submit {
      display: block;
      width: 100%;
      padding: 0.75rem;
      background: #578FCA;
      color: #fff;
      border: none;
      border-radius: 4px;
      font-size: 1rem;
      font-weight: 500;
      transition: background 0.3s;
      margin-top: 20px;
    }

    .btn-submit:hover {
      background: #4178a8;
    }

    /* Floating Settings Window */
    .settings-window {
      position: fixed;
      top: 120px;
      right: 30px;
      width: 300px;
      background-color: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      z-index: 2000;
      display: none;
      transition: all 0.3s;
    }

    body.dark-theme .settings-window {
      background-color: rgba(0, 0, 0, 0.7);
      color: #fff;
    }

    /* Responsive Styles */
    @media screen and (max-width: 768px) {
      .sidebar {
        display: none;
        position: fixed;
        top: 10% !important;
        right: 10% !important;
        left: auto !important;
        width: 80% !important;
        height: 80% !important;
        overflow-y: auto !important;
        background: rgba(0, 0, 0, 0.95) !important;
        border-radius: 12px !important;
        z-index: 9999 !important;
      }

      .navbar-custom {
        left: 20px;
        right: 20px;
        top: 20px;
      }

      .content {
        margin-left: 20px;
        margin-top: 100px;
      }

      .content .content-wrapper {
        max-width: 100%;
      }
    }

    .sidebar.show-portrait {
      display: flex;
      z-index: 9999;
      position: fixed;
      top: 10%;
      right: 10%;
      left: auto;
      width: 80%;
      height: 80%;
      overflow-y: auto;
      background: rgba(0, 0, 0, 0.95);
      border-radius: 12px;
    }

    @media screen and (max-width: 768px) {
      .sidebar {
        display: none;
      }

      .sidebar.show-portrait {
        display: flex;
        position: fixed;
        top: 10%;
        right: 10%;
        left: auto;
        width: 80%;
        height: 80%;
        overflow-y: auto;
        background: rgba(0, 0, 0, 0.95);
        border-radius: 12px;
        z-index: 9999;
      }

      .navbar-custom {
        left: 20px;
        right: 20px;
        top: 20px;
      }

      .content {
        margin-left: 20px;
        margin-top: 100px;
      }
    }
  </style>
</head>

<body>
  <?php
  // Koneksi ke database asiaap
  $conn = new mysqli("localhost", "root", "", "asiaap");
  if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
  }

  $barang = null;

  // Jika barcode sudah di-scan / diinput
  if (isset($_POST['scan_barcode'])) {
    $barcode = $_POST['barcode'];
    $sql = "SELECT * FROM tb_aset WHERE barcode = '$barcode'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      $barang = $result->fetch_assoc();
    } else {
      $error = "Barang dengan barcode $barcode tidak ditemukan!";
    }
  }
  ?>

  <div class="content">
    <div class="content-wrapper">
      <img src="../../images/updl.png" alt="Gambar Barang" class="img-fluid form-image">
      <h2>Form Peminjaman Barang</h2>

      <!-- Section: Form Identitas Instruktur Luar -->
      <fieldset class="mb-4">
        <legend>Form Identitas Instruktur Luar</legend>
        <form id="formIdentitas">
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="nama_instruktur" class="form-label">Nama Instruktur</label>
              <input type="text" id="nama_instruktur" name="nama_instruktur" class="form-control"
                placeholder="Masukkan nama instruktur" required>
            </div>
            <div class="col-md-6">
              <label for="no_wa" class="form-label">No. Whatsapp</label>
              <input type="text" id="no_wa" name="no_wa" class="form-control" placeholder="08xxxxxxxxxx" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="judul_praktikum" class="form-label">Judul Praktikum</label>
              <input type="text" id="judul_praktikum" name="judul_praktikum" class="form-control"
                placeholder="Masukkan judul praktikum" required>
            </div>
            <div class="col-md-6">
              <label for="tanggal_praktikum" class="form-label">Tanggal Praktikum</label>
              <input type="date" id="tanggal_praktikum" name="tanggal_praktikum" class="form-control" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 text-end">
              <button type="button" class="btn btn-primary" id="btnLanjut">Lanjut</button>
            </div>
          </div>
        </form>
      </fieldset>

      <!-- Modal Pop Up Form Peminjaman Barang -->
      <div class="modal fade" id="modalPeminjaman" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">

            <form action="submit_peminjaman.php" method="post">
              <!-- Header -->
              <div class="modal-header">
                <h5 class="modal-title">Form Peminjaman Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <!-- Body -->
              <div class="modal-body">
                <!-- Hidden input -->
                <input type="hidden" name="nama_instruktur" id="hidden_nama_instruktur">
                <input type="hidden" name="no_wa_instruktur" id="hidden_no_wa">
                <input type="hidden" name="judul_praktikum" id="hidden_judul_praktikum">
                <input type="hidden" name="tanggal_praktikum" id="hidden_tanggal_praktikum">

                <!-- Section Pilih Barang -->
                <fieldset class="mb-4">
                  <legend>Pilih Barang</legend>

                  <!-- Peralatan Kerja -->
                  <div class="mb-3 kategori-group" data-kategori="Peralatan Kerja">
                    <label class="form-label fw-bold">Peralatan Kerja</label>
                    <div class="input-group mb-2 barang-row">
                      <input type="text" class="form-control" name="nama_barang[]" placeholder="Nama Barang">
                      <input type="number" class="form-control" name="jumlah[]" placeholder="Jumlah">
                      <select class="form-select" name="satuan[]">
                        <option value="">Pilih Satuan</option>
                        <option value="Unit">Unit</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Set">Set</option>
                        <option value="Box">Box</option>
                        <option value="Toolset">Toolset</option>
                        <option value="Kit">Kit</option>
                      </select>
                      <button type="button" class="btn btn-outline-dark tambah-btn">+</button>
                    </div>
                  </div>

                  <!-- Alat Ukur -->
                  <div class="mb-3 kategori-group" data-kategori="Alat Ukur">
                    <label class="form-label fw-bold">Alat Ukur</label>
                    <div class="input-group mb-2 barang-row">
                      <input type="text" class="form-control" name="nama_barang[]" placeholder="Nama Barang">
                      <input type="number" class="form-control" name="jumlah[]" placeholder="Jumlah">
                      <select class="form-select" name="satuan[]">
                        <option value="">Pilih Satuan</option>
                        <option value="Unit">Unit</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Set">Set</option>
                        <option value="Box">Box</option>
                        <option value="Pack">Pack</option>
                      </select>
                      <button type="button" class="btn btn-outline-dark tambah-btn">+</button>
                    </div>
                  </div>

                  <!-- Simulator -->
                  <div class="mb-3 kategori-group" data-kategori="Simulator">
                    <label class="form-label fw-bold">Simulator</label>
                    <div class="input-group mb-2 barang-row">
                      <input type="text" class="form-control" name="nama_barang[]" placeholder="Nama Barang">
                      <input type="number" class="form-control" name="jumlah[]" placeholder="Jumlah">
                      <select class="form-select" name="satuan[]">
                        <option value="">Pilih Satuan</option>
                        <option value="Unit">Unit</option>
                        <option value="Set">Set</option>
                        <option value="Box">Box</option>
                        <option value="Kit">Kit</option>
                      </select>
                      <button type="button" class="btn btn-outline-dark tambah-btn">+</button>
                    </div>
                  </div>

                  <!-- APD -->
                  <div class="mb-3 kategori-group" data-kategori="APD">
                    <label class="form-label fw-bold">APD</label>
                    <div class="input-group mb-2 barang-row">
                      <input type="text" class="form-control" name="nama_barang[]" placeholder="Nama Barang">
                      <input type="number" class="form-control" name="jumlah[]" placeholder="Jumlah">
                      <select class="form-select" name="satuan[]">
                        <option value="">Pilih Satuan</option>
                        <option value="Unit">Unit</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Set">Set</option>
                        <option value="Box">Box</option>
                        <option value="Pack">Pack</option>
                        <option value="Pair">Pair (Pasang)</option>
                      </select>
                      <button type="button" class="btn btn-outline-dark tambah-btn">+</button>
                    </div>
                  </div>

                  <!-- Material -->
                  <div class="mb-3 kategori-group" data-kategori="Material">
                    <label class="form-label fw-bold">Material</label>
                    <div class="input-group mb-2 barang-row">
                      <input type="text" class="form-control" name="nama_barang[]" placeholder="Nama Barang">
                      <input type="number" class="form-control" name="jumlah[]" placeholder="Jumlah">
                      <select class="form-select" name="satuan[]">
                        <option value="">Pilih Satuan</option>
                        <option value="Gram">Gram (gr)</option>
                        <option value="Kilogram">Kilogram (kg)</option>
                        <option value="Liter">Liter (L)</option>
                        <option value="Mililiter">Mililiter (ml)</option>
                        <option value="Meter">Meter (m)</option>
                        <option value="Centimeter">Centimeter (cm)</option>
                        <option value="Roll">Roll</option>
                        <option value="Pack">Pack</option>
                        <option value="Botol">Botol</option>
                        <option value="Bungkus">Bungkus</option>
                        <option value="Lembar">Lembar</option>
                      </select>
                      <button type="button" class="btn btn-outline-dark tambah-btn">+</button>
                    </div>
                  </div>
                </fieldset>

                <fieldset class="mb-4">
                  <legend>Keterangan Peminjaman</legend>
                  <div class="row mb-3">
                    <div class="col-md-6">
                      <label class="form-label">Waktu Peminjaman</label>
                      <input type="time" name="waktu_pinjam" class="form-control" required>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-md-6">
                      <label class="form-label">Ruang Penggunaan</label>
                      <input type="text" name="ruang_penggunaan" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Gedung Penggunaan</label>
                      <input type="text" name="gedung_penggunaan" class="form-control" required>
                    </div>
                  </div>
                </fieldset>
              </div>

              <!-- Footer Modal -->
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Lanjut Peminjaman</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Modal Detail Barang
      <div class="modal fade" id="detailBarangModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Detail Barang Dipinjam</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Serial Nomor</th>
                    <th>Jumlah</th>
                    <th>Satuan Jumlah</th>
                    <th>Barcode</th>
                    <th>Foto Barang</th>
                  </tr>
                </thead>
                <tbody id="detailBarangTable">
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div> -->

      <!-- Modal Konfirmasi Submit -->
      <div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="submitModalLabel">Status Proses</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="submitModalBody">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
      </div>

 <!-- Tabel Daftar Peminjaman -->
<div class="card mt-4 shadow">
  <div class="card-header bg-primary text-white">
    <h6 class="mb-0">Daftar Peminjaman Barang Instruktur Luar</h6>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
      <table class="table table-striped table-hover align-middle mb-0" style="width:100%; font-size:14px;">
        <thead class="table-primary text-center">
          <tr>
            <th style="width: 50px;">No</th>
            <th style="min-width: 180px;">Nama Instruktur</th>
            <th style="min-width: 120px;">No WA</th>
            <th style="min-width: 200px;">Judul Praktikum</th>
            <th style="min-width: 140px;">Tanggal Praktikum</th>
            <th style="min-width: 180px;">Dibuat</th>
            <th style="min-width: 100px;">Status</th>
            <th style="min-width: 160px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $conn = new mysqli("localhost", "root", "", "asiaap");
          if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
          }

          $sql = "SELECT id_minjam, nama_instruktur, wa_instruktur, judul_praktik, 
                        tgl_praktik, tgl_minjam, waktu_minjam, ruang_guna, gedung_guna, 
                        barang_minjam, jumlah_minjam, satuan_jumlah, status_minjam, created_at
                  FROM tb_minjam
                  ORDER BY created_at DESC";
          $result = $conn->query($sql);

          $no = 1;
          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              // Tentukan badge status
              $statusClass = "bg-secondary";
              if ($row['status_minjam'] == "Pending") {
                $statusClass = "bg-warning text-dark";
              } elseif ($row['status_minjam'] == "Ready") {
                $statusClass = "bg-success";
              } elseif ($row['status_minjam'] == "Not Ready") {
                $statusClass = "bg-danger";
              }

              echo "<tr>
                <td class='text-center'>" . $no++ . "</td>
                <td>" . htmlspecialchars($row['nama_instruktur']) . "</td>
                <td>" . htmlspecialchars($row['wa_instruktur']) . "</td>
                <td>" . htmlspecialchars($row['judul_praktik']) . "</td>
                <td class='text-center'>" . htmlspecialchars($row['tgl_praktik']) . "</td>
                <td class='text-center'>" . htmlspecialchars($row['created_at']) . "</td>
                <td class='text-center'>
                  <span class='badge $statusClass'>" . htmlspecialchars($row['status_minjam']) . "</span>
                </td>
                <td class='text-center'>
                  <!-- Tombol Detail -->
                  <button 
                    class='btn btn-sm btn-info text-white btn-detail' 
                    data-bs-toggle='modal' 
                    data-bs-target='#detailModal'
                    data-nama='" . htmlspecialchars($row['nama_instruktur']) . "'
                    data-wa='" . htmlspecialchars($row['wa_instruktur']) . "'
                    data-judul='" . htmlspecialchars($row['judul_praktik']) . "'
                    data-tgl_praktik='" . htmlspecialchars($row['tgl_praktik']) . "'
                    data-tgl_pinjam='" . htmlspecialchars($row['tgl_minjam']) . "'
                    data-waktu='" . htmlspecialchars($row['waktu_minjam']) . "'
                    data-ruang='" . htmlspecialchars($row['ruang_guna']) . "'
                    data-gedung='" . htmlspecialchars($row['gedung_guna']) . "'
                    data-barang='" . htmlspecialchars($row['barang_minjam']) . "'
                    data-jumlah='" . htmlspecialchars($row['jumlah_minjam']) . "'
                    data-satuan='" . htmlspecialchars($row['satuan_jumlah']) . "'
                    data-status='" . htmlspecialchars($row['status_minjam']) . "'>
                    <i class='bi bi-eye'></i>
                  </button>

                  <!-- Tombol Barang -->
                  <button class='btn btn-sm btn-secondary btn-barang' 
                          type='button'
                          data-target='barang" . $row['id_minjam'] . "'>
                    <i class='bi bi-box-seam'></i>
                  </button>

                  <!-- Tombol Edit -->
                  <a href='edit_minjam.php?id=" . $row['id_minjam'] . "' 
                     class='btn btn-sm btn-warning text-white'>
                     <i class='bi bi-pencil-square'></i>
                  </a>

                  <!-- Tombol Hapus -->
                  <a href='hapus_minjam.php?id=" . $row['id_minjam'] . "' 
                     class='btn btn-sm btn-danger' 
                     onclick=\"return confirm('Yakin ingin menghapus data ini?');\">
                     <i class='bi bi-trash'></i>
                  </a>
                </td>
              </tr>";

              // Tambahan row untuk dropdown barang
                    echo "<tr class='collapse' id='barang" . $row['id_minjam'] . "'>
              <td colspan='8'>
                <div class='p-2'>
                  <strong>Barang yang dipinjam:</strong><br>";

              $barangArr = explode('|', $row['barang_minjam']);
              $jumlahArr = explode('|', $row['jumlah_minjam']);
              $satuanArr = explode('|', $row['satuan_jumlah']);

              if (!empty($barangArr) && $barangArr[0] != "") {
                  echo "<ul>";
                  foreach ($barangArr as $i => $barang) {
                      $jumlah = isset($jumlahArr[$i]) ? (int)$jumlahArr[$i] : 0;
                      $satuan = isset($satuanArr[$i]) ? $satuanArr[$i] : '';
                      echo "<li>" . htmlspecialchars($barang) . " ($jumlah " . htmlspecialchars($satuan) . ")</li>";
                  }
                  echo "</ul>";
              } else {
                  echo "(Belum ada barang)";
              }

              echo "      </div>
                      </td>
                    </tr>";
                    }
                  } else {
                    echo "<tr><td colspan='8' class='text-center'>Belum ada data peminjaman.</td></tr>";
                  }

                  $conn->close();
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Detail Peminjaman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tr><th>Nama Instruktur</th><td id="detailNama"></td></tr>
          <tr><th>No. WA</th><td id="detailWa"></td></tr>
          <tr><th>Judul Praktikum</th><td id="detailJudul"></td></tr>
          <tr><th>Tanggal Praktikum</th><td id="detailTglPraktik"></td></tr>
          <tr><th>Tanggal Pinjam</th><td id="detailTglPinjam"></td></tr>
          <tr><th>Waktu Pinjam</th><td id="detailWaktu"></td></tr>
          <tr><th>Ruang Penggunaan</th><td id="detailRuang"></td></tr>
          <tr><th>Gedung Penggunaan</th><td id="detailGedung"></td></tr>
          <tr><th>Barang</th><td id="detailBarang"></td></tr>
          <tr><th>Status</th><td id="detailStatus"></td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Isi modal detail
  const detailButtons = document.querySelectorAll('.btn-detail');
  detailButtons.forEach(button => {
    button.addEventListener('click', function () {
      document.getElementById('detailNama').innerText = this.getAttribute('data-nama');
      document.getElementById('detailWa').innerText = this.getAttribute('data-wa');
      document.getElementById('detailJudul').innerText = this.getAttribute('data-judul');
      document.getElementById('detailTglPraktik').innerText = this.getAttribute('data-tgl_praktik');
      document.getElementById('detailTglPinjam').innerText = this.getAttribute('data-tgl_pinjam');
      document.getElementById('detailWaktu').innerText = this.getAttribute('data-waktu');
      document.getElementById('detailRuang').innerText = this.getAttribute('data-ruang');
      document.getElementById('detailGedung').innerText = this.getAttribute('data-gedung');
      let barang = this.getAttribute('data-barang').split('|');
      let jumlah = this.getAttribute('data-jumlah').split('|');
      let satuan = this.getAttribute('data-satuan').split('|');

      let listHTML = "<ul>";
      barang.forEach((b, i) => {
        if (b.trim() !== "") {
          listHTML += "<li>" + b + " (" + (jumlah[i] ?? 0) + " " + (satuan[i] ?? "") + ")</li>";
        }
      });
      listHTML += "</ul>";
      document.getElementById('detailBarang').innerHTML = listHTML;
      document.getElementById('detailStatus').innerText = this.getAttribute('data-status');
    });
  });

  // Toggle barang buka/tutup
  const barangButtons = document.querySelectorAll('.btn-barang');
  barangButtons.forEach(button => {
    button.addEventListener('click', function () {
      const targetId = this.getAttribute('data-target');
      const targetRow = document.getElementById(targetId);

      if (targetRow.classList.contains('show')) {
        targetRow.classList.remove('show'); // tutup jika terbuka
      } else {
        targetRow.classList.add('show'); // buka jika tertutup
      }
    });
  });
});
</script>

      <!-- Footer -->
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Ajukan Peminjaman</button>
      </div>

      <script>
        document.addEventListener("DOMContentLoaded", function () {
          const btnLanjut = document.getElementById('btnLanjut');

          if (btnLanjut) {
            btnLanjut.addEventListener('click', function () {
              // Ambil nilai dari form identitas
              const namaInstruktur = document.getElementById('nama_instruktur').value.trim();
              const noWa = document.getElementById('no_wa').value.trim();
              const judulPraktikum = document.getElementById('judul_praktikum').value.trim();
              const tanggalPraktikum = document.getElementById('tanggal_praktikum').value;

              // Validasi
              if (!namaInstruktur || !noWa || !judulPraktikum || !tanggalPraktikum) {
                alert("Mohon lengkapi semua data identitas terlebih dahulu!");
                return;
              }

              // Isi hidden input di modal
              document.getElementById('hidden_nama_instruktur').value = namaInstruktur;
              document.getElementById('hidden_no_wa').value = noWa;
              document.getElementById('hidden_judul_praktikum').value = judulPraktikum;
              document.getElementById('hidden_tanggal_praktikum').value = tanggalPraktikum;

              // Tampilkan modal
              const modalElement = document.getElementById('modalPeminjaman');
              const modal = new bootstrap.Modal(modalElement);
              modal.show();
            });
          }
        });
      </script>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
        // Inisialisasi Modal Bootstrap
        const submitResultModal = new bootstrap.Modal(document.getElementById('submitModal'), {});
        const submitModalBody = document.getElementById('submitModalBody');

        // Mapping data asset dari PHP ke JavaScript
        const assetMapping = <?php echo json_encode($assetMapping); ?>;

        // Referensi ke tombol submit
        const submitButton = document.getElementById('submitBtn');
        if (!submitButton) {
          console.error("Elemen dengan ID 'submitBtn' (tombol submit) tidak ditemukan!");
        }

        function resetFormFields(resetIdentity = false) {
          const formElements = document.querySelectorAll('#kamarForm input, #kamarForm select, #kamarForm textarea');

          formElements.forEach(element => {
            const fieldName = element.name;
            let shouldReset = false;

            if (resetIdentity) {
              if (fieldName !== 'siteFilter') {
                shouldReset = true;
              }
            } else {
              if (fieldName !== 'id_name' && fieldName !== 'bulan' && fieldName !== 'tahun' && fieldName !== 'site' && fieldName !== 'siteFilter' && fieldName !== 'last_update') {
                shouldReset = true;
              }
            }

            if (shouldReset) {
              if (element.type === 'select-one') {
                if (fieldName === 'bulan' || fieldName === 'tahun') {
                  element.value = '';
                } else {
                  const defaultOption = element.querySelector('option[value=""], option:first-child');
                  if (defaultOption) {
                    element.value = defaultOption.value;
                  } else {
                    element.value = '';
                  }
                }
              } else if (element.type === 'file') {
                element.value = null;
                const fotoPreview = document.getElementById('foto_preview');
                const fotoLabel = document.getElementById('foto_label');
                const fotoLocation = document.getElementById('foto_location');
                if (fotoPreview) fotoPreview.src = '';
                if (fotoPreview) fotoPreview.style.display = 'none';
                if (fotoLabel) fotoLabel.style.display = 'none';
                if (fotoLocation) fotoLocation.textContent = '';
                if (fotoLocation) fotoLocation.style.display = 'none';

                const uploadFotoInput = document.getElementById('foto_ketidaksesuaiaan_fasilitas_kamar');
                if (uploadFotoInput) {
                  uploadFotoInput.removeAttribute('required');
                }

              } else if (element.tagName === 'TEXTAREA') {
                element.value = '';
              }
              else if (element.tagName === 'INPUT') {
                if (element.type === 'text' || element.type === 'number') {
                  element.value = '';
                }
              }
            }
          });

          if (resetIdentity) {
            const bulanSelect = document.getElementById('bulan');
            const tahunSelect = document.getElementById('tahun');
            if (bulanSelect) bulanSelect.value = '';
            if (tahunSelect) tahunSelect.value = '';
          }
          resetHiddenFields();
        }

        function validateForm() {
          const form = document.getElementById('kamarForm');
          const requiredElements = form.querySelectorAll('input[required]:not([type="hidden"]):not([readonly]), select[required], textarea[required]');
          let firstEmptyField = null;

          for (let i = 0; i < requiredElements.length; i++) {
            const element = requiredElements[i];
            if (element.value.trim() === '') {
              if (!firstEmptyField) {
                firstEmptyField = element;
              }
              element.classList.add('is-invalid');
            } else {
              element.classList.remove('is-invalid');
            }
          }

          if (firstEmptyField) {
            requiredElements.forEach(el => el.classList.remove('is-invalid'));

            const label = form.querySelector(`label[for="${firstEmptyField.id}"]`);
            const fieldName = label ? label.textContent.replace(':', '').trim() : firstEmptyField.name;

            Swal.fire({
              title: 'Peringatan!',
              text: `Field "${fieldName}" masih kosong. Mohon lengkapi semua data yang dibutuhkan.`,
              icon: 'warning'
            }).then(() => {
              firstEmptyField.classList.add('is-invalid');
              firstEmptyField.focus();
            });
            return false;
          }

          requiredElements.forEach(el => el.classList.remove('is-invalid'));
          return true;
        }


        function submitForm() {
          const form = document.getElementById('kamarForm');
          const formData = new FormData(form);

          const existingDataMessage = document.getElementById('existing-data-message');
          if (existingDataMessage) existingDataMessage.classList.add('d-none');


          Swal.fire({
            title: 'Memproses...',
            text: 'Sedang menyimpan data...',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });


          fetch(form.action, {
            method: form.method,
            body: formData
          })
            .then(response => {
              const contentType = response.headers.get("content-type");
              if (!contentType || !contentType.includes("application/json")) {
                throw new TypeError("Respons bukan JSON. Mungkin ada error di script PHP.");
              }
              return response.json();
            })
            .then(data => {
              Swal.close();

              submitModalBody.innerHTML = data.message;

              if (data.status === 'success') {
                document.getElementById('submitModalLabel').textContent = 'Sukses!';
                submitModalBody.style.color = 'green';

                submitResultModal.show();

                document.getElementById('submitModal').addEventListener('hidden.bs.modal', function (event) {
                  document.getElementById('id_name').value = '';
                  document.getElementById('site').value = '';
                  document.getElementById('bulan').value = '';
                  document.getElementById('tahun').value = '';
                  resetHiddenFields();

                  loadKamarData();
                  filterIdNames();
                }, { once: true });

              } else if (data.status === 'error') {
                document.getElementById('submitModalLabel').textContent = 'Error!';
                submitModalBody.style.color = 'red';
                submitResultModal.show();
              } else {
                submitModalBody.innerHTML = 'Respons server tidak terduga: ' + JSON.stringify(data);
                document.getElementById('submitModalLabel').textContent = 'Error Respons';
                submitModalBody.style.color = 'orange';
                submitResultModal.show();
              }
            })
            .catch(error => {
              console.error('Fetch Error submitting form:', error);
              Swal.close();

              submitModalBody.innerHTML = 'Terjadi kesalahan jaringan atau server. Silakan coba lagi. Detail: ' + error.message;
              document.getElementById('submitModalLabel').textContent = 'Error Jaringan';
              submitModalBody.style.color = 'red';
              submitResultModal.show();

            });
        }
      </script>
      <script>
        document.addEventListener("DOMContentLoaded", function () {
          const detailModal = document.getElementById('detailModal');

          detailModal.addEventListener('show.bs.modal', function (event) {
            let button = event.relatedTarget;

            // Isi detail dari data-* attribute
            document.getElementById('detailNama').innerText = button.getAttribute('data-nama') || "-";
            document.getElementById('detailWa').innerText = button.getAttribute('data-wa') || "-";
            document.getElementById('detailJudul').innerText = button.getAttribute('data-judul') || "-";
            document.getElementById('detailTglPraktik').innerText = button.getAttribute('data-tgl_praktik') || "-";
            document.getElementById('detailTglPinjam').innerText = button.getAttribute('data-tgl_pinjam') || "-";
            document.getElementById('detailWaktu').innerText = button.getAttribute('data-waktu') || "-";
            document.getElementById('detailRuang').innerText = button.getAttribute('data-ruang') || "-";
            document.getElementById('detailGedung').innerText = button.getAttribute('data-gedung') || "-";
            document.getElementById('detailBarang').innerText = button.getAttribute('data-barang') || "-";

            // Status dengan badge warna
            let status = button.getAttribute('data-status') || "Pending"; // fallback
            let statusTd = document.getElementById('detailStatus');

            if (statusTd) {
              let badgeClass = {
                "Pending": "badge bg-warning text-dark",
                "Ready": "badge bg-success",
                "Not Ready": "badge bg-danger"
              }[status] || "badge bg-secondary";

              statusTd.innerHTML = `<span class="${badgeClass}">${status}</span>`;
            }
          });
        });
      </script>


</body>

</html>