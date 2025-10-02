<?php
// File: rencana_tl_korektif.php

// Pindahkan semua logika PHP ke bagian atas file
// untuk memastikan koneksi database dan data disiapkan sebelum HTML
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Array untuk daftar nama bulan
$bulan_list = [
    1 => "Januari", 2 => "Februari", 3 => "Maret", 4 => "April", 5 => "Mei", 6 => "Juni",
    7 => "Juli", 8 => "Agustus", 9 => "September", 10 => "Oktober", 11 => "November", 12 => "Desember"
];

// Dapatkan filter dari URL
$selected_month = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;
$selected_year = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$search_query = isset($_GET['q']) ? $_GET['q'] : '';

// Perbaikan di sini: Tambahkan kondisi untuk memastikan nama_fasilitas tidak kosong
$whereClause = "WHERE nama_fasilitas IS NOT NULL AND nama_fasilitas != ''";

if (!empty($selected_month)) {
    $safe_month = mysqli_real_escape_string($conn, $bulan_list[$selected_month]);
    $whereClause .= " AND bulan = '" . $safe_month . "'";
}
$safe_year = mysqli_real_escape_string($conn, $selected_year);
$whereClause .= " AND tahun = " . $safe_year;
if (!empty($search_query)) {
    $safe_search = mysqli_real_escape_string($conn, $search_query);
    $whereClause .= " AND nama_fasilitas LIKE '%" . $safe_search . "%'";
}

// Pengaturan paginasi
$per_page = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

// Kueri utama untuk mengambil data dengan filter dan paginasi
$sql = "SELECT id_name, bulan, tahun, nama_fasilitas, usulan_perbaikan, foto_ketidaksesuaian, status_tl
         FROM tabel_tindak_lanjut
         $whereClause
         LIMIT $per_page OFFSET $offset";
$result = $conn->query($sql);

