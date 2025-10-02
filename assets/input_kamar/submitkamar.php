<?php
// submit_kamar.php

// Mengatur header agar respons berupa JSON
header('Content-Type: application/json');

// Konfigurasi koneksi database
$host     = "localhost";
$username = "root";         // Sesuaikan dengan konfigurasi Anda
$password = "";             // Sesuaikan dengan konfigurasi Anda
$database = "ebgr";

// Buat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Periksa koneksi
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal: ' . $conn->connect_error]);
    exit();
}

// Fungsi untuk sanitasi input string (tidak menggunakan real_escape_string karena pakai prepared statements)
function sanitize_string($data) {
     // Pastikan $data bukan null sebelum menggunakan trim
     return trim($data ?? '');
}

// Ambil data dari form POST dan sanitasi/casting sesuai tipe data
// Gunakan operator elvis (??) untuk menangani kasus jika kunci POST tidak ada

// Field identitas (id_name, bulan, tahun) - WAJIB DIISI DARI FORM
$id_name = sanitize_string($_POST['id_name'] ?? null);
$site = sanitize_string($_POST['site'] ?? null); // site diisi otomatis dari id_name di frontend
$bulan = sanitize_string($_POST['bulan'] ?? null); // BULAN diisi user
$tahun_raw = trim($_POST['tahun'] ?? ''); // TAHUN diisi user
$tahun = (int) $tahun_raw; // TAHUN di-cast ke integer

// Lakukan validasi dasar di backend juga (meskipun sudah ada di frontend)
if (empty($id_name) || empty($bulan) || $tahun <= 0) {
      echo json_encode(['status' => 'error', 'message' => 'Input ID Kamar, Bulan, atau Tahun tidak lengkap atau tidak valid.']);
      $conn->close();
      exit();
}


