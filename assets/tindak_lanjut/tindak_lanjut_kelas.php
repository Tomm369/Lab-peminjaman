<?php
// tindak_lanjut_kelas.php

// Hubungkan ke database menggunakan konfigurasi XAMPP/phpMyAdmin
$conn = new mysqli("localhost", "root", "", "ebgr");

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM data_input_kelas_fix";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tindak Lanjut Kelas</title>
</head>
<body>
    <h1>Data Tindak Lanjut Kelas</h1>
    <table border="1" cellpadding="5">
        <?php
        if ($result->num_rows > 0) {
            // Menampilkan header tabel secara dinamis
            $fields = $result->fetch_fields();
            echo "<tr>";
            foreach ($fields as $field) {
                echo "<th>" . $field->name . "</th>";
            }
            echo "</tr>";
            
            // Menampilkan data tiap baris
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                foreach ($row as $cell) {
                    echo "<td>" . $cell . "</td>";
                }
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='100%'>Tidak ada data.</td></tr>";
        }
        $conn->close();
        ?>
    </table>
    <br>
    <a href="tindaklanjut_index.php">Kembali ke Menu Utama</a>
</body>
</html>
