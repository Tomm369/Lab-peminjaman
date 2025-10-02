<?php
// get_kamar_data.php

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

// Ambil data dari permintaan GET
// Gunakan operator elvis (??) dan sanitasi input
$id_name = $conn->real_escape_string(trim($_GET['id_name'] ?? ''));

// Validasi input dasar
if (empty($id_name)) {
    // Mengembalikan status not_found jika id_name kosong, ini akan mereset form di frontend
    echo json_encode(['status' => 'not_found', 'message' => 'ID Name tidak valid/kosong.']);
    $conn->close();
    exit();
}

// --- Query untuk mengambil data kamar TERAKHIR berdasarkan id_name saja ---
// Gunakan ORDER BY last_update DESC dan LIMIT 1
$sql = "SELECT * FROM data_input_kamar_fix WHERE id_name = ? ORDER BY last_update DESC LIMIT 1";
$stmt = $conn->prepare($sql);

// Periksa jika prepared statement gagal
if ($stmt === false) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan statement: ' . $conn->error]);
    $conn->close();
    exit();
}

// Bind parameter (s = string)
$stmt->bind_param("s", $id_name);

// Eksekusi statement
$stmt->execute();

// Ambil hasil
$result = $stmt->get_result();

$data = null;
if ($result->num_rows > 0) {
    // Data ditemukan, ambil satu baris terakhir
    $data = $result->fetch_assoc();
    // Respons adalah 'found' dengan data
    echo json_encode(['status' => 'found', 'data' => $data]);
} else {
    // Data tidak ditemukan untuk id_name ini
    echo json_encode(['status' => 'not_found', 'message' => 'Data belum ada untuk ID Name ini.']);
}

// Tutup statement dan koneksi
$stmt->close();
$conn->close();
?>