// Ambil data string lainnya dan sanitasi
// Field-field ini SEHARUSNYA terisi karena validasi frontend, tapi tetap sanitasi
$tempat_tidur_lengkap = sanitize_string($_POST['tempat_tidur_lengkap'] ?? null);
$lemari_pakaian = sanitize_string($_POST['lemari_pakaian'] ?? null);
$meja_dan_kursi = sanitize_string($_POST['meja_dan_kursi'] ?? null);
$ac = sanitize_string($_POST['ac'] ?? null);
$kondisi_sipil_umum = sanitize_string($_POST['kondisi_sipil_umum'] ?? null);
$kondisi_umum_kamar_mandi = sanitize_string($_POST['kondisi_umum_kamar_mandi'] ?? null);
$catatan_kondisi_mayor_kamar = sanitize_string($_POST['catatan_kondisi_mayor_kamar'] ?? null);
$kebersihan = sanitize_string($_POST['kebersihan'] ?? null);
$aroma = sanitize_string($_POST['aroma'] ?? null);
$penerangan = sanitize_string($_POST['penerangan'] ?? null);
$sirkulasi_udara = sanitize_string($_POST['sirkulasi_udara'] ?? null);
$kondisi_air = sanitize_string($_POST['kondisi_air'] ?? null);
$kondisi_sipil_detail = sanitize_string($_POST['kondisi_sipil_detail'] ?? null);
$catatan_kenyamanan = sanitize_string($_POST['catatan_kenyamanan'] ?? null);
$tv_dan_remote = sanitize_string($_POST['tv_dan_remote'] ?? null);
$remote_ac = sanitize_string($_POST['remote_ac'] ?? null);
$cermin_50_x_150_cm = sanitize_string($_POST['cermin_50_x_150_cm'] ?? null);
$teko_pemanas = sanitize_string($_POST['teko_pemanas'] ?? null);
$keranjang_pakaian_kotor = sanitize_string($_POST['keranjang_pakaian_kotor'] ?? null);
$jam_dinding = sanitize_string($_POST['jam_dinding'] ?? null);
$gantungan_pakaian_4_buah_per_peserta = sanitize_string($_POST['gantungan_pakaian_4_buah_per_peserta'] ?? null);
$galon_air = sanitize_string($_POST['galon_air'] ?? null);
$gelas = sanitize_string($_POST['gelas'] ?? null);
$cangkir = sanitize_string($_POST['cangkir'] ?? null);
$sendok_teh = sanitize_string($_POST['sendok_teh'] ?? null);
$rak_sepatu = sanitize_string($_POST['rak_sepatu'] ?? null);
$keset_kaki = sanitize_string($_POST['keset_kaki'] ?? null);
$tempat_sampah = sanitize_string($_POST['tempat_sampah'] ?? null);
$sejadah = sanitize_string($_POST['sejadah'] ?? null);
$gordyn = sanitize_string($_POST['gordyn'] ?? null);
$jemuran_handuk = sanitize_string($_POST['jemuran_handuk'] ?? null);
$shower_kamar_mandi = sanitize_string($_POST['shower_kamar_mandi'] ?? null);
$wastafel_dan_kelengkapan = sanitize_string($_POST['wastafel_dan_kelengkapan'] ?? null);
$closet_dan_kelengkapannya = sanitize_string($_POST['closet_dan_kelengkapannya'] ?? null);
$gantungan_di_kamar_mandi = sanitize_string($_POST['gantungan_di_kamar_mandi'] ?? null);
$tempat_sampah_kamar_mandi = sanitize_string($_POST['tempat_sampah_kamar_mandi'] ?? null);
$keran_kamar_mandi = sanitize_string($_POST['keran_kamar_mandi'] ?? null);
$lampu_kamar_mandi = sanitize_string($_POST['lampu_kamar_mandi'] ?? null);
$kursi_atau_sofa_lobby = sanitize_string($_POST['kursi_atau_sofa_lobby'] ?? null);
$meja_makan_atau_meja_lobby = sanitize_string($_POST['meja_makan_atau_meja_lobby'] ?? null);
$catatan_ketidaksesuaian = sanitize_string($_POST['catatan_ketidaksesuaian_kelengkapan_kamar_dan_detail_perbaikan'] ?? null);
$nama_petugas_entry_data = sanitize_string($_POST['nama_petugas_entry_data'] ?? null); // Pastikan ini ada di form atau diisi otomatis
$status_kamar = sanitize_string($_POST['status_kamar'] ?? null); // Pastikan ini ada di form atau diisi otomatis
$kenyamanan = sanitize_string($_POST['kenyamanan'] ?? null); // Pastikan ini ada di form atau diisi otomatis
$kelengkapan_kamar = sanitize_string($_POST['kelengkapan_kamar'] ?? null); // Pastikan ini ada di form atau diisi otomatis


// --- Langkah 4: Cek apakah data dengan id_name, bulan, dan tahun ini sudah ada di database ---
$check_sql = "SELECT 1 FROM data_input_kamar_fix WHERE id_name = ? AND bulan = ? AND tahun = ? LIMIT 1";
$stmt_check = $conn->prepare($check_sql);

// Periksa jika prepared statement gagal
if ($stmt_check === false) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan statement cek duplikat: ' . $conn->error]);
    $conn->close();
    exit();
}

// Bind parameter (s = string, i = integer)
$stmt_check->bind_param("ssi", $id_name, $bulan, $tahun);

// Eksekusi statement cek
$stmt_check->execute();

// Ambil hasil
$stmt_check->store_result(); // Simpan hasil untuk bisa menghitung jumlah baris

// Jika jumlah baris lebih dari 0, artinya data sudah ada -> Kirim respons error duplikat
if ($stmt_check->num_rows > 0) {
     $stmt_check->close(); // Tutup statement cek
     $conn->close(); // Tutup koneksi
     echo json_encode(['status' => 'error', 'message' => 'Data sudah pernah diinput untuk kombinasi ID Name, Bulan, dan Tahun ini.']);
     exit(); // Berhenti eksekusi
}

