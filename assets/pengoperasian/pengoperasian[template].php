<?php
// form_kamar_simple.php

// Konfigurasi koneksi database
$host = "localhost";
$username = "root";        // Sesuaikan dengan konfigurasi Anda
$password = "";            // Sesuaikan dengan konfigurasi Anda
$database = "asiaap";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

include_once('../../UI/header.php');
include_once('../../UI/sidebar.php');
include_once('../../UI/navbar.php');
include_once('../../UI/footer.php');
;

// Ambil data dari tabel data_asset dengan filter kategori "GEDUNG MESS"
$sql = "SELECT id_name, site FROM data_asset WHERE category = 'GEDUNG MESS' AND aktif_tidak_aktif ='AKTIF' ORDER BY id_name ASC";
$result = $conn->query($sql);

$assetMapping = array();
while ($row = $result->fetch_assoc()) {
    $idName = $row['id_name'];
    $site = $row['site'];
    $assetMapping[$idName] = $site;
}

// Ambil daftar site (distinct) dari data_asset
$sqlSite = "SELECT DISTINCT site FROM data_asset WHERE category = 'GEDUNG MESS' AND aktif_tidak_aktif ='AKTIF' ORDER BY site ASC";
$resultSite = $conn->query($sqlSite);
$siteOptions = "";
while ($rowSite = $resultSite->fetch_assoc()) {
    $siteVal = $rowSite['site'];
    $siteOptions .= "<option value=\"" . htmlspecialchars($siteVal) . "\">" . htmlspecialchars($siteVal) . "</option>\n";
}
$conn->close();

