<?php
// Koneksi Database
$conn = new mysqli("localhost", "root", "", "ebgr");

// Cek koneksi
if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi gagal: " . $conn->connect_error]));
}

// Sanitasi input
$site = isset($_GET['site']) ? $conn->real_escape_string($_GET['site']) : '';

$sql = "SELECT DISTINCT id_name FROM data_asset";
if (!empty($site)) {
    $sql .= " WHERE site = '$site'";
}
$sql .= " ORDER BY id_name";

$result = $conn->query($sql);

$id_names = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id_names[] = $row;
    }
}

// Tutup koneksi
$conn->close();

// Set header dan kembalikan data dalam format JSON
header('Content-Type: application/json');
echo json_encode($id_names);
?>