$stmt_check->close(); // Tutup statement cek jika data tidak ditemukan


// --- Langkah 5: Data belum ada, lakukan proses INSERT ---

// Perbarui last_update dengan waktu saat ini untuk entry baru
$last_update = date("Y-m-d H:i:s");

// --- Proses unggah foto jika ada file diunggah ---
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true); // Ganti 0777 menjadi 0755 untuk keamanan
}
$fotoPath = null; // Default jika tidak ada foto diunggah
$foto_upload_error_message = ''; // Variabel untuk menyimpan pesan error upload foto, jika ada

// Cek apakah ada file yang diunggah untuk input 'foto_ketidaksesuaiaan_fasilitas_kamar'
// dan pastikan tidak ada error 'no file' (UPLOAD_ERR_NO_FILE)
if (isset($_FILES['foto_ketidaksesuaiaan_fasilitas_kamar']) && $_FILES['foto_ketidaksesuaiaan_fasilitas_kamar']['error'] !== UPLOAD_ERR_NO_FILE) {
    $fotoFile = $_FILES['foto_ketidaksesuaiaan_fasilitas_kamar'];

    // Cek jika ada error PHP saat upload (selain tidak ada file)
    if ($fotoFile['error'] != UPLOAD_ERR_OK) {
        switch ($fotoFile['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $foto_upload_error_message = "Ukuran file foto terlalu besar.";
                break;
            case UPLOAD_ERR_PARTIAL:
                $foto_upload_error_message = "File foto hanya terunggah sebagian.";
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                $foto_upload_error_message = "Direktori sementara untuk upload foto tidak ditemukan.";
                break;
            case UPLOAD_ERR_CANT_WRITE:
                $foto_upload_error_message = "Gagal menulis file foto ke disk.";
                break;
            case UPLOAD_ERR_EXTENSION:
                $foto_upload_error_message = "Unggahan foto dihentikan oleh ekstensi PHP.";
                break;
            default:
                $foto_upload_error_message = "Terjadi kesalahan yang tidak diketahui saat mengunggah foto.";
                break;
        }
    } else {
        // Lanjutkan dengan validasi jika tidak ada error awal
        $fotoName = basename($fotoFile['name']);
        $target_file = $target_dir . time() . "_" . uniqid() . "_" . $fotoName; // Tambahkan timestamp dan unique ID agar nama lebih unik
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowedTypes = array("jpg", "jpeg", "png", "gif");
        $maxFileSize = 5 * 1024 * 1024; // Maksimal 5MB

        // Cek tipe file
        if (!in_array($imageFileType, $allowedTypes)) {
            $foto_upload_error_message = "Format file foto tidak diperbolehkan. Hanya JPG, JPEG, PNG, dan GIF yang diperbolehkan.";
        }
        // Cek ukuran file
        else if ($fotoFile['size'] > $maxFileSize) {
            $foto_upload_error_message = "Ukuran file foto terlalu besar. Maksimal " . ($maxFileSize / 1024 / 1024) . "MB.";
        }
        // Cek apakah file benar-benar gambar (opsional, tapi direkomendasikan)
        // else if (!getimagesize($fotoFile['tmp_name'])) {
        //      $foto_upload_error_message = "File yang diunggah bukan gambar.";
        // }
        // Coba unggah file
        else if (move_uploaded_file($fotoFile['tmp_name'], $target_file)) {
            // File berhasil diunggah
            $fotoPath = $target_file; // Path relatif ke file
        } else {
            $foto_upload_error_message = "Terjadi kesalahan saat menyimpan file foto ke server.";
        }
    }
}
// Tidak ada blok 'exit()' di sini, sehingga proses INSERT akan selalu dilanjutkan.

// --- Lakukan INSERT data baru ---

// Query INSERT (Sama seperti sebelumnya)
$insert_sql = "INSERT INTO data_input_kamar_fix (
    last_update, bulan, tahun, site, id_name, tempat_tidur_lengkap, lemari_pakaian, meja_dan_kursi, ac, kondisi_sipil_umum,
    kondisi_umum_kamar_mandi, catatan_kondisi_mayor_kamar, kebersihan, aroma, penerangan, sirkulasi_udara, kondisi_air,
    kondisi_sipil_detail, catatan_kenyamanan, tv_dan_remote, remote_ac, cermin_50_x_150_cm, teko_pemanas,
    keranjang_pakaian_kotor, jam_dinding, gantungan_pakaian_4_buah_per_peserta, galon_air, gelas, cangkir,
    sendok_teh, rak_sepatu, keset_kaki, tempat_sampah, sejadah, gordyn, jemuran_handuk, shower_kamar_mandi,
    wastafel_dan_kelengkapan, closet_dan_kelengkapannya, gantungan_di_kamar_mandi, tempat_sampah_kamar_mandi,
    keran_kamar_mandi, lampu_kamar_mandi, kursi_atau_sofa_lobby, meja_makan_atau_meja_lobby,
    catatan_ketidaksesuaian_kelengkapan_kamar_dan_detail_perbaikan, foto_ketidaksesuaiaan_fasilitas_kamar,
    nama_petugas_entry_data, status_kamar, kenyamanan, kelengkapan_kamar
) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?, ?, ?,
    ?,
    ?,
    ?, ?, ?, ?
)"; // Jumlah placeholder: 51

