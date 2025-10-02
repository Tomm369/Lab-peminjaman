<?php
// form_input_kamar.php

// Konfigurasi koneksi database
$host     = "localhost";
$username = "root";        // Sesuaikan dengan konfigurasi Anda
$password = "";            // Sesuaikan dengan konfigurasi Anda
$database = "ebgr";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query untuk mengambil data id_name dan site dari tabel data_asset
$sql = "SELECT id_name, site FROM data_asset ORDER BY id_name ASC";
$result = $conn->query($sql);

$assetMapping = array();
$optionsHTML  = "";
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $idName = $row['id_name'];
        $site   = $row['site'];
        $assetMapping[$idName] = $site;
        $optionsHTML .= "<option value=\"" . htmlspecialchars($idName) . "\">" . htmlspecialchars($idName) . "</option>\n";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Form Input Data Kamar Lengkap</title>
  <script>
    // Mapping id_name ke site dari database (dikirim melalui PHP)
    var assetMapping = <?php echo json_encode($assetMapping); ?>;
    
    // Mengisi field site (hidden) secara otomatis berdasarkan id_name yang dipilih
    function fillSite() {
      var idName = document.getElementById("id_name").value;
      document.getElementById("site").value = assetMapping[idName] || "";
    }
    
    // Menghitung status_kamar berdasarkan 6 field utama
    function computeStatusKamar() {
      var fields = ["bulan,tahun,tempat_tidur_lengkap", "lemari_pakaian", "meja_dan_kursi", "ac", "kondisi_sipil_umum", "kondisi_umum_kamar_mandi"];
      var status = "BISA DIGUNAKAN"; // default
      for (var i = 0; i < fields.length; i++) {
         var val = document.getElementById(fields[i]).value;
         if(val === "Ada Kondisi Rusak" || val === "Tidak Ada"){
            status = "TIDAK BISA DIGUNAKAN";
            break;
         }
      }
      document.getElementById("status_kamar").value = status;
    }
    
    // Menghitung kenyamanan berdasarkan 6 field kondisi
    function computeKenyamanan() {
      var fields = ["kebersihan", "aroma", "penerangan", "sirkulasi_udara", "kondisi_air", "kondisi_sipil_detail"];
      var kenyamanan = "kondisi baik";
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
      var kelengkapan = "Ada Kondisi Baik";
      for (var i = 0; i < fields.length; i++) {
         var val = document.getElementById(fields[i]).value;
         if(val === "Ada Kondisi Rusak"){
            kelengkapan = "PERLU PERBAIKAN";
            break;
         } else if(val === "Tidak Ada"){
            kelengkapan = "PERLU PERBAIKAN";
            break;
         } else if(val === "Tidak Perlu"){
            kelengkapan = "SESUAI";
         }
      }
      document.getElementById("kelengkapan_kamar").value = kelengkapan;
    }
    
    // Fungsi yang memanggil semua perhitungan sebelum form disubmit
    function computeAll() {
      computeStatusKamar();
      computeKenyamanan();
      computeKelengkapanKamar();
      return true; // melanjutkan submit form
    }
  </script>
