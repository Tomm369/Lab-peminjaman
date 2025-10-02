<?php
// File: rencana_tindak_lanjut_kelas.php
foreach (glob("../UI/*.php") as $uiFile) {
    include_once($uiFile);
}
$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$bulan_list = [
    1=>"Januari",2=>"Februari",3=>"Maret",4=>"April",5=>"Mei",6=>"Juni",
    7=>"Juli",8=>"Agustus",9=>"September",10=>"Oktober",11=>"November",12=>"Desember"
];

$selected_month = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;
$selected_year  = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$selected_site  = isset($_GET['site']) ? $_GET['site'] : '';

$site_list = [];
$site_query = $conn->query("SELECT DISTINCT site FROM data_asset WHERE category ='GEDUNG MESS' ORDER BY site ASC");
if ($site_query) {
    while ($row = $site_query->fetch_assoc()) {
        $site_list[] = $row['site'];
    }
}

// WHERE clause
$whereClause = "WHERE 1=1";
if (!empty($selected_month)) {
    $whereClause .= " AND t.bulan = '".$bulan_list[$selected_month]."'";
}
$whereClause .= " AND t.tahun = $selected_year";
if (!empty($selected_site)) {
    $whereClause .= " AND t.site = '$selected_site'";
}
// Kondisi tambahan untuk status, kenyamanan_kelas, dan kelengkapan
// Mengasumsikan 'status_kelas', 'kenyamanan_kelas', 'kelengkapan_kelas' adalah kolom yang relevan
$kondisi_tambahan = " (t.status_kelas = 'TIDAK BISA DIGUNAKAN' OR t.kenyamanan_kelas = 'PERLU PERHATIAN' OR t.kelengkapan_kelas = 'PERLU PERBAIKAN') ";
$whereClause .= " AND " . $kondisi_tambahan;

// Filter baru untuk status_tl dari tabel_tindak_lanjut, termasuk NULL
// Menggunakan alias 'tl' untuk tabel_tindak_lanjut
$whereClause .= " AND (tl.status_tl IS NULL OR tl.status_tl IN ('Belum Ditindaklanjuti', 'On Progress'))";

// Pagination setup
$per_page = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

// Total data - Perubahan di sini untuk menyertakan JOIN
$count_result = $conn->query("SELECT COUNT(*) as total FROM data_input_kelas_fix t LEFT JOIN tabel_tindak_lanjut tl ON t.id_name = tl.id_name $whereClause");
$total_rows = $count_result ? (int)$count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_rows / $per_page);

// Query dengan limit - Perubahan di sini untuk menyertakan JOIN dan memilih tl.status_tl
// Pastikan Anda juga memilih kolom 'bulan' dan 'tahun' dari tabel 'data_input_kelas_fix' (t)
$sql = "SELECT
    t.*, tl.status_tl
    FROM data_input_kelas_fix t
    LEFT JOIN tabel_tindak_lanjut tl ON t.id_name = tl.id_name
$whereClause
    ORDER BY t.last_update DESC LIMIT $offset, $per_page";
$result = $conn->query($sql);

