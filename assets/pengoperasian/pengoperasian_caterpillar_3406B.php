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

include_once('../../UI/header.php');
include_once('../../UI/sidebar.php');
include_once('../../UI/navbar.php');
include_once('../../UI/footer.php');
;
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
                <form id="formCaterpillar" action="submit_caterpillar.php" method="post" enctype="multipart/form-data">
                    <!-- Fieldset Identitas Operator -->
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
                                    <label for="tahun" class="form-label">Tahun:</label>
                                    <select id="tahun" name="tahun" class="form-select" required>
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
                        <label for="kebersihan_sekitar" class="form-label">Q1. Kebersihan Sekitar:</label>
                        <select id="kebersihan_sekitar" name="kebersihan_sekitar" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="leveling_oli" class="form-label">Q2. Leveling Oli Mesin:</label>
                        <select id="leveling_oli" name="leveling_oli" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="volume_coolant" class="form-label">Q3. Volume Coolant:</label>
                        <select id="volume_coolant" name="volume_coolant" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="leveling_bbm" class="form-label">Q4. Leveling Bahan Bakar:</label>
                        <select id="leveling_bbm" name="leveling_bbm" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="filter_udara" class="form-label">Q5. Pemeriksaan Kondisi Filter Udara:</label>
                        <select id="filter_udara" name="filter_udara" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="fuel_hose" class="form-label">Q6. Pemeriksaan Kondisi Fisik Fuel Hose (Selang):</label>
                        <select id="fuel_hose" name="fuel_hose" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Baik">Baik</option>
                            <option value="Kurang Baik">Kurang Baik</option>
                            <option value="Tidak Baik">Tidak Baik</option>
                        </select>
                        <label for="tegangan_accu" class="form-label">Q7. Pemeriksaan Tegangan Accu (24V-28V):</label>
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
                        <label for="cek_panel" class="form-label">Q8. Periksa panel control, pastikan tidak ada alarm yang
                            menyala:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (1).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="cek_panel" name="cek_panel" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="tekan_manual" class="form-label">Q9. Jika tidak terjadi alarm pada modul, maka tekan
                            tombol manual sampai lampu indikator menyala:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (2).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="tekan_manual" name="tekan_manual" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="tombol_start" class="form-label">Q10. Tekan tombol start untuk starting genset:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (3).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="tombol_start" name="tombol_start" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="genset_avaliable" class="form-label">Q11. Genset Available/Siap dibebani, ditandai dengan
                            nyala LED genset available:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (4).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="genset_avaliable" name="genset_avaliable" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="close_gen" class="form-label">Q12. Tekan Tombol Close Gen untuk Syncrone dan CB
                            Close:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (5).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="close_gen" name="close_gen" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="genset_onload" class="form-label">Q13. Generator on load / genset sedang memikul
                            beban:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (6).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="genset_onload" name="genset_onload" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="open_gen" class="form-label">Q14. Tekan Tombol Open Gen untuk Open CB Genset:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (7).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="open_gen" name="open_gen" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="tombol_stop_alarm" class="form-label">Q15. Tekan tombol stop sampai indikator menyala
                            untuk memastikan tidak ada alarm yang sedang bekerja:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (8).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="tombol_stop_alarm" name="tombol_stop_alarm" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="cooling_down" class="form-label">Q16. Setelah Open CB Genset biarkan dahulu beberapa
                            menit untuk cooling down genset:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (9).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="cooling_down" name="cooling_down" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="tombol_stop" class="form-label">Q17. Tekan Tombol stop sampai lampu indikator menyala
                            maka genset akan stop:</label>
                        <img src="/asiaap/images/Operasi_Caterpillar 3406B (10).jpg" alt="Cek Panel" width="250"
                            class="d-block mb-2">
                        <select id="tombol_stop" name="tombol_stop" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="safety_delay" class="form-label">Q18. Genset safety on delay timer:</label>
                        <select id="safety_delay" name="safety_delay" class="form-select" required>
                            <option value="">---Pilih---</option>
                            <option value="Sudah">Sudah</option>
                        </select>
                        <label for="catatan_pengoperasian" class="form-label">Catatan Langkah Pengoperasian:</label>
                        <textarea id="catatan_pengoperasian" name="catatan_pengoperasian" class="form-control"
                            rows="3"></textarea>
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

    <!-- Modal Konfirmasi Submit -->
    <div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="submitModalLabel">Status Proses</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="submitModalBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Inisialisasi Modal Bootstrap
        const submitResultModal = new bootstrap.Modal(document.getElementById('submitModal'));
        const submitModalBody = document.getElementById('submitModalBody');

        // Mapping data asset dari PHP ke JavaScript
        const assetMapping = <?php echo json_encode($assetMapping); ?>;

        // Tombol submit
        const submitButton = document.getElementById('submitBtn');
        if (submitButton) {
            submitButton.addEventListener('click', function (e) {
                e.preventDefault();
                if (validateForm()) {
                    submitForm();
                }
            });
        } else {
            console.error("Elemen dengan ID 'submitBtn' tidak ditemukan!");
        }

        // Validasi form
        function validateForm() {
            const form = document.getElementById('kamarForm');
            const requiredElements = form.querySelectorAll('input[required]:not([type="hidden"]):not([readonly]), select[required], textarea[required]');
            let firstEmptyField = null;

            requiredElements.forEach(el => {
                if (el.value.trim() === '') {
                    if (!firstEmptyField) firstEmptyField = el;
                    el.classList.add('is-invalid');
                } else {
                    el.classList.remove('is-invalid');
                }
            });

            if (firstEmptyField) {
                const label = form.querySelector(`label[for="${firstEmptyField.id}"]`);
                const fieldName = label ? label.textContent.replace(':', '').trim() : firstEmptyField.name;
                Swal.fire({
                    title: 'Peringatan!',
                    text: `Field "${fieldName}" masih kosong. Mohon lengkapi semua data yang dibutuhkan.`,
                    icon: 'warning'
                }).then(() => {
                    firstEmptyField.focus();
                });
                return false;
            }
            return true;
        }

        // Submit form via fetch
        function submitForm() {
            const form = document.getElementById('kamarForm');
            const formData = new FormData(form);

            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang menyimpan data...',
                icon: 'info',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(form.action, {
                method: form.method,
                body: formData
            })
                .then(response => {
                    const contentType = response.headers.get("content-type");
                    if (!contentType || !contentType.includes("application/json")) {
                        return response.text().then(text => {
                            throw new Error("Respons bukan JSON. Isi respons:\n" + text);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    Swal.close();
                    submitModalBody.innerHTML = data.message || 'Tidak ada pesan dari server.';

                    if (data.status === 'success') {
                        document.getElementById('submitModalLabel').textContent = 'Sukses!';
                        submitModalBody.style.color = 'green';
                        submitResultModal.show();

                        // Reset form setelah modal ditutup
                        document.getElementById('submitModal').addEventListener('hidden.bs.modal', () => {
                            form.reset();
                            resetHiddenFields();
                            loadKamarData();
                            filterIdNames();
                        }, { once: true });

                    } else if (data.status === 'error') {
                        document.getElementById('submitModalLabel').textContent = 'Error!';
                        submitModalBody.style.color = 'red';
                        submitResultModal.show();
                    } else {
                        document.getElementById('submitModalLabel').textContent = 'Error Respons';
                        submitModalBody.innerHTML = 'Respons server tidak terduga: ' + JSON.stringify(data);
                        submitModalBody.style.color = 'orange';
                        submitResultModal.show();
                    }
                })
                .catch(error => {
                    console.error('Fetch Error submitting form:', error);
                    Swal.close();
                    submitModalBody.innerHTML = 'Terjadi kesalahan jaringan atau server.<br>Detail: ' + error.message;
                    document.getElementById('submitModalLabel').textContent = 'Error Jaringan';
                    submitModalBody.style.color = 'red';
                    submitResultModal.show();
                });
        }
    </script>

</body>

</html>