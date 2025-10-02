<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query data yang ingin diexport, misalnya dari tabel data_input_kamar_fix
$sql = "SELECT * FROM data_input_kamar_fix";
$result = $conn->query($sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Tulis header kolom
$colIndex = 1;
$rowNumber = 1;
$headers = array();
if ($result->num_rows > 0) {
    $fields = $result->fetch_fields();
    foreach ($fields as $field) {
        // Konversi nomor kolom ke koordinat (misalnya, 1 menjadi "A")
        $cellCoordinate = Coordinate::stringFromColumnIndex($colIndex) . $rowNumber;
        $sheet->setCellValue($cellCoordinate, $field->name);
        $headers[] = $field->name;
        $colIndex++;
    }
}

// Tulis data baris per baris
$rowNumber = 2;
while ($row = $result->fetch_assoc()) {
    $colIndex = 1;
    foreach ($headers as $colName) {
        $cellCoordinate = Coordinate::stringFromColumnIndex($colIndex) . $rowNumber;
        $sheet->setCellValue($cellCoordinate, $row[$colName]);
        $colIndex++;
    }
    $rowNumber++;
}

$conn->close();

// Kirim file Excel ke browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Data Input Kamar.xlsx"');
$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
?>
