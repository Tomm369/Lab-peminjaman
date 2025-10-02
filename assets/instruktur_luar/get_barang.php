<?php
// Koneksi Database
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}


$term = isset($_GET['term']) ? $conn->real_escape_string($_GET['term']) : '';
$kategori = isset($_GET['kategori']) ? $conn->real_escape_string($_GET['kategori']) : '';

$data = [];

$sql = "SELECT nama_barang, satuan_aset 
        FROM tb_aset 
        WHERE status='Tersedia'";

if ($kategori != '') {
    $sql .= " AND kategori_aset = '$kategori'";
}

if ($term != '') {
    $sql .= " AND nama_barang LIKE '%$term%'";
}

$sql .= " LIMIT 10";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    $data[] = [
        "label" => $row['nama_barang'],   // untuk suggestion dropdown
        "value" => $row['nama_barang'],   // isi input otomatis
        "satuan" => $row['satuan_aset']   // ikut diisi otomatis
    ];
}

echo json_encode($data);
?>