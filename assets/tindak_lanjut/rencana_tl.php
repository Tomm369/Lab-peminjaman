<?php
// File: rencana_tindak_lanjut_kamar.php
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
// Kondisi tambahan untuk status, kenyamanan, dan kelengkapan
$kondisi_tambahan = " (t.status_kamar = 'TIDAK BISA DIGUNAKAN' OR t.kenyamanan = 'PERLU PERHATIAN' OR t.kelengkapan_kamar = 'PERLU PERBAIKAN') ";
$whereClause .= " AND " . $kondisi_tambahan;

// Query data utama
// Pagination setup
$per_page = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

// Total data
$count_result = $conn->query("SELECT COUNT(*) as total FROM data_input_kamar_fix t $whereClause");
$total_rows = $count_result ? (int)$count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_rows / $per_page);

// Query dengan limit yang telah dikoreksi untuk JOIN dan filter
$sql = "SELECT
    t.*,
    tl.rencana_tanggal_perbaikan,
    tl.status_tl
FROM data_input_kamar_fix t
LEFT JOIN tabel_tindak_lanjut tl ON t.id_name = tl.id_name AND t.bulan = tl.bulan AND t.tahun = tl.tahun
$whereClause AND (tl.status_tl IS NULL OR tl.status_tl <> 'Selesai') AND tl.rencana_tanggal_perbaikan IS NULL
ORDER BY t.last_update DESC LIMIT $offset, $per_page";
$result = $conn->query($sql);

// Default setting
$dataType = 'preventive';
$viewAll = false;

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Analitik Bulanan Kondisi Kamar</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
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
        text-align: center; /* Sudah ditambahkan sebelumnya */
    }
    h2 {
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 16px;
        text-align: center; /* Sudah ditambahkan sebelumnya */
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
        /* Di layar kecil, filter-form mungkin perlu disesuaikan margin-nya jika tidak ada sidebar */
        .filter-form {
            margin-left: auto;
            margin-right: auto;
            /* Mungkin perlu max-width yang berbeda di layar kecil */
            max-width: 95%; /* Contoh */
        }
    }

    /* Tambahan untuk pewarnaan sel tabel */
    .status-tidak-bisa {
        color: red;
    }

    .kenyamanan-perlu-perhatian {
        color: red;
    }

    .kelengkapan-perlu-perbaikan {
        color: red;
    }
    /* ... gaya CSS lainnya ... */

    /* Aturan untuk mewarnai kolom Aksi (sel <td>-nya) */
    .aksi-cell {
        background-color:rgb(30, 1, 22); /* Contoh: warna abu-abu muda */
        /* Anda bisa ganti dengan warna lain, contoh: */
        /* background-color: #ffffcc; */ /* Kuning muda */
        /* background-color: #cfe2ff; */ /* Biru muda (dari Bootstrap) */
    }

    /* Jika Anda ingin warna latar belakangnya berbeda saat baris di-hover,
        tambahkan aturan berikut (Bootstrap default hover akan menimpa background-color sel individual,
        jadi ini mungkin tidak selalu berfungsi tanpa !important atau spesifisitas lebih tinggi): */
    /*
    .table-hover tbody tr:hover .aksi-cell {
        background-color: #d0d3d6; // Warna yang sedikit berbeda saat hover
    }
    */

</style>
</head>

<body>
<div class="main-content">
<h1>Rencana Tindaklanjut Kamar Bulan <?php echo !empty($selected_month) ? $bulan_list[$selected_month] : "Semua Bulan"; ?> <?php echo $selected_year; ?></h1>
<h2>  (Data ini telah memfilter kamar yang Tidak Dapat Digunakan dan Perlu Perhatian)</h2>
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
     // Tentukan jumlah baris per halaman
$limit = 10;

