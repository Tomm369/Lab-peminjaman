<?php
session_start();
require 'vendor/autoload.php'; // Pastikan sudah install PhpSpreadsheet via Composer

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

$host = "localhost";
$user = "root";
$pass = "";
$db   = "asiaap";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$successCount = 0;
$duplicateCount = 0;
$errorCount = 0;
$errors = [];

if (isset($_FILES['file_excel']) && $_FILES['file_excel']['error'] == UPLOAD_ERR_OK) {
    $fileTmp = $_FILES['file_excel']['tmp_name'];
    $fileName = $_FILES['file_excel']['name'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Validasi ekstensi file
    if (!in_array($ext, ['xls', 'xlsx'])) {
        header("Location: dashboard.php?error=invalid_format");
        exit;
    }

    try {
        // Load file Excel menggunakan PhpSpreadsheet
        $spreadsheet = IOFactory::load($fileTmp);
        $worksheet = $spreadsheet->getActiveSheet();
        $highestRow = $worksheet->getHighestRow();

        // Baca header di baris 1 untuk mapping fleksibel
        $headers = [];
        $highestColumn = $worksheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
        
        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $headerValue = strtolower(trim($worksheet->getCell($colLetter . '1')->getValue() ?? ''));
            $headers[$col] = $headerValue;
        }

        // Mapping header ke index kolom
        $colMap = [];
        foreach ($headers as $colIndex => $headerName) {
            // Normalisasi nama header (hilangkan spasi, garis miring, dll)
            $normalized = str_replace(['/', ' '], ['_', '_'], strtolower($headerName));
            $normalized = str_replace(['terakhir', 'berikutnya'], ['current', 'next'], $normalized);
            
            if (strpos($normalized, 'site') !== false) $colMap['site'] = $colIndex;
            if (strpos($normalized, 'nama') !== false && strpos($normalized, 'barang') !== false) $colMap['nama_barang'] = $colIndex;
            if (strpos($normalized, 'merk') !== false || strpos($normalized, 'merek') !== false) $colMap['merk'] = $colIndex;
            if (strpos($normalized, 'tipe') !== false || strpos($normalized, 'model') !== false) $colMap['tipe_model'] = $colIndex;
            if (strpos($normalized, 'serial') !== false) $colMap['serial_nomor'] = $colIndex;
            if (strpos($normalized, 'kalibrasi') !== false && strpos($normalized, 'current') !== false) $colMap['kalibrasi_current'] = $colIndex;
            if (strpos($normalized, 'kalibrasi') !== false && strpos($normalized, 'next') !== false) $colMap['kalibrasi_next'] = $colIndex;
            if (strpos($normalized, 'kategori') !== false) $colMap['kategori_aset'] = $colIndex;
            if (strpos($normalized, 'jumlah') !== false) $colMap['jumlah_aset'] = $colIndex;
            if (strpos($normalized, 'status') !== false) $colMap['status'] = $colIndex;
        }

        // Loop mulai dari baris 2 (skip header)
        for ($row = 2; $row <= $highestRow; $row++) {
            $site = trim($worksheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['site'] ?? 1) . $row)->getValue() ?? '');
            $nama_barang = trim($worksheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['nama_barang'] ?? 2) . $row)->getValue() ?? '');
            $merk = trim($worksheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['merk'] ?? 3) . $row)->getValue() ?? '');
            $tipe_model = trim($worksheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['tipe_model'] ?? 4) . $row)->getValue() ?? '');
            $serial_nomor = trim($worksheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['serial_nomor'] ?? 5) . $row)->getValue() ?? '');
            
            // Handle tanggal Excel
            $kalibrasi_current = null;
            $kalibrasi_next = null;
            
            if (isset($colMap['kalibrasi_current'])) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['kalibrasi_current']);
                $currentDateValue = $worksheet->getCell($colLetter . $row)->getValue();
                if (!empty($currentDateValue)) {
                    if (Date::isDateTime($worksheet->getCell($colLetter . $row))) {
                        $kalibrasi_current = Date::excelToDateTimeObject($currentDateValue)->format('Y-m-d');
                    } else {
                        $timestamp = strtotime($currentDateValue);
                        if ($timestamp) {
                            $kalibrasi_current = date('Y-m-d', $timestamp);
                        }
                    }
                }
            }
            
            if (isset($colMap['kalibrasi_next'])) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['kalibrasi_next']);
                $nextDateValue = $worksheet->getCell($colLetter . $row)->getValue();
                if (!empty($nextDateValue)) {
                    if (Date::isDateTime($worksheet->getCell($colLetter . $row))) {
                        $kalibrasi_next = Date::excelToDateTimeObject($nextDateValue)->format('Y-m-d');
                    } else {
                        $timestamp = strtotime($nextDateValue);
                        if ($timestamp) {
                            $kalibrasi_next = date('Y-m-d', $timestamp);
                        }
                    }
                }
            }
            
            $kategori_aset = trim($worksheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['kategori_aset'] ?? 8) . $row)->getValue() ?? 'Toolbox');
            $jumlah_aset = trim($worksheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['jumlah_aset'] ?? 9) . $row)->getValue() ?? '1');
            $statusExcel = trim($worksheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['status'] ?? 10) . $row)->getValue() ?? 'Tersedia');
            $statusColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colMap['status'] ?? 10);
            $statusExcel = trim($worksheet->getCell($statusColLetter . $row)->getValue() ?? 'Tersedia');

            // Skip baris kosong (minimal harus ada nama_barang)
            if (empty($nama_barang)) {
                continue;
            }

            // Mapping status
            $status = 'Tersedia';
            if (stripos($statusExcel, 'pinjam') !== false) {
                $status = 'Dipinjam';
            } elseif (stripos($statusExcel, 'rusak') !== false) {
                $status = 'Rusak';
            }

            // Cek duplikat berdasarkan serial_nomor (jika ada)
            if (!empty($serial_nomor)) {
                $check = $conn->prepare("SELECT id_aset FROM tb_aset WHERE serial_nomor = ?");
                $check->bind_param("s", $serial_nomor);
                $check->execute();
                $check->store_result();

                if ($check->num_rows > 0) {
                    $duplicateCount++;
                    $errors[] = "Baris $row: Serial nomor '$serial_nomor' sudah ada";
                    $check->close();
                    continue;
                }
                $check->close();
            }

            // Insert data baru (menambah ke tabel yang sudah ada, tidak menghapus)
            $stmt = $conn->prepare("INSERT INTO tb_aset 
                (site, nama_barang, merk, tipe_model, serial_nomor, kalibrasi_current, kalibrasi_next, 
                kategori_aset, jumlah_aset, status, satuan_aset) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'unit')");

            if (!$stmt) {
                $errors[] = "Baris $row: Error prepare statement - " . $conn->error;
                $errorCount++;
                continue;
            }

            $stmt->bind_param("ssssssssss",
                $site, $nama_barang, $merk, $tipe_model, $serial_nomor,
                $kalibrasi_current, $kalibrasi_next, $kategori_aset, $jumlah_aset, $status
            );

            if ($stmt->execute()) {
                $successCount++;
            } else {
                $errorCount++;
                $errors[] = "Baris $row: " . $stmt->error;
            }
            $stmt->close();
        }

        // Redirect dengan status
        $message = "$successCount data berhasil diimport";
        if ($duplicateCount > 0) {
            $message .= ", $duplicateCount duplikat dilewati";
        }
        if ($errorCount > 0) {
            $message .= ", $errorCount error";
        }

        $_SESSION['upload_message'] = $message;
        $_SESSION['upload_errors'] = $errors;
        
        header("Location: dashboard.php?upload=success");
        exit;

    } catch (Exception $e) {
        header("Location: dashboard.php?error=" . urlencode($e->getMessage()));
        exit;
    }

} else {
    $uploadError = $_FILES['file_excel']['error'] ?? 'no_file';
    header("Location: dashboard.php?error=upload_failed&code=$uploadError");
    exit;
}

$conn->close();
?>