// Kueri untuk menghitung total data (untuk paginasi)
$total_rows_query = "SELECT COUNT(*) FROM tabel_tindak_lanjut $whereClause";
$total_rows_result = $conn->query($total_rows_query);
if ($total_rows_result) {
    $total_rows = $total_rows_result->fetch_row()[0];
    $total_pages = ceil($total_rows / $per_page);
} else {
    $total_rows = 0;
    $total_pages = 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perbaikan Fasilitas</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            background-color: #007074;
            color: white;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        /* Aturan untuk main content, sesuaikan margin-left jika lebar sidebar berubah */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: margin-left 0.3s ease;
            flex-grow: 1;
        }

        /* Aturan untuk div pembungkus form filter */
        .filter-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 0px;
            margin-top: 0px;
        }
        form.filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            background: #f5f5f5;
            padding: 16px;
            border-radius: 8px;
            max-width: 720px;
            width: 100%;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        form.filter-form label {
            font-weight: 600;
            font-size: 12px;
        }
        form.filter-form select,
        form.filter-form button,
        form.filter-form input[type="text"] {
            font-size: 12px;
            padding: 6px;
            border-radius: 4px;
            border: 1px solid #ccc;
            width: 100%;
        }
        form.filter-form button {
            background-color: rgb(7, 80, 86);
            color: white;
            border: none;
            font-weight: 500;
        }
        .filter-form .form-group {
            flex: 1;
            min-width: 160px;
        }

        table {
            font-size: 13px;
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #007074;
            color: white;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
        }

        td {
            color: #333;
            font-size: 12.5px;
        }
        
        button.btn-primary.btn-sm {
            background-color: #007074;
            border-color: #007074;
        }
        button.btn-primary.btn-sm:hover {
            background-color: #005f5b;
            border-color: #005f5b;
        }

        select {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 11px;
            margin-right: 10px;
        }

        h1 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 16px;
            text-align: center;
        }
        h2 {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 16px;
            text-align: center;
        }

        .pagination {
            margin-top: 20px;
            text-align: center;
        }
        .pagination a {
            padding: 8px 16px;
            text-decoration: none;
            border: 1px solid #ddd;
            color: #000;
        }
        .pagination a.active {
            background-color: #007074;
            color: white;
            border: 1px solid #007074;
        }

        .form-container {
            margin-top: 30px;
            padding: 20px;
            background-color: #f0f0f0;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
        
        /* CSS tambahan untuk gambar di tabel */
        .table-img {
            max-width: 100px; /* Ukuran maksimal lebar gambar */
            height: auto;
            display: block; /* Menghilangkan spasi ekstra di bawah gambar */
            margin: 0 auto; /* Pusatkan gambar */
        }
    </style>
</head>
<body>

<div class="sidebar">
    <?php
        include_once("../UI/sidebar.php");
    ?>
</div>

<div class="main-content">
    <h2>Laporan Usulan Perbaikan Fasilitas</h2>
    
    <form method="GET" class="filter-form" action="">
        <div class="form-group">
            <label for="bulan">Bulan:</label>
            <select name="bulan" id="bulan">
                <option value="">Semua Bulan</option>
                <?php foreach ($bulan_list as $num => $name): ?>
                    <option value="<?= $num ?>" <?= ($num == $selected_month) ? 'selected' : '' ?>>
                        <?= $name ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="tahun">Tahun:</label>
            <select name="tahun" id="tahun">
                <?php for ($th = 2023; $th <= 2025; $th++): ?>
                    <option value="<?= $th ?>" <?= ($th == $selected_year) ? 'selected' : '' ?>>
                        <?= $th ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="q">Nama Fasilitas:</label>
            <input type="text" name="q" id="q" value="<?= htmlspecialchars($search_query) ?>" placeholder="Cari fasilitas...">
        </div>
        <button type="submit">Filter & Cari</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Nama Fasilitas</th>
                <th>Usulan Perbaikan</th>
                <th>Foto Fasilitas</th>
                <th>Status Tindaklanjut</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                $no = ($page - 1) * $per_page + 1;
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['bulan']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tahun']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_fasilitas']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['usulan_perbaikan']) . "</td>";
                    
                    // Menampilkan foto
                    echo "<td>";
                    if (!empty($row['foto_ketidaksesuaian'])) {
                        $imagePath = "uploads/" . $row['foto_ketidaksesuaian'];
                        
                        if (file_exists($imagePath)) {
                            echo "<img src='" . htmlspecialchars($imagePath) . "' alt='Foto Fasilitas' class='table-img'>";
                        } else {
                            echo "File tidak ditemukan";
                        }
                    } else {
                        echo "Tidak ada foto";
                    }
                    echo "</td>";
                    
                    // KONDISI YANG DIPERBAIKI
                    echo "<td>";
                    if (empty($row['status_tl'])) {
                        echo "Belum Ditindaklanjuti";
                    } else {
                        echo htmlspecialchars($row['status_tl']);
                    }
                    echo "</td>";
                    
                    // Kolom Aksi dengan tombol
                    echo '<td><button onclick="showForm(\'' . htmlspecialchars($row['id_name'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['nama_fasilitas'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['bulan'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['tahun'], ENT_QUOTES) . '\')" class="btn btn-primary btn-sm">Rencanakan Tindak Lanjut</button></td>';
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>Tidak ada data yang ditemukan.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php
                $queryString = http_build_query(array_merge($_GET, ['page' => $i]));
            ?>
            <a href="?<?= $queryString ?>" class="<?= $i == $page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

    <div id="tindakLanjutForm" class="card form-container" style="display: none;">
        <div class="card-header"><h2 class="h5 mb-0">Form Input Tindak Lanjut</h2></div>
        <div class="card-body">
            <form id="tlForm" method="POST" action="simpan_tl_korektif.php">
                
                <input type="hidden" id="id_name" name="id_name">

                <div class="form-group">
                    <label for="nama_fasilitas">Nama Fasilitas:</label>
                    <input type="text" id="nama_fasilitas" name="nama_fasilitas" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="bulan_tl">Bulan:</label>
                    <input type="text" id="bulan_tl" name="bulan_tl" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="tahun_tl">Tahun:</label>
                    <input type="text" id="tahun_tl" name="tahun_tl" class="form-control" readonly>
                </div>

                <div class="form-group">
                    <label for="rencana_tanggal_perbaikan">Tanggal Rencana Perbaikan:</label>
                    <input type="date" id="rencana_tanggal_perbaikan" name="rencana_tanggal_perbaikan" class="form-control">
                </div>
                <div class="form-group">
                    <label for="rencana_perbaikan_sipil">Rencana Perbaikan Sipil:</label>
                    <input type="text" id="rencana_perbaikan_sipil" name="rencana_perbaikan_sipil" class="form-control">
                </div>
                <div class="form-group">
                    <label for="rencana_perbaikan_umum">Rencana Perbaikan Umum:</label>
                    <input type="text" id="rencana_perbaikan_umum" name="rencana_perbaikan_umum" class="form-control">
                </div>
                <div class="form-group">
                    <label for="rencana_perbaikan_lain_lain">Rencana Perbaikan Lain-lain:</label>
                    <input type="text" id="rencana_perbaikan_lain_lain" name="rencana_perbaikan_lain_lain" class="form-control">
                </div>
                <div class="form-group">
                    <label for="rencana_rab_sipil">Rencana RAB Sipil:</label>
                    <input type="number" step="0.01" id="rencana_rab_sipil" name="rencana_rab_sipil" class="form-control">
                </div>
                <div class="form-group">
                    <label for="rencana_rab_umum">Rencana RAB Umum:</label>
                    <input type="number" step="0.01" id="rencana_rab_umum" name="rencana_rab_umum" class="form-control">
                </div>
                <div class="form-group">
                    <label for="rencana_rab_lain_lain">Rencana RAB Lain-lain:</label>
                    <input type="number" step="0.01" id="rencana_rab_lain_lain" name="rencana_rab_lain_lain" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Simpan Tindak Lanjut</button>
                <button type="button" class="btn btn-secondary" onclick="hideForm()">Batal</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    function showForm(idName, namaFasilitas, bulan, tahun) {
        // id_name diisi ke hidden input
        document.getElementById('id_name').value = idName; 
        document.getElementById('nama_fasilitas').value = namaFasilitas;
        document.getElementById('bulan_tl').value = bulan;
        document.getElementById('tahun_tl').value = tahun;
        document.getElementById('tindakLanjutForm').style.display = 'block';
    }

    function hideForm() {
        document.getElementById('tindakLanjutForm').style.display = 'none';
        document.getElementById('tlForm').reset();
    }
</script>

<?php
// Tutup koneksi
$conn->close();
?>
</body>
</html>