$stmt_insert = $conn->prepare($insert_sql);

if ($stmt_insert === false) {
    $response['status'] = 'error';
    // Sebaiknya gunakan $conn->error_list atau tangani error prepare secara lebih detail
    $response['message'] = 'Gagal menyiapkan statement insert: ' . $conn->error;
} else {
    // Perbaiki string tipe data agar sesuai dengan jumlah kolom (51)
    // Asumsi: last_update (s), bulan (s), tahun (i), site (s), id_name (s), sisanya 46 string (s)
    $bind_types = 'ssiss' . str_repeat('s', 46); // Total 51 karakter tipe data

    // Bind parameter secara langsung (daftar 51 variabel sesuai urutan di query)
    $stmt_insert->bind_param(
        $bind_types, // String tipe data
        $last_update, $bulan, $tahun, $site, $id_name,
        $tempat_tidur_lengkap, $lemari_pakaian, $meja_dan_kursi, $ac, $kondisi_sipil_umum,
        $kondisi_umum_kamar_mandi, $catatan_kondisi_mayor_kamar, $kebersihan, $aroma, $penerangan, $sirkulasi_udara, $kondisi_air,
        $kondisi_sipil_detail, $catatan_kenyamanan, $tv_dan_remote, $remote_ac, $cermin_50_x_150_cm, $teko_pemanas,
        $keranjang_pakaian_kotor, $jam_dinding, $gantungan_pakaian_4_buah_per_peserta, $galon_air, $gelas, $cangkir,
        $sendok_teh, $rak_sepatu, $keset_kaki, $tempat_sampah, $sejadah, $gordyn, $jemuran_handuk, $shower_kamar_mandi,
        $wastafel_dan_kelengkapan, $closet_dan_kelengkapannya, $gantungan_di_kamar_mandi, $tempat_sampah_kamar_mandi,
        $keran_kamar_mandi, $lampu_kamar_mandi, $kursi_atau_sofa_lobby, $meja_makan_atau_meja_lobby,
        $catatan_ketidaksesuaian, $fotoPath, $nama_petugas_entry_data,
        $status_kamar, $kenyamanan, $kelengkapan_kamar // Pastikan semua 51 variabel ada di sini
    );

    // Cek jika bind_param gagal (ini bisa terjadi jika jumlah tipe data/variabel tidak cocok atau masalah lain)
    if ($stmt_insert->error) {
        $response['status'] = 'error';
        $response['message'] = 'Gagal mengikat parameter: ' . $stmt_insert->error;
    } else {
        // Eksekusi statement insert
        if ($stmt_insert->execute()) {
            $response['status'] = 'success';
            $response['message'] = 'Data Berhasil diinput.'; // Pesan sukses
            // Tambahkan pesan status upload foto ke respons jika ada
            if (!empty($foto_upload_error_message)) {
                $response['foto_upload_status'] = $foto_upload_error_message;
            }
        } else {
            $response['status'] = 'error';
            // Tangani error execute
            if ($conn->errno == 1062) { // 1062 = Duplicate entry error code di MySQL
                $response['message'] = 'Data sudah pernah diinput untuk kombinasi ID Name, Bulan, dan Tahun ini.';
            } else {
                 // Gunakan $stmt_insert->error untuk error execute spesifik
                $response['message'] = 'Gagal menginput data: ' . $stmt_insert->error;
                // Di lingkungan produksi, sebaiknya jangan tampilkan error database secara langsung
                // $response['message'] = 'Terjadi kesalahan saat menginput data.';
            }
            // Tambahkan pesan status upload foto ke respons jika ada (jika data utama gagal, tetap informasikan status foto)
            if (!empty($foto_upload_error_message)) {
                $response['foto_upload_status'] = $foto_upload_error_message;
            }
        }
    }

    $stmt_insert->close(); // Tutup statement insert
}