// Ambil halaman saat ini dari parameter GET
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Hitung offset
$offset = ($page - 1) * $limit;

        if ($result && $result->num_rows > 0) {
            if ($dataType === 'corrective') {
                echo "<tr>";
                foreach ($result->fetch_fields() as $field) {
                    if ($field->name !== 'Nomor') {
                        echo "<th>" . htmlspecialchars($field->name) . "</th>";
                    }
                }
                echo "<th>Aksi</th></tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($row as $col => $cell) {
                        if ($col === 'Nomor') continue;
                        echo "<td>";
                        echo ($col === 'foto' && !empty($cell))
                            ? "<img src='uploads/" . htmlspecialchars($cell) . "' width='100'>"
                            : htmlspecialchars($cell);
                        echo "</td>";
                    }
                    // OLD: echo '<td class="aksi-cell"><button onclick="showForm(\'' . htmlspecialchars($row['id_name'], ENT_QUOTES) . '\')" class="btn btn-info btn-sm btn-tindak-lanjut-kamar">Rencanakan Tindak Lanjut</button></td>';
                    echo "</tr>";
                }
            } else {
                echo "<tr>
                                <th>Bulan</th>
                                <th>Nama Gedung</th>
                                <th>Nama Ruangan</th>
                                <th>Status Kamar</th>
                                <th>Kenyamanan</th>
                                <th>Kelengkapan Kamar</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['bulan']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['site']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['id_name']) . "</td>";
                    echo "<td>";
                    $tooltip_content_status = "";
                    if (htmlspecialchars($row['status_kamar']) == 'TIDAK BISA DIGUNAKAN') {
                        if (htmlspecialchars($row['tempat_tidur_lengkap']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['tempat_tidur_lengkap']) == 'Tidak Ada') {
                            $tooltip_content_status .= "Tempat Tidur lengkap: " . htmlspecialchars($row['tempat_tidur_lengkap'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['lemari_pakaian']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['lemari_pakaian']) == 'Tidak Ada') {
                            $tooltip_content_status .= "Lemari Pakaian: " . htmlspecialchars($row['lemari_pakaian'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['meja_dan_kursi']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['meja_dan_kursi']) == 'Tidak Ada') {
                            $tooltip_content_status .= "Meja dan Kursi: " . htmlspecialchars($row['meja_dan_kursi'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['ac']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['ac']) == 'Tidak Ada') {
                            $tooltip_content_status .= "AC: " . htmlspecialchars($row['ac'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['kondisi_sipil_umum']) == 'Kondisi Buruk') {
                            $tooltip_content_status .= "Kondisi Sipil Umum: " . htmlspecialchars($row['kondisi_sipil_umum'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['kondisi_umum_kamar_mandi']) == 'Kondisi Buruk') {
                            $tooltip_content_status .= "Kondisi Umum Kamar Mandi: " . htmlspecialchars($row['kondisi_umum_kamar_mandi'], ENT_QUOTES) . "<br>";
                        }
                       if (!empty($row['catatan_kondisi_mayor_kamar'])) {
                                echo '<span data-toggle="tooltip" data-html="true" title="' . htmlspecialchars($tooltip_content_status, ENT_QUOTES) . '" style="cursor: help;">' . htmlspecialchars($row['status_kamar']) . ' <i class="fas fa-exclamation-triangle"></i></span>';
                        } else {
                            echo htmlspecialchars($row['status_kamar']);
                        }
                    } else {
                        echo htmlspecialchars($row['status_kamar']);
                    }
                    echo "</td>";

                    echo "<td>";
                    $tooltip_content_kenyamanan = "";
                    if (htmlspecialchars($row['kenyamanan']) == 'PERLU PERHATIAN') {
                        if (htmlspecialchars($row['aroma']) == 'Kondisi Buruk') {
                            $tooltip_content_kenyamanan .= "Aroma: " . htmlspecialchars($row['aroma'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['kebersihan']) == 'Kondisi Buruk') {
                            $tooltip_content_kenyamanan .= "Kebersihan: " . htmlspecialchars($row['kebersihan'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['penerangan']) == 'Kondisi Buruk') {
                            $tooltip_content_kenyamanan .= "Penerangan: " . htmlspecialchars($row['penerangan'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['kondisi_air']) == 'Kondisi Buruk') {
                            $tooltip_content_kenyamanan .= "Kondisi Air: " . htmlspecialchars($row['kondisi_air'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['sirkulasi_udara']) == 'Kondisi Buruk') {
                            $tooltip_content_kenyamanan .= "Sirkulasi Udara: " . htmlspecialchars($row['sirkulasi_udara'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['kondisi_sipil_detail']) == 'Kondisi Buruk') {
                            $tooltip_content_kenyamanan .= "Kondisi Sipil Detail: " . htmlspecialchars($row['kondisi_sipil_detail'], ENT_QUOTES) . "<br>";
                        }
                        echo '<span data-toggle="tooltip" data-html="true" title="' . htmlspecialchars($tooltip_content_kenyamanan, ENT_QUOTES) . '" style="cursor: help;">' . htmlspecialchars($row['kenyamanan']) . ' <i class="fas fa-exclamation-triangle"></i></span>';
                    } else {
                        echo htmlspecialchars($row['kenyamanan']);
                    }
                    echo "</td>";

                    echo "<td>";
                    $tooltip_content_kelengkapan = "";
                    if (htmlspecialchars($row['kelengkapan_kamar']) == 'PERLU PERBAIKAN') {
                        if (htmlspecialchars($row['tv_dan_remote']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['tv_dan_remote']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "TV dan Remote: " . htmlspecialchars($row['tv_dan_remote'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['cermin_50_x_150_cm']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['cermin_50_x_150_cm']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Cermin: " . htmlspecialchars($row['cermin_50_x_150_cm'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['teko_pemanas']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['teko_pemanas']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Teko Pemanas: " . htmlspecialchars($row['teko_pemanas'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['keranjang_pakaian_kotor']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['keranjang_pakaian_kotor']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Keranjang Pakaian Kotor: " . htmlspecialchars($row['keranjang_pakaian_kotor'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['jam_dinding']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['jam_dinding']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Jam Dinding: " . htmlspecialchars($row['jam_dinding'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['gantungan_pakaian_4_buah_per_peserta']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['gantungan_pakaian_4_buah_per_peserta']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Gantungan Pakaian: " . htmlspecialchars($row['gantungan_pakaian_4_buah_per_peserta'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['galon_air']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['galon_air']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Galon Air: " . htmlspecialchars($row['galon_air'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['gelas']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['gelas']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Gelas: " . htmlspecialchars($row['gelas'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['cangkir']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['cangkir']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Cangkir: " . htmlspecialchars($row['cangkir'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['sendok_teh']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['sendok_teh']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Sendok Teh : " . htmlspecialchars($row['sendok_teh'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['rak_sepatu']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['rak_sepatu']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Rak sepatu: " . htmlspecialchars($row['rak_sepatu'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['keset_kaki']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['keset_kaki']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Keset Kaki: " . htmlspecialchars($row['keset_kaki'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['tempat_sampah']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['tempat_sampah']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Tempat Sampah: " . htmlspecialchars($row['tempat_sampah'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['sejadah']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['sejadah']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Sejadah: " . htmlspecialchars($row['sejadah'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['gordyn']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['gordyn']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Gordyn: " . htmlspecialchars($row['gordyn'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['jemuran_handuk']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['jemuran_handuk']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Jemuran Handuk : " . htmlspecialchars($row['jemuran_handuk'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['shower_kamar_mandi']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['shower_kamar_mandi']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Shower Kamar Mandi: " . htmlspecialchars($row['shower_kamar_mandi'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['wastafel_dan_kelengkapan']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['wastafel_dan_kelengkapan']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Wastafel dan Kelengkapannya: " . htmlspecialchars($row['wastafel_dan_kelengkapan'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['closet_dan_kelengkapannya']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['closet_dan_kelengkapannya']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Kloset dan Kelengkapannya: " . htmlspecialchars($row['closet_dan_kelengkapannya'], ENT_QUOTES) . "<br>";
                        }
                        if (htmlspecialchars($row['gantungan_di_kamar_mandi']) == 'Ada Kondisi Rusak' || htmlspecialchars($row['gantungan_di_kamar_mandi']) == 'Tidak Ada') {
                            $tooltip_content_kelengkapan .= "Gantungan di Kamar Mandi : " . htmlspecialchars($row['gantungan_di_kamar_mandi'], ENT_QUOTES) . "<br>";
                        }
                        echo '<span data-toggle="tooltip" data-html="true" title="' . htmlspecialchars($tooltip_content_kelengkapan, ENT_QUOTES) . '" style="cursor: help;">' . htmlspecialchars($row['kelengkapan_kamar']) . ' <i class="fas fa-exclamation-triangle"></i></span>';
                    } else {
                        echo htmlspecialchars($row['kelengkapan_kamar']);
                    }
                    echo "</td>";
                     echo "<td>" . htmlspecialchars($row['catatan_kondisi_mayor_kamar']) . " - " . htmlspecialchars($row['catatan_kenyamanan']) . " - " . htmlspecialchars($row['catatan_ketidaksesuaian_kelengkapan_kamar_dan_detail_perbaikan']) . "</td>";
                    echo '<td class="aksi-cell"><button onclick="showForm(\'' . htmlspecialchars($row['id_name'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['bulan'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['tahun'], ENT_QUOTES) . '\')" class="btn btn-info btn-sm btn-tindak-lanjut-kamar">Rencanakan Tindak Lanjut</button></td>';
                    echo "</tr>";
                }
            }
        } else {
            echo "<tr><td colspan='9'>Tidak ada data.</td></tr>"; // Changed colspan to 9 for the new column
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
            <form method="POST" action="simpan_tindak_lanjut.php">
                <table class="table table-borderless">
                    <tr><td>ID Name:</td><td><input type="text" id="id_name" name="id_name" readonly required class="form-control"></td></tr>
                    <tr><td>Bulan:</td><td><input type="text" id="bulan_kamar" name="bulan_kamar" readonly required class="form-control"></td></tr>
                    <tr><td>Tahun:</td><td><input type="text" id="tahun_kamar" name="tahun_kamar" readonly required class="form-control"></td></tr>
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

// UPDATED: showForm function with tahunKamar parameter
function showForm(idName, bulanKamar, tahunKamar) {
    document.getElementById('tindakLanjutForm').style.display = 'block';
    document.getElementById('id_name').value = idName;
    document.getElementById('bulan_kamar').value = bulanKamar;
    document.getElementById('tahun_kamar').value = tahunKamar; // NEW: Set tahun_kamar value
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