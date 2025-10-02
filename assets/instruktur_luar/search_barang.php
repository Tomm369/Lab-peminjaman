<?php
// Koneksi Database
$conn = new mysqli("localhost", "root", "", "asiaap");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

$data = [];
if (!empty($keyword)) {
    $stmt = $conn->prepare("SELECT id_aset, nama_barang FROM tb_aset WHERE nama_barang LIKE ?");
    $like = "%$keyword%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "id_aset" => $row['id_aset'],
            "nama_barang" => $row['nama_barang']
        ];
    }
}
header('Content-Type: application/json');
echo json_encode($data);