foreach (glob("../UI/*.php") as $uiFile) {
    include_once($uiFile);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Input Data Kamar Lengkap</title>
    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="design.css">
</head>

<body>
    <!-- Main Content -->
    <div class="content" id="content">
        <div class="content-wrapper">
            <!-- Gambar di atas container form -->
            <img src="/asiaap/images/updl.png" alt="Gambar Kamar" class="img-fluid form-image">
            <div class="form-card">
                <h2>Formulir Operasional Caterpillar 3406B</h2>
                <form id="kamarForm" action="submit_kamar.php" method="post" enctype="multipart/form-data">
                    <!-- Fieldset Informasi Dasar -->
                    <fieldset class="mb-4 informasi-dasar">
                        <legend>Identitas Operator</legend>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="nama_operator" class="form-label">Nama Operator</label>
                                <input type="text" id="nama_operator" name="nama_operator" class="form-control"
                                    placeholder="Masukkan nama operator" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="tanggal" class="form-label">Tanggal:</label>
                                    <select id="tanggal" name="tanggal" class="form-select" required>
                                        <option value="">Pilih Tanggal</option>
                                        <?php
                                        for ($tgl = 1; $tgl <= 31; $tgl++) {
                                            echo "<option value='$tgl'>$tgl</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="bulan" class="form-label">Bulan:</label>
                                    <select id="bulan" name="bulan" class="form-select" required>
                                        <option value="">Pilih Bulan</option>
                                        <option value="Januari">Januari</option>
                                        <option value="Februari">Februari</option>
                                        <option value="Maret">Maret</option>
                                        <option value="April">April</option>
                                        <option value="Mei">Mei</option>
                                        <option value="Juni">Juni</option>
                                        <option value="Juli">Juli</option>
                                        <option value="Agustus">Agustus</option>
                                        <option value="September">September</option>
                                        <option value="Oktober">Oktober</option>
                                        <option value="November">November</option>
                                        <option value="Desember">Desember</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="tahun2" class="form-label">Tahun:</label>
                                    <select id="tahun2" name="tahun2" class="form-select" required>
                                        <option value="">Pilih Tahun</option>
                                        <?php
                                        for ($th = 2025; $th <= 2030; $th++) {
                                            echo "<option value='$th'>$th</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="last_update" class="form-label">Terakhir Pengoperasian:</label>
                            <input type="text" id="last_update" name="last_update" class="form-control" readonly>
                        </div>
                    </fieldset>

                    <fieldset class="mb-4">
                        <legend>Langkah Pra-Pengoperasian</legend>
                        <label for="kebersihan_sekitar" class="form-label">Kebersihan Sekitar:</label>
                        <select id="kebersihan_sekitar" name="kebersihan_sekitar" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="leveling_oli" class="form-label">Leveling Oli Mesin:</label>
                        <select id="leveling_oli" name="leveling_oli" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="volume_coolant" class="form-label">Volume Coolant:</label>
                        <select id="volume_coolant" name="volume_coolant" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="leveling_bbm" class="form-label">Leveling Bahan Bakar:</label>
                        <select id="leveling_bbm" name="leveling_bbm" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="filter_udara" class="form-label">Pemeriksaan Kondisi Filter Udara:</label>
                        <select id="filter_udara" name="filter_udara" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="fuel_hose" class="form-label">Pemeriksaan Kondisi Fisik Fuel Hose (Selang):</label>
                        <select id="fuel_hose" name="fuel_hose" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="tegangan_accu" class="form-label">Pemeriksaan Tegangan Accu (24V-28V):</label>
                        <select id="tegangan_accu" name="tegangan_accu" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="keterangan_pra_pengoperasian" class="form-label">Keterangan:</label>
                        <textarea id="keterangan_pra_pengoperasian" name="keterangan_pra_pengoperasian"
                            class="form-control" rows="3"></textarea>
                    </fieldset>

                    <!-- Langkah Pengoperasian -->
                    <fieldset class="mb-4">
                        <legend>Langkah Pengoperasian</legend>
                        <label for="cek_panel" class="form-label">Periksa panel control, pastikan tidak ada alarm yang menyala:</label>
                        <img src="/asiaap/images//cek_panel.png" alt="Cek Panel" width="50" class="me-2">
                        <select id="cek_panel" name="cek_panel" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="tekan_manual" class="form-label">Jika tidak terjadi alarm pada modul, maka tekan tombol manual sampai lampu indikator menyala:</label>
                        <select id="tekan_manual" name="tekan_manual" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="tombol_start" class="form-label">Tekan tombol start untuk starting genset:</label>
                        <select id="tombol_start" name="tombol_start" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="genset_avaliable" class="form-label">Genset Available/Siap dibebani, ditandai dengan nyala LED genset available:</label>
                        <select id="genset_avaliable" name="genset_avaliable" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="close_gen" class="form-label">Tekan Tombol Close Gen untuk Syncrone dan CB Close:</label>
                        <select id="close_gen" name="close_gen" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="genset_onload" class="form-label">Generator on load / genset sedang memikul beban:</label>
                        <select id="genset_onload" name="genset_onload" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="open_gen" class="form-label">Tekan Tombol Open Gen untuk Open CB Genset:</label>
                        <select id="open_gen" name="open_gen" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="tombol_stop_alarm" class="form-label">Tekan tombol stop sampai indikator menyala untuk memastikan tidak ada alarm yang sedang bekerja:</label>
                        <select id="tombol_stop_alarm" name="tombol_stop_alarm" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="cooling_down" class="form-label">Setelah Open CB Genset biarkan dahulu beberapa menit untuk cooling down genset:</label>
                        <select id="cooling_down" name="cooling_down" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="tombol_stop" class="form-label">Tekan Tombol stop sampai lampu indikator menyala maka genset akan stop:</label>
                        <select id="tombol_stop" name="tombol_stop" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="safety_delay" class="form-label">Genset safety on delay timer:</label>
                        <select id="safety_delay" name="safety_delay" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
                            <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            <option value="Tidak Perlu">Tidak Perlu</option>
                        </select>
                        <label for="catatan_pengoperasian" class="form-label">Catatan Langkah Pengoperasian:</label>
                        <textarea id="catatan_pengoperasian" name="catatan_pengoperasian" class="form-control" rows="3"></textarea>
                    </fieldset>


                    <!-- Hidden fields untuk perhitungan -->
                    <input type="hidden" id="status_kamar" name="status_kamar">
                    <input type="hidden" id="kenyamanan" name="kenyamanan">
                    <input type="hidden" id="kelengkapan_kamar" name="kelengkapan_kamar">

                    <input type="submit" value="Submit" id="submitBtn" class="btn-submit">
                </form>
            </div>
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