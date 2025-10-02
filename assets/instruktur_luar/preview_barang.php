<?php
// Koneksi Database
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$nama = isset($_GET['nama']) ? $_GET['nama'] : '';

$stmt = $conn->prepare("SELECT * FROM tb_aset WHERE nama_barang = ? LIMIT 1");
$stmt->bind_param("s", $nama);
$stmt->execute();
$result = $stmt->get_result();
$barang = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Preview Barang</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-3">
  <?php if ($barang): ?>
    <h4><?= htmlspecialchars($barang['nama_barang']) ?></h4>
    <p><strong>Merk:</strong> <?= htmlspecialchars($barang['merk'] ?? '-') ?></p>
    <p><strong>Tipe/Model:</strong> <?= htmlspecialchars($barang['tipe_model'] ?? '-') ?></p>
    <p><strong>Serial Nomor:</strong> <?= htmlspecialchars($barang['serial_nomor'] ?? '-') ?></p>
    <p><strong>Site:</strong> <?= htmlspecialchars($barang['site']) ?></p>
    <p><strong>Kategori:</strong> <?= htmlspecialchars($barang['kategori_aset']) ?></p>
    <p><strong>Jumlah:</strong> <?= htmlspecialchars($barang['jumlah_aset']) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($barang['status']) ?></p>
    <?php if (!empty($barang['foto_barang'])): ?>
      <img src="../uploads/foto/<?= htmlspecialchars($barang['foto_barang']) ?>" class="img-fluid rounded mt-2" alt="Foto Barang">
    <?php endif; ?>
  <?php else: ?>
    <p class="text-danger">Barang tidak ditemukan.</p>
  <?php endif; ?>
</body>
</html>