</head>
<body>
  <h2>Form Input Data Kamar Lengkap</h2>
  <!-- Pastikan form menggunakan enctype="multipart/form-data" agar file dapat diupload -->
  <form action="submitkamar.php" method="post" onsubmit="return computeAll();" enctype="multipart/form-data">
    <!-- Informasi Dasar -->
    <fieldset>
      <legend>Informasi Dasar</legend>
      <label for="id_name">ID Name:</label>
      <select id="id_name" name="id_name" onchange="fillSite()" required>
        <option value="">Pilih ID Name</option>
        <?php echo $optionsHTML; ?>
      </select><br><br>
      <!-- Field site diisi otomatis berdasarkan mapping id_name -->
      <input type="hidden" id="site" name="site">
    </fieldset>
    <br>
    
    <!-- Kondisi Fasilitas Kamar -->
    <fieldset>
      <legend>Kondisi Fasilitas Kamar</legend>
      <label for="tempat_tidur_lengkap">Tempat Tidur Lengkap:</label>
      <select id="tempat_tidur_lengkap" name="tempat_tidur_lengkap" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="lemari_pakaian">Lemari Pakaian:</label>
      <select id="lemari_pakaian" name="lemari_pakaian" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="meja_dan_kursi">Meja dan Kursi:</label>
      <select id="meja_dan_kursi" name="meja_dan_kursi" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="ac">AC:</label>
      <select id="ac" name="ac" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="kondisi_sipil_umum">Kondisi Sipil Umum:</label>
      <select id="kondisi_sipil_umum" name="kondisi_sipil_umum" required>
        <option value="">Pilih</option>
        <option value="Kondisi Baik">Kondisi Baik</option>
        <option value="Kondisi Buruk">Kondisi Buruk</option>
      </select><br><br>
      
      <label for="kondisi_umum_kamar_mandi">Kondisi Umum Kamar Mandi:</label>
      <select id="kondisi_umum_kamar_mandi" name="kondisi_umum_kamar_mandi" required>
        <option value="">Pilih</option>
        <option value="Kondisi Baik">Kondisi Baik</option>
        <option value="Kondisi Buruk">Kondisi Buruk</option>
      </select><br><br>
      
      <label for="catatan_kondisi_mayor_kamar">Catatan Kondisi Mayor Kamar:</label><br>
      <textarea id="catatan_kondisi_mayor_kamar" name="catatan_kondisi_mayor_kamar" rows="3" cols="50"></textarea><br><br>
    </fieldset>
    <br>
    
    <!-- Kenyamanan -->
    <fieldset>
      <legend>Kenyamanan</legend>
      <label for="kebersihan">Kebersihan:</label>
      <select id="kebersihan" name="kebersihan" required>
        <option value="">Pilih</option>
        <option value="Kondisi Baik">Kondisi Baik</option>
        <option value="Kondisi Buruk">Kondisi Buruk</option>
      </select><br><br>
      
      <label for="aroma">Aroma:</label>
      <select id="aroma" name="aroma" required>
        <option value="">Pilih</option>
        <option value="Kondisi Baik">Kondisi Baik</option>
        <option value="Kondisi Buruk">Kondisi Buruk</option>
      </select><br><br>
      
      <label for="penerangan">Penerangan:</label>
      <select id="penerangan" name="penerangan" required>
        <option value="">Pilih</option>
        <option value="Kondisi Baik">Kondisi Baik</option>
        <option value="Kondisi Buruk">Kondisi Buruk</option>
      </select><br><br>
      
      <label for="sirkulasi_udara">Sirkulasi Udara:</label>
      <select id="sirkulasi_udara" name="sirkulasi_udara" required>
        <option value="">Pilih</option>
        <option value="Kondisi Baik">Kondisi Baik</option>
        <option value="Kondisi Buruk">Kondisi Buruk</option>
      </select><br><br>
      
      <label for="kondisi_air">Kondisi Air:</label>
      <select id="kondisi_air" name="kondisi_air" required>
        <option value="">Pilih</option>
        <option value="Kondisi Baik">Kondisi Baik</option>
        <option value="Kondisi Buruk">Kondisi Buruk</option>
      </select><br><br>
      
      <label for="kondisi_sipil_detail">Kondisi Sipil Detail:</label>
      <select id="kondisi_sipil_detail" name="kondisi_sipil_detail" required>
        <option value="">Pilih</option>
        <option value="Kondisi Baik">Kondisi Baik</option>
        <option value="Kondisi Buruk">Kondisi Buruk</option>
      </select><br><br>
      
      <label for="catatan_kenyamanan">Catatan Kenyamanan:</label><br>
      <textarea id="catatan_kenyamanan" name="catatan_kenyamanan" rows="3" cols="50"></textarea><br><br>
    </fieldset>
    <br>
    
    <!-- Kelengkapan Kamar -->
    <fieldset>
      <legend>Kelengkapan Kamar</legend>
      <label for="tv_dan_remote">TV dan Remote:</label>
      <select id="tv_dan_remote" name="tv_dan_remote" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="remote_ac">Remote AC:</label>
      <select id="remote_ac" name="remote_ac" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="cermin_50_x_150_cm">Cermin 50 x 150 cm:</label>
      <select id="cermin_50_x_150_cm" name="cermin_50_x_150_cm" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="teko_pemanas">Teko Pemanas:</label>
      <select id="teko_pemanas" name="teko_pemanas" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="keranjang_pakaian_kotor">Keranjang Pakaian Kotor:</label>
      <select id="keranjang_pakaian_kotor" name="keranjang_pakaian_kotor" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="jam_dinding">Jam Dinding:</label>
      <select id="jam_dinding" name="jam_dinding" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="gantungan_pakaian_4_buah_per_peserta">Gantungan Pakaian (4 buah per peserta):</label>
      <select id="gantungan_pakaian_4_buah_per_peserta" name="gantungan_pakaian_4_buah_per_peserta" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="galon_air">Galon Air:</label>
      <select id="galon_air" name="galon_air" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="gelas">Gelas:</label>
      <select id="gelas" name="gelas" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="cangkir">Cangkir:</label>
      <select id="cangkir" name="cangkir" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="sendok_teh">Sendok Teh:</label>
      <select id="sendok_teh" name="sendok_teh" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="rak_sepatu">Rak Sepatu:</label>
      <select id="rak_sepatu" name="rak_sepatu" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="keset_kaki">Keset Kaki:</label>
      <select id="keset_kaki" name="keset_kaki" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="tempat_sampah">Tempat Sampah:</label>
      <select id="tempat_sampah" name="tempat_sampah" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="sejadah">Sejadah:</label>
      <select id="sejadah" name="sejadah" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="gordyn">Gordyn:</label>
      <select id="gordyn" name="gordyn" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="jemuran_handuk">Jemuran Handuk:</label>
      <select id="jemuran_handuk" name="jemuran_handuk" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="shower_kamar_mandi">Shower Kamar Mandi:</label>
      <select id="shower_kamar_mandi" name="shower_kamar_mandi" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="wastafel_dan_kelengkapan">Wastafel dan Kelengkapan:</label>
      <select id="wastafel_dan_kelengkapan" name="wastafel_dan_kelengkapan" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="closet_dan_kelengkapannya">Closet dan Kelengkapannya:</label>
      <select id="closet_dan_kelengkapannya" name="closet_dan_kelengkapannya" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="gantungan_di_kamar_mandi">Gantungan di Kamar Mandi:</label>
      <select id="gantungan_di_kamar_mandi" name="gantungan_di_kamar_mandi" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="tempat_sampah_kamar_mandi">Tempat Sampah Kamar Mandi:</label>
      <select id="tempat_sampah_kamar_mandi" name="tempat_sampah_kamar_mandi" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="keran_kamar_mandi">Keran Kamar Mandi:</label>
      <select id="keran_kamar_mandi" name="keran_kamar_mandi" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="lampu_kamar_mandi">Lampu Kamar Mandi:</label>
      <select id="lampu_kamar_mandi" name="lampu_kamar_mandi" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="kursi_atau_sofa_lobby">Kursi atau Sofa Lobby:</label>
      <select id="kursi_atau_sofa_lobby" name="kursi_atau_sofa_lobby" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
      
      <label for="meja_makan_atau_meja_lobby">Meja Makan atau Meja Lobby:</label>
      <select id="meja_makan_atau_meja_lobby" name="meja_makan_atau_meja_lobby" required>
        <option value="">Pilih</option>
        <option value="Ada Kondisi Baik">Ada Kondisi Baik</option>
        <option value="Ada Kondisi Rusak">Ada Kondisi Rusak</option>
        <option value="Tidak Ada">Tidak Ada</option>
        <option value="Tidak Perlu">Tidak Perlu</option>
      </select><br><br>
    </fieldset>
    <br>
    
    <!-- Kolom Lainnya -->
    <fieldset>
      <legend>Kolom Lainnya</legend>
      <label for="catatan_ketidaksesuaian_kelengkapan_kamar_dan_detail_perbaikan">
        Catatan Ketidaksesuaian & Detail Perbaikan:
      </label><br>
      <input type="text" id="catatan_ketidaksesuaian_kelengkapan_kamar_dan_detail_perbaikan" name="catatan_ketidaksesuaian_kelengkapan_kamar_dan_detail_perbaikan"><br><br>
      
      <label for="foto_ketidaksesuaiaan_fasilitas_kamar">
        Unggah Foto Fasilitas Kamar:
      </label><br>
      <input type="file" id="foto_ketidaksesuaiaan_fasilitas_kamar" name="foto_ketidaksesuaiaan_fasilitas_kamar" accept="image/*" required><br><br>
      
      <label for="nama_petugas_entry_data">Nama Petugas:</label>
      <input type="text" id="nama_petugas_entry_data" name="nama_petugas_entry_data" required><br><br>
    </fieldset>
    <br>

    <!-- Hidden fields untuk hasil perhitungan -->
    <input type="hidden" id="status_kamar" name="status_kamar">
    <input type="hidden" id="kenyamanan" name="kenyamanan">
    <input type="hidden" id="kelengkapan_kamar" name="kelengkapan_kamar">
    <input type="submit" value="Submit">
  </form>
</body>
</html>