// Kirim respons JSON kembali ke client
echo json_encode($response);

// Tutup koneksi database
$conn->close();
?>
 // Fungsi untuk mereset bidang perhitungan tersembunyi
    function resetHiddenFields() {
        document.getElementById('status_kamar').value = '';
        document.getElementById('kenyamanan').value = '';
        document.getElementById('kelengkapan_kamar').value = '';
    }
       
// Menghitung status_kamar berdasarkan 6 field utama
    function computeStatusKamar() {
      var fields = ["tempat_tidur_lengkap", "lemari_pakaian", "meja_dan_kursi", "ac", "kondisi_sipil_umum", "kondisi_umum_kamar_mandi"];
      var status_kamar = "BISA DIGUNAKAN"; // default
      for (var i = 0; i < fields.length; i++) {
         var val = document.getElementById(fields[i]).value;
         if(val === "Ada Kondisi Rusak" || val === "Tidak Ada"|| val === "Kondisi Buruk"){
            status_kamar = "TIDAK BISA DIGUNAKAN";
            break;
         }
      }
      document.getElementById("status_kamar").value = status_kamar;
    }
    
    // Menghitung kenyamanan berdasarkan 6 field kondisi
    function computeKenyamanan() {
      var fields = ["kebersihan", "aroma", "penerangan", "sirkulasi_udara", "kondisi_air", "kondisi_sipil_detail"];
      var kenyamanan = "KONDISI BAIK";
      for (var i = 0; i < fields.length; i++) {
         var val = document.getElementById(fields[i]).value;
         if(val === "Kondisi Buruk"){
            kenyamanan = "PERLU PERHATIAN";
            break;
         }
      }
      document.getElementById("kenyamanan").value = kenyamanan;
    }
    
    // Menghitung kelengkapan_kamar berdasarkan seluruh field kelengkapan (24 field)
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
      var kelengkapan_kamar = "SESUAI"; // default
      for (var i = 0; i < fields.length; i++) {
         var val = document.getElementById(fields[i]).value;
         if(val === "Ada Kondisi Rusak" || val === "Tidak Ada"){
            kelengkapan_kamar = "PERLU PERBAIKAN";
            break;
         }
      }
      document.getElementById("kelengkapan_kamar").value = kelengkapan_kamar;
    }
    
    // Fungsi yang memanggil semua perhitungan sebelum form disubmit
    function computeAll() {
      computeStatusKamar();
      computeKenyamanan();
      computeKelengkapanKamar();
      return true; // melanjutkan submit form
    }  