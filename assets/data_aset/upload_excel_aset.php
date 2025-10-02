<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "asiaap"; // ganti sesuai DB kamu

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fungsi konversi Excel date ke MySQL format
function excelToDate($val) {
    if (!$val) return null;

    // kalau numeric (serial Excel)
    if (is_numeric($val)) {
        $unixDate = ($val - 25569) * 86400; 
        return gmdate("Y-m-d", $unixDate);
    }

    // fallback kalau string
    $ts = strtotime($val);
    return $ts ? date("Y-m-d", $ts) : null;
}

if (isset($_FILES['fileExcel'])) {
    $fileTmp  = $_FILES['fileExcel']['tmp_name'];
    $ext      = pathinfo($_FILES['fileExcel']['name'], PATHINFO_EXTENSION);

    if ($ext == "xlsx") {
        $zip = new ZipArchive;
        if ($zip->open($fileTmp) === TRUE) {
            // ambil shared strings
            $sharedStrings = [];
            $sharedStringsXML = $zip->getFromName("xl/sharedStrings.xml");
            if ($sharedStringsXML) {
                $sxml = simplexml_load_string($sharedStringsXML);
                foreach ($sxml->si as $si) {
                    $sharedStrings[] = (string)$si->t;
                }
            }

            // ambil sheet pertama
            $sheetXML = $zip->getFromName("xl/worksheets/sheet1.xml");
            if ($sheetXML) {
                $sxml = simplexml_load_string($sheetXML);
                $rowIndex = 0;

                foreach ($sxml->sheetData->row as $row) {
                    $rowIndex++;
                    if ($rowIndex == 1) continue; // skip header

                    $values = [];
                    foreach ($row->c as $c) {
                        $value = (string)$c->v;
                        if (isset($c['t']) && $c['t'] == 's') {
                            $value = $sharedStrings[(int)$value] ?? '';
                        }
                        $values[] = $value;
                    }

                    // skip baris kosong
                    if (count(array_filter($values)) == 0) continue;

                    // mapping kolom sesuai file Excel
                    $site              = $values[0] ?? '';
                    $nama_barang       = $values[1] ?? '';
                    $merk              = $values[2] ?? '';
                    $tipe_model        = $values[3] ?? '';
                    $serial_nomor      = $values[4] ?? '';
                    $kalibrasi_current = excelToDate($values[5] ?? null);
                    $kalibrasi_next    = excelToDate($values[6] ?? null);
                    $kategori_aset     = $values[7] ?? 'Toolbox';
                    $jumlah_aset       = $values[8] ?? '1'; // default jika kosong
                    $statusExcel       = $values[9] ?? 'Tersedia';

                    // mapping status
                    $status = 'Tersedia';
                    if (stripos($statusExcel, 'pinjam') !== false) $status = 'Dipinjam';
                    elseif (stripos($statusExcel, 'rusak') !== false) $status = 'Rusak';

                    if ($serial_nomor != '') {
                        // cek duplikat serial
                        $check = $conn->prepare("SELECT id_aset FROM tb_aset WHERE serial_nomor = ?");
                        $check->bind_param("s", $serial_nomor);
                        $check->execute();
                        $check->store_result();

                        if ($check->num_rows == 0) {
                            $stmt = $conn->prepare("INSERT INTO tb_aset 
                                (site, nama_barang, merk, tipe_model, serial_nomor, kalibrasi_current, kalibrasi_next, kategori_aset, jumlah_aset, status) 
                                VALUES (?,?,?,?,?,?,?,?,?,?)");

                            $stmt->bind_param("ssssssssss",
                                $site, $nama_barang, $merk, $tipe_model, $serial_nomor,
                                $kalibrasi_current, $kalibrasi_next, $kategori_aset, $jumlah_aset, $status
                            );
                            $stmt->execute();
                        }
                    }
                }
            }
            $zip->close();
        }
    }
}

// balik ke dashboard
header("Location: dashboard.php?success=1");
exit;
?>
