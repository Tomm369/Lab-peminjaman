<?php
// Konfigurasi koneksi database
$host = "localhost";
$username = "root";        
$password = "";            
$database = "asiaap";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari database
$query = "SELECT * FROM tb_caterpillar ORDER BY tanggal_operasi DESC"; 
$result = mysqli_query($conn, $query);

// Cek jika query gagal
if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hasil Input Caterpillar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Membuat garis tabel lebih hitam dan tebal */
        .table-bordered th,
        .table-bordered td {
            border: 2px solid #000 !important;
        }
        thead.table-primary th {
            border: 2px solid #000 !important;
        }
    </style>
</head>
<body class="bg-dark text-light">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📋 Data Hasil Input Caterpillar</h2>
        <a href="pengoperasian_caterpillar_3406B.php" class="btn btn-primary">
            ⬅️ Kembali
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-dark table-hover align-middle">
            <thead class="table-primary text-dark text-center">
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">Nama Operator</th>
                    <th rowspan="2">Tanggal Operasi</th>
                    <th colspan="7">Pra Pengoperasian</th>
                    <th colspan="11">Pengoperasian</th>
                    <th rowspan="2">Keterangan Pra</th>
                    <th rowspan="2">Catatan Operasi</th>
                </tr>
                <tr>
                    <?php 
                    for ($i=1; $i<=7; $i++) {
                        echo "<th>Q$i</th>";
                    }
                    for ($i=8; $i<=18; $i++) {
                        echo "<th>Q$i</th>";
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>".$no++."</td>";
                        echo "<td>".$row['nama_operator']."</td>";
                        echo "<td>".date('d-m-Y', strtotime($row['tanggal_operasi']))."</td>";

                        // Tampilkan Q1-Q7
                        for ($i=1; $i<=7; $i++) {
                            echo "<td>".(isset($row["que$i"]) ? $row["que$i"] : "-")."</td>";
                        }

                        // Tampilkan Q8-Q18
                        for ($i=8; $i<=18; $i++) {
                            echo "<td>".(isset($row["que$i"]) ? $row["que$i"] : "-")."</td>";
                        }

                        echo "<td>".$row['ket_pra']."</td>";
                        echo "<td>".$row['ket_ope']."</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='22' class='text-center text-warning'>Belum ada data tersimpan</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
