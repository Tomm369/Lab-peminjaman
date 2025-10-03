<?php
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID peminjaman tidak ditemukan.");
}

$id = (int) $_GET['id'];
$sql = "SELECT * FROM tb_minjam WHERE id_minjam = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Data tidak ditemukan.");
}

$data = $result->fetch_assoc();

// pecah data barang jadi array
$barang_arr = !empty($data['barang_minjam']) ? explode("|", $data['barang_minjam']) : [""];
$jumlah_arr = !empty($data['jumlah_minjam']) ? explode("|", $data['jumlah_minjam']) : [""];
$satuan_arr = !empty($data['satuan_jumlah']) ? explode("|", $data['satuan_jumlah']) : [""];

// Proses update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama    = $conn->real_escape_string($_POST['nama_instruktur']);
    $wa      = $conn->real_escape_string($_POST['wa_instruktur']);
    $judul   = $conn->real_escape_string($_POST['judul_praktik']);
    $tgl_prak= $conn->real_escape_string($_POST['tgl_praktik']);
    $tgl_min = $conn->real_escape_string($_POST['tgl_minjam']);
    $waktu   = $conn->real_escape_string($_POST['waktu_minjam']);
    $ruang   = $conn->real_escape_string($_POST['ruang_guna']);
    $gedung  = $conn->real_escape_string($_POST['gedung_guna']);

    // ambil array barang dari form
    $nama_barang = $_POST['nama_barang'] ?? [];
    $jumlah      = $_POST['jumlah'] ?? [];
    $satuan      = $_POST['satuan'] ?? [];

    // gabungkan kembali jadi string dengan "|"
    $barang_str = implode("|", array_map('trim', $nama_barang));
    $jumlah_str = implode("|", array_map('trim', $jumlah));
    $satuan_str = implode("|", array_map('trim', $satuan));

    $status  = $conn->real_escape_string($_POST['status_minjam']);

    $update = "UPDATE tb_minjam 
               SET nama_instruktur='$nama', wa_instruktur='$wa', judul_praktik='$judul',
                   tgl_praktik='$tgl_prak', tgl_minjam='$tgl_min', waktu_minjam='$waktu',
                   ruang_guna='$ruang', gedung_guna='$gedung', barang_minjam='$barang_str',
                   jumlah_minjam='$jumlah_str', satuan_jumlah='$satuan_str', status_minjam='$status'
               WHERE id_minjam=$id";

    if ($conn->query($update)) {
        echo "<script>
            alert('Data berhasil diperbarui'); 
            window.location='luar_minjam_aset.php';
        </script>";
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Peminjaman</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-warning text-white">
      <h5 class="mb-0">Edit Data Peminjaman</h5>
    </div>
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Nama Instruktur</label>
          <input type="text" name="nama_instruktur" class="form-control" 
                 value="<?= htmlspecialchars($data['nama_instruktur']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">No. WA</label>
          <input type="text" name="wa_instruktur" class="form-control" 
                 value="<?= htmlspecialchars($data['wa_instruktur']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Judul Praktikum</label>
          <input type="text" name="judul_praktik" class="form-control" 
                 value="<?= htmlspecialchars($data['judul_praktik']) ?>" required>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Tanggal Praktikum</label>
            <input type="date" name="tgl_praktik" class="form-control" 
                   value="<?= htmlspecialchars($data['tgl_praktik']) ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="date" name="tgl_minjam" class="form-control" 
                   value="<?= htmlspecialchars($data['tgl_minjam']) ?>" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Waktu Pinjam</label>
          <input type="time" name="waktu_minjam" class="form-control" 
                 value="<?= htmlspecialchars($data['waktu_minjam']) ?>" required>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Ruang Penggunaan</label>
            <input type="text" name="ruang_guna" class="form-control" 
                   value="<?= htmlspecialchars($data['ruang_guna']) ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Gedung Penggunaan</label>
            <input type="text" name="gedung_guna" class="form-control" 
                   value="<?= htmlspecialchars($data['gedung_guna']) ?>">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Daftar Barang Pinjaman</label>
          <div id="barang-list">
            <?php for ($i=0; $i<count($barang_arr); $i++): ?>
              <div class="row mb-2">
                <div class="col-md-6">
                  <input type="text" name="nama_barang[]" class="form-control" 
                         value="<?= htmlspecialchars($barang_arr[$i]) ?>">
                </div>
                <div class="col-md-3">
                  <input type="number" name="jumlah[]" class="form-control" 
                         value="<?= htmlspecialchars($jumlah_arr[$i] ?? '') ?>">
                </div>
                <div class="col-md-3">
                  <input type="text" name="satuan[]" class="form-control" 
                         value="<?= htmlspecialchars($satuan_arr[$i] ?? '') ?>">
                </div>
              </div>
            <?php endfor; ?>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status_minjam" class="form-select" required>
            <option value="Pending" <?= $data['status_minjam']=="Pending"?"selected":"" ?>>Pending</option>
            <option value="Accepted" <?= $data['status_minjam']=="Accepted"?"selected":"" ?>>Accepted</option>
            <option value="Rejected" <?= $data['status_minjam']=="Rejected"?"selected":"" ?>>Rejected</option>
          </select>
        </div>

        <div class="text-end">
          <a href="luar_minjam_aset.php" class="btn btn-secondary">Batal</a>
          <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>