// Default setting
$dataType = 'preventive'; // Jika tidak digunakan, bisa dihapus

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Analitik Bulanan Kondisi Kelas</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
    /* Aturan untuk main content, sesuaikan margin-left jika lebar sidebar berubah */
    .main-content {
        margin-left: 250px; /* Sesuaikan dengan lebar sidebar */
        padding: 20px;
        transition: margin-left 0.3s ease;
    }

    .sidebar.collapsed + .main-content {
        margin-left: 60px;
    }

    /* Aturan untuk div pembungkus form filter */
   .filter-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 0px;margin-top: 0px;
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
            font-weight: 600;font-size: 12px;
        }
        form.filter-form select,
        form.filter-form button {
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

    th,
    td {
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

    button[type="submit"] {
        background-color: #007074;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 11px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button[type="submit"]:hover {
        background-color: #005f5b;
    }

    select {
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 11px;
        margin-right: 10px;
    }

    h1{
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

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .main-content {
            margin-left: 60px;
        }
        .filter-form {
            margin-left: auto;
            margin-right: auto;
            max-width: 95%;
        }
    }

    /* Tambahan untuk pewarnaan sel tabel */
    .status-tidak-bisa {
        color: red;
    }

    .kenyamanan_kelas-perlu-perhatian {
        color: red;
    }

    .kelengkapan-perlu-perbaikan {
        color: red;
    }
    
    .aksi-cell {
        background-color:rgb(30, 1, 22);
    }
</style>
</head>

<body>
<div class="main-content">
<h1>Rencana Tindaklanjut Kelas Bulan <?php echo !empty($selected_month) ? $bulan_list[$selected_month] : "Semua Bulan"; ?> <?php echo $selected_year; ?></h1>
<h2>(Data ini telah memfilter kelas yang Tidak Dapat Digunakan dan Perlu Perhatian)</h2>
<div class="filter-wrapper">
    <form method="GET" class="filter-form" action="">
        <div class="form-group">
        <label for="bulan">Bulan:</label>
        <select name="bulan" id="bulan">
            <option value="">Semua Bulan</option>
            <?php foreach ($bulan_list as $num => $name) {
                $selected = ($num == $selected_month) ? 'selected' : '';
                echo "<option value='$num' $selected>$name</option>";
            } ?>
        </select>
            </div>
            <div class="form-group">
        <label for="tahun">Tahun:</label>
        <select name="tahun" id="tahun">
            <?php for ($th = 2023; $th <= 2025; $th++) {
                $selected = ($th == $selected_year) ? 'selected' : '';
                echo "<option value='$th' $selected>$th</option>";
            } ?>
        </select>
            </div>
 <div class="form-group">
        <label for="site">Site:</label>
        <select name="site" id="site">
            <option value="">Semua Site</option>
            <?php foreach ($site_list as $site) {
                $selected = ($site == $selected_site) ? 'selected' : '';
                echo "<option value=\"$site\" $selected>$site</option>";
            } ?>
        </select>
</div>
 <div class="form-group" style="flex: 0 0 auto;">
                <label>&nbsp;</label>
        <button type="submit">Tampilkan</button>
        </div>
    </form>
</div>


<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
     <?php
        if ($result && $result->num_rows > 0) {
            // Header tabel
            echo "<thead><tr>";
            echo "<th>Bulan</th>";
            echo "<th>Nama Gedung</th>";
            echo "<th>Nama Kelas</th>"; // Mengubah 'Nama Kamar' menjadi 'Nama Kelas'
            echo "<th>Status Kelas</th>";
            echo "<th>kenyamanan_kelas</th>";
            echo "<th>Kelengkapan Kelas</th>"; // Mengubah 'Kelengkapan Kamar' menjadi 'Kelengkapan Kelas'
            echo "<th>Catatan</th>";
            echo "<th>Status Tindaklanjut</th> ";
            echo "<th>Aksi</th>";
            echo "</tr></thead><tbody>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['bulan']) . "</td>";
                echo "<td>" . htmlspecialchars($row['site']) . "</td>";
                echo "<td>" . htmlspecialchars($row['id_name']) . "</td>";

                // --- Status Kelas Tooltip ---
                echo "<td>";
                $tooltip_content_status = "";
                // Mengasumsikan 'status_kelas' adalah kolom yang benar
                if (htmlspecialchars($row['status_kelas']) == 'TIDAK BISA DIGUNAKAN') {
                    if (htmlspecialchars($row['meja_kursi_sesuai_layout']) == 'Ada Kondisi Buruk' || htmlspecialchars($row['meja_kursi_sesuai_layout']) == 'Tidak Ada') {
                        $tooltip_content_status .= "Meja Kursi Sesuai Layout: " . htmlspecialchars($row['meja_kursi_sesuai_layout'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['proyektor']) == 'Ada Kondisi Buruk' || htmlspecialchars($row['proyektor']) == 'Tidak Ada') {
                        $tooltip_content_status .= "Proyektor: " . htmlspecialchars($row['proyektor'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['layar_lcd']) == 'Ada Kondisi Buruk' || htmlspecialchars($row['layar_lcd']) == 'Tidak Ada') {
                        $tooltip_content_status .= "Layar LCD: " . htmlspecialchars($row['layar_lcd'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['laptop_instruktur']) == 'Ada Kondisi Buruk' || htmlspecialchars($row['laptop_instruktur']) == 'Tidak Ada') {
                        $tooltip_content_status .= "Laptop Instruktur: " . htmlspecialchars($row['laptop_instruktur'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['ac']) == 'Ada Kondisi Buruk' || htmlspecialchars($row['ac']) == 'Tidak Ada') {
                        $tooltip_content_status .= "AC: " . htmlspecialchars($row['ac'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['kondisi_sipil_umum']) == 'Kondisi Buruk') {
                        $tooltip_content_status .= "Kondisi Sipil Umum: " . htmlspecialchars($row['kondisi_sipil_umum'], ENT_QUOTES) . "<br>";
                    }
                    // Asumsi 'catatan_kondisi_mayor_kelas' jika ada, atau gunakan yang umum
                    if (!empty($row['catatan_kondisi_mayor_kelas']) || !empty($tooltip_content_status)) { // Menambahkan kondisi !empty($tooltip_content_status)
                        echo '<span data-toggle="tooltip" data-html="true" title="' . htmlspecialchars($tooltip_content_status, ENT_QUOTES) . '" style="cursor: help;">' . htmlspecialchars($row['status_kelas']) . ' <i class="fas fa-exclamation-triangle"></i></span>';
                    } else {
                        echo htmlspecialchars($row['status_kelas']);
                    }
                } else {
                    echo htmlspecialchars($row['status_kelas']);
                }
                echo "</td>";

                // --- kenyamanan_kelas Tooltip ---
                echo "<td>";
                $tooltip_content_kenyamanan_kelas = "";
                if (htmlspecialchars($row['kenyamanan_kelas']) == 'PERLU PERHATIAN') {
                    if (htmlspecialchars($row['aroma']) == 'Kondisi Buruk') {
                        $tooltip_content_kenyamanan_kelas .= "Aroma: " . htmlspecialchars($row['aroma'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['kebersihan']) == 'Kondisi Buruk') {
                        $tooltip_content_kenyamanan_kelas .= "Kebersihan: " . htmlspecialchars($row['kebersihan'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['penerangan']) == 'Kondisi Buruk') {
                        $tooltip_content_kenyamanan_kelas .= "Penerangan: " . htmlspecialchars($row['penerangan'], ENT_QUOTES) . "<br>";
                                            }
                    if (htmlspecialchars($row['sirkulasi_udara']) == 'Kondisi Buruk') {
                        $tooltip_content_kenyamanan_kelas .= "Sirkulasi Udara: " . htmlspecialchars($row['sirkulasi_udara'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['kondisi_sipil_detail']) == 'Kondisi Buruk') {
                        $tooltip_content_kenyamanan_kelas .= "Kondisi Sipil Detail: " . htmlspecialchars($row['kondisi_sipil_detail'], ENT_QUOTES) . "<br>";
                    }
                    echo '<span data-toggle="tooltip" data-html="true" title="' . htmlspecialchars($tooltip_content_kenyamanan_kelas, ENT_QUOTES) . '" style="cursor: help;">' . htmlspecialchars($row['kenyamanan_kelas']) . ' <i class="fas fa-exclamation-triangle"></i></span>';
                } else {
                    echo htmlspecialchars($row['kenyamanan_kelas']);
                }
                echo "</td>";

                // --- Kelengkapan Kelas Tooltip ---
                echo "<td>";
                $tooltip_content_kelengkapan = "";
                // Mengasumsikan 'kelengkapan_kelas' adalah kolom yang benar
                if (htmlspecialchars($row['kelengkapan_kelas']) == 'PERLU PERBAIKAN') {
                    if (htmlspecialchars($row['whiteboard']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['whiteboard']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Whiteboard: " . htmlspecialchars($row['whiteboard'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['spidol']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['spidol']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Spidol: " . htmlspecialchars($row['spidol'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['penghapus_whiteboard']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['penghapus_whiteboard']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Penghapus Whiteboard: " . htmlspecialchars($row['penghapus_whiteboard'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['flip_chart']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['flip_chart']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Flip Chart: " . htmlspecialchars($row['flip_chart'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['kertas_flip_chart']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['kertas_flip_chart']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Kertas Flip Chart: " . htmlspecialchars($row['kertas_flip_chart'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['remote_projector']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['remote_projector']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Remote Projector: " . htmlspecialchars($row['remote_projector'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['pointer']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['pointer']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Pointer: " . htmlspecialchars($row['pointer'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['baterai_cadangan']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['baterai_cadangan']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Baterai Cadangan: " . htmlspecialchars($row['baterai_cadangan'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['microphone']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['microphone']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Microphone: " . htmlspecialchars($row['microphone'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['soundsystem']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['soundsystem']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Soundsystem: " . htmlspecialchars($row['soundsystem'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['name_table']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['name_table']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Name Table: " . htmlspecialchars($row['name_table'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['kabel_rol']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['kabel_rol']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Kabel Rol: " . htmlspecialchars($row['kabel_rol'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['lampu_emergency']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['lampu_emergency']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Lampu Emergency: " . htmlspecialchars($row['lampu_emergency'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['terminal_stop_kontak_untuk_siswa']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['terminal_stop_kontak_untuk_siswa']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Terminal Stop Kontak untuk Siswa: " . htmlspecialchars($row['terminal_stop_kontak_untuk_siswa'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['remote_ac']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['remote_ac']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Remote AC: " . htmlspecialchars($row['remote_ac'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['dispenser']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['dispenser']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Dispenser: " . htmlspecialchars($row['dispenser'], ENT_QUOTES) . "<br>";
                    }
                    if (htmlspecialchars($row['tata_tertib_siswa']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['tata_tertib_siswa']) == 'Tidak Ada') {
                        $tooltip_content_kelengkapan .= "Tata Tertib Siswa: " . htmlspecialchars($row['tata_tertib_siswa'], ENT_QUOTES) . "<br>";
                    }
                    echo '<span data-toggle="tooltip" data-html="true" title="' . htmlspecialchars($tooltip_content_kelengkapan, ENT_QUOTES) . '" style="cursor: help;">' . htmlspecialchars($row['kelengkapan_kelas']) . ' <i class="fas fa-exclamation-triangle"></i></span>';
                } else {
                    echo htmlspecialchars($row['kelengkapan_kelas']);
                }
                echo "</td>";

                // Catatan
                // Mengganti catatan_kondisi_mayor_kelas dengan catatan_kondisi_mayor_kelas jika ada atau tetap menggunakan yang umum
                echo "<td>" . htmlspecialchars($row['catatan_kondisi_mayor_kelas'] ?? '') . " - " . htmlspecialchars($row['catatan_kenyamanan']) . " - " . htmlspecialchars($row['catatan_ketidaksesuaian_kelengkapan_kelas'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['status_tl'] ?? 'Belum Ditindaklanjuti') . "</td>"; // New column data

                // Aksi - Memperbarui pemanggilan showForm() untuk meneruskan bulan dan tahun
                echo '<td class="aksi-cell"><button onclick="showForm(\'' . htmlspecialchars($row['id_name'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['bulan'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['tahun'], ENT_QUOTES) . '\')" class="btn btn-info btn-sm btn-tindak-lanjut-kelas">Rencanakan Tindak Lanjut</button></td>';
                echo "</tr>";
            }
            echo "</tbody>";
        } else {
            echo "<tr><td colspan='9'>Tidak ada data.</td></tr>"; // Update colspan to 9
        }
        ?>
    </table>
</div>
        
<?php if ($total_pages > 1): ?>
<div style="margin-top: 20px;">
    <nav>
        <ul style="list-style: none; display: flex; gap: 5px; padding: 0;">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li style="display: inline;">
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
                       style="padding: 5px 10px; border: 1px solid #ccc; text-decoration: none;
                                     <?= $i == $page ? 'background-color: #007bff; color: white;' : 'color: black;' ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>
<?php endif; ?>

<div id="tindakLanjutForm" class="card" style="display: none; margin-left:250px">
    <div class="card-header"><h2 class="h5 mb-0">Form Input Tindak Lanjut</h2></div>
    <div class="card-body">
        <form method="POST" action="simpan_tl_kelas.php">
            <table class="table table-borderless">
                <tr><td>ID Name:</td><td><input type="text" id="id_name" name="id_name" readonly required class="form-control"></td></tr>
                <tr><td>Bulan:</td><td><input type="text" id="bulan_tl" name="bulan_tl" readonly class="form-control"></td></tr>
                <tr><td>Tahun:</td><td><input type="text" id="tahun_tl" name="tahun_tl" readonly class="form-control"></td></tr>
                <tr><td>Rencana Tanggal Perbaikan:</td><td><input type="date" name="rencana_tanggal_perbaikan" required class="form-control"></td></tr>
                <tr><td>Rencana Perbaikan Sipil:</td><td><input type="text" name="rencana_perbaikan_sipil" required class="form-control"></td></tr>
                <tr><td>Rencana Perbaikan Umum:</td><td><input type="text" name="rencana_perbaikan_umum" required class="form-control"></td></tr>
                <tr><td>Rencana Perbaikan Lain-Lain:</td><td><input type="text" name="rencana_perbaikan_lain_lain" class="form-control"></td></tr>
                <tr><td>Rencana RAB Sipil:</td><td><input type="text" name="rencana_rab_sipil" onkeyup="formatRupiah(this, '')" required class="form-control"></td></tr>
                <tr><td>Rencana RAB Umum:</td><td><input type="text" name="rencana_rab_umum" onkeyup="formatRupiah(this, '')" required class="form-control"></td></tr>
                <tr><td>Rencana RAB Lain-Lain:</td><td><input type="text" name="rencana_rab_lain_lain" onkeyup="formatRupiah(this, '')" class="form-control"></td></tr>
                                <tr><td colspan="2" class="text-center"><button type="submit" class="btn btn-primary mt-3">Simpan</button></td></tr>
            </table>
        </form>
    </div>
</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
});

// Memperbarui fungsi showForm untuk menerima bulan dan tahun
function showForm(idName, bulan, tahun) {
    document.getElementById('tindakLanjutForm').style.display = 'block';
    document.getElementById('id_name').value = idName;
    document.getElementById('bulan_tl').value = bulan; // Mengisi nilai bulan
    document.getElementById('tahun_tl').value = tahun; // Mengisi nilai tahun
}

function formatRupiah(el, prefix) {
    let number_string = el.value.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    el.value = prefix + rupiah + (split[1] !== undefined ? ',' + split[1] : '');
}
</script>
</body>
</html>

<?php $conn->close(); ?>