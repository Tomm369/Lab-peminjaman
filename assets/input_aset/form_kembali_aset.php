<?php
// form_kembali_aset.php

// Konfigurasi koneksi database
$host = "localhost";
$username = "root";        // Sesuaikan dengan konfigurasi Anda
$password = "";            // Sesuaikan dengan konfigurasi Anda
$database = "asiaap";      // Sesuaikan dengan database Anda

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil semua data aset dari tb_aset
$sql = "SELECT id_aset, nama_barang, serial_nomor, barcode, jumlah_aset, status 
        FROM tb_aset 
        ORDER BY id_aset ASC";
$result = $conn->query($sql);

// Buat array mapping aset
$assetMapping = array();
while ($row = $result->fetch_assoc()) {
  $idAset = $row['id_aset'];
  $nama = $row['nama_barang'];
  $assetMapping[$idAset] = $nama;
}

 $barang = null;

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
  <title>Form Pengembalian Barang</title>
  <!-- Google Fonts (Poppins) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
      color: #4285f4;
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

    .modal-backdrop.show {
      opacity: 0.5;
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
  
  <div class="content">
    <div class="content-wrapper">
      <img src="../../images/updl.png" alt="Gambar Barang" class="img-fluid form-image">
      <h2>Form Pengembalian Barang</h2>

      <!-- Section 1: Scan Barcode -->
      <fieldset class="mb-4">
        <legend>Scan / Input Barcode</legend>
        <form method="post">
          <div class="row mb-3">
            <div class="col-md-8">
              <input type="text" name="barcode" class="form-control" placeholder="Scan / Masukkan Barcode" required>
            </div>
            <div class="col-md-4">
              <button type="submit" name="scan_barcode" class="btn btn-primary">Cari Barang</button>
            </div>
          </div>
        </form>
      </fieldset>

      <!-- Section 2: Informasi Barang -->
      <?php if ($barang): ?>
        <fieldset class="mb-4">
          <legend>Informasi Dasar Barang</legend>
          <div class="mb-3">
            <label>Nama Barang:</label>
            <input type="text" class="form-control" value="<?= $barang['nama_barang'] ?>" readonly>
          </div>
          <div class="mb-3">
            <label>Serial Nomor:</label>
            <input type="text" class="form-control" value="<?= $barang['serial_nomor'] ?>" readonly>
          </div>
          <div class="mb-3">
            <label>Site:</label>
            <input type="text" class="form-control" value="<?= $barang['site'] ?>" readonly>
          </div>
          <div class="mb-3">
            <label>Laboratorium / Kategori:</label>
            <input type="text" class="form-control" value="<?= $barang['kategori_aset'] ?>" readonly>
          </div>
          <div class="mb-3">
            <label>Jumlah Tersedia:</label>
            <input type="text" class="form-control" value="<?= $barang['jumlah_aset'] ?>" readonly>
          </div>
          <div class="mb-3">
            <label>Status:</label>
            <input type="text" class="form-control" value="<?= $barang['status'] ?>" readonly>
          </div>
        </fieldset>

        <!-- Section 3: Form Pengembalian -->
        <fieldset class="mb-4">
          <legend>Formulir Pengembalian</legend>
          <form action="submit_Pengembalian.php" method="post">
            <input type="hidden" name="id_aset" value="<?= $barang['id_aset'] ?>">
            <input type="hidden" name="barcode" value="<?= $barang['barcode'] ?>">

            <div class="mb-3">
              <label>Tanggal Pengembalian:</label>
              <input type="date" name="tgl_pinjam" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Waktu Pengembalian:</label>
              <input type="time" name="waktu_pinjam" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Jumlah Dipinjam:</label>
              <input type="number" name="jumlah_pinjam" class="form-control" min="1" max="<?= $barang['jumlah_aset'] ?>"
                required>
            </div>
            <div class="mb-3">
              <label>Ruang Penggunaan:</label>
              <input type="text" name="ruang_penggunaan" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Gedung Penggunaan:</label>
              <input type="text" name="gedung_penggunaan" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Nomor WhatsApp:</label>
              <input type="text" name="no_wa" class="form-control" placeholder="08xxxxxxxxxx" required>
            </div>

            <button type="submit" class="btn btn-success">Ajukan Pengembalian</button>
          </form>
        </fieldset>
      <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Floating Settings Window -->
  <div class="settings-window" id="settingsWindow">
    <h5>Pengaturan</h5>
    <hr>
    <p>Ubah Tema:</p>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="themeOptions" id="themeLight" value="light" checked>
      <label class="form-check-label" for="themeLight">Cerah</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="themeOptions" id="themeDark" value="dark">
      <label class="form-check-label" for="themeDark">Gelap</label>
    </div>
    <hr>
    <button class="btn btn-secondary btn-sm" id="closeSettingsBtn">Tutup</button>
  </div>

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

    function resetHiddenFields() {
      document.getElementById('status_kamar').value = '';
      document.getElementById('kenyamanan').value = '';
      document.getElementById('kelengkapan_kamar').value = '';
    }

    function computeStatusKamar() {
      var fields = ["tempat_tidur_lengkap", "lemari_pakaian", "meja_dan_kursi", "ac", "kondisi_sipil_umum", "kondisi_umum_kamar_mandi"];
      var status_kamar = "BISA DIGUNAKAN";
      for (var i = 0; i < fields.length; i++) {
        var val = document.getElementById(fields[i]).value;
        if (val === "Ada Kondisi Rusak" || val === "Tidak Ada" || val === "Kondisi Buruk") {
          status_kamar = "TIDAK BISA DIGUNAKAN";
          break;
        }
      }
      document.getElementById("status_kamar").value = status_kamar;
    }

    function computeKenyamanan() {
      var fields = ["kebersihan", "aroma", "penerangan", "sirkulasi_udara", "kondisi_air", "kondisi_sipil_detail"];
      var kenyamanan = "KONDISI BAIK";
      for (var i = 0; i < fields.length; i++) {
        var val = document.getElementById(fields[i]).value;
        if (val === "Kondisi Buruk") {
          kenyamanan = "PERLU PERHATIAN";
          break;
        }
      }
      document.getElementById("kenyamanan").value = kenyamanan;
    }

    function computeKelengkapanKamar() {
      var fields = [
        "tv_dan_remote", "remote_ac", "cermin_50_x_150_cm", "teko_pemanas",
        "keranjang_pakaian_kotor", "jam_dinding", "gantungan_pakaian_4_buah_per_peserta",
        "galon_air", "gelas", "cangkir", "sendok_teh", "rak_sepatu",
        "keset_kaki", "tempat_sampah", "sejadah", "gordyn", "jemuran_handuk",
        "shower_kamar_mandi", "wastafel_dan_kelengkapan", "closet_dan_kelengkapannya",
        "gantungan_di_kamar_mandi", "tempat_sampah_kamar_mandi", "keran_kamar_mandi",
        "lampu_kamar_mandi", "kursi_atau_sofa_lobby", "meja_makan_atau_meja_lobby"
      ];
      var kelengkapan_kamar = "SESUAI";
      for (var i = 0; i < fields.length; i++) {
        var val = document.getElementById(fields[i]).value;
        if (val === "Ada Kondisi Rusak" || val === "Tidak Ada") {
          kelengkapan_kamar = "PERLU PERBAIKAN";
          break;
        }
      }
      document.getElementById("kelengkapan_kamar").value = kelengkapan_kamar;
    }

    function computeAll() {
      computeStatusKamar();
      computeKenyamanan();
      computeKelengkapanKamar();
      return true;
    }

    function fillSite() {
      const idNameSelect = document.getElementById('id_name');
      const siteInput = document.getElementById('site');
      const selectedIdName = idNameSelect.value;

      if (selectedIdName && assetMapping[selectedIdName]) {
        siteInput.value = assetMapping[selectedIdName];
      } else {
        siteInput.value = '';
      }
      loadKamarData();
    }

    function filterIdNames() {
      const siteFilterSelect = document.getElementById('siteFilter');
      const idNameSelect = document.getElementById('id_name');
      const selectedSiteFilter = siteFilterSelect.value;

      idNameSelect.innerHTML = '<option value="">Pilih ID Name</option>';

      for (const idName in assetMapping) {
        if (selectedSiteFilter === "" || assetMapping[idName] === selectedSiteFilter) {
          const option = document.createElement('option');
          option.value = idName;
          option.textContent = idName;
          idNameSelect.appendChild(option);
        }
      }

      idNameSelect.value = "";
      document.getElementById('site').value = "";
      loadKamarData();
    }

    document.addEventListener('DOMContentLoaded', function () {
      if (submitButton) {
        filterIdNames();

        document.getElementById('siteFilter').addEventListener('change', filterIdNames);

        const kamarForm = document.getElementById('kamarForm');
        kamarForm.addEventListener('submit', function (event) {
          event.preventDefault();

          if (validateForm()) {
            computeAll();
            submitForm();
          }
        });

        document.getElementById('id_name').addEventListener('change', fillSite);

        loadKamarData();

        submitButton.disabled = true;
      } else {
        console.error("Form initialization failed: Submit button not found.");
      }

    });

    function loadKamarData() {
      const idName = document.getElementById('id_name').value;
      const formCard = document.querySelector('.form-card');
      let existingDataMessage = document.getElementById('existing-data-message');

      if (!existingDataMessage) {
        const messageDiv = document.createElement('div');
        messageDiv.id = 'existing-data-message';
        messageDiv.className = 'alert mt-3 d-none';
        formCard.insertBefore(messageDiv, formCard.firstChild);
        existingDataMessage = messageDiv;
      }

      existingDataMessage.textContent = '';
      existingDataMessage.classList.add('d-none');
      existingDataMessage.classList.remove('alert-success', 'alert-info', 'alert-danger');

      if (!idName) {
        resetFormFields(true);
        document.getElementById('last_update').value = '';
        resetHiddenFields();
        if (submitButton) submitButton.disabled = true;
        existingDataMessage.textContent = 'Silakan pilih ID Name untuk memulai.';
        existingDataMessage.classList.remove('d-none', 'alert-danger');
        existingDataMessage.classList.add('alert-info');

        return;
      }

      if (submitButton) submitButton.disabled = false;

      fetch('get_kamar_data.php?id_name=' + encodeURIComponent(idName))
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          if (data.status === 'found') {
            populateFormFields(data.data);
            existingDataMessage.textContent = 'Info: Menampilkan data terakhir diinput untuk ID Name (' + idName + '). Silakan lengkapi Bulan dan Tahun untuk entri baru.';
            existingDataMessage.classList.remove('d-none', 'alert-danger');
            existingDataMessage.classList.add('alert-info');
            document.getElementById('last_update').value = data.data.last_update;
          } else {
            if (data.status === 'error') {
              console.error('Error from get_kamar_data.php:', data.message);
              existingDataMessage.textContent = 'Terjadi kesalahan saat memuat data terakhir: ' + data.message;
              existingDataMessage.classList.remove('alert-success', 'alert-info');
              existingDataMessage.classList.add('alert-danger');
              if (submitButton) submitButton.disabled = true;
            } else {
              existingDataMessage.textContent = 'Info: Belum ada data diinput untuk ID Name (' + idName + '). Silakan lengkapi data kamar, Bulan, dan Tahun untuk entri baru.';
              existingDataMessage.classList.remove('alert-danger');
              existingDataMessage.classList.add('alert-success');
              if (submitButton) submitButton.disabled = false;
            }
            existingDataMessage.classList.remove('d-none');
            resetFormFields(true);
            document.getElementById('last_update').value = '';
            resetHiddenFields();
          }
        })
        .catch(error => {
          console.error('Fetch Error loading last kamar data:', error);
          existingDataMessage.textContent = 'Terjadi kesalahan jaringan saat memuat data terakhir. Silakan coba lagi.';
          existingDataMessage.classList.remove('d-none', 'alert-success', 'alert-info');
          existingDataMessage.classList.add('alert-danger');
          resetFormFields(true);
          resetHiddenFields();
          if (submitButton) submitButton.disabled = true;
        });
    }

    function populateFormFields(data) {
      const formElements = document.querySelectorAll('#kamarForm input, #kamarForm select, #kamarForm textarea');
      resetFormFields(false);

      formElements.forEach(element => {
        const fieldName = element.name;

        if (data.hasOwnProperty(fieldName) &&
          fieldName !== 'id_name' &&
          fieldName !== 'site' &&
          fieldName !== 'bulan' &&
          fieldName !== 'tahun' &&
          fieldName !== 'last_update' &&
          fieldName !== 'foto_ketidaksesuaiaan_fasilitas_kamar'
        ) {
          element.value = data[fieldName] === null ? '' : data[fieldName];
        } else if (fieldName === 'foto_ketidaksesuaiaan_fasilitas_kamar') {
          const fotoPreview = document.getElementById('foto_preview');
          const fotoLabel = document.getElementById('foto_label');
          const fotoLocation = document.getElementById('foto_location');

          if (data.foto_ketidaksesuaiaan_fasilitas_kamar) {
            const dbPath = data.foto_ketidaksesuaiaan_fasilitas_kamar;
            const filename = dbPath.split('/').pop();
            fotoPreview.src = '/ebgr/input_kamar/uploads/' + filename + '?t=' + new Date().getTime();
            fotoPreview.style.display = 'block';
            fotoLabel.style.display = 'block';
            fotoLocation.textContent = 'Nama File: ' + filename;
            fotoLocation.style.display = 'block';
          }
          else {
            fotoPreview.src = '';
            fotoPreview.style.display = 'none';
            fotoLabel.style.display = 'none';
            fotoLocation.textContent = '';
            fotoLocation.style.display = 'none';
          }
          const fileInput = document.getElementById('foto_ketidaksesuaiaan_fasilitas_ketidaksesuaian');
          if (fileInput) {
            fileInput.value = '';
          }
          const uploadFotoInput = document.getElementById('foto_ketidaksesuaiaan_fasilitas_kamar');
          if (uploadFotoInput) {
            uploadFotoInput.removeAttribute('required');
          }
        }
      });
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
</body>

</html>