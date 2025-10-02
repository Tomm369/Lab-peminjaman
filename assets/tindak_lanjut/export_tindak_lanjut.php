<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

$conn = new mysqli("localhost", "root", "", "ebgr");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM tabel_tindak_lanjut";
$result = $conn->query($sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Tuliskan header kolom
$colIndex = 1;
$rowIndex = 1;
$headers = array();
if ($result->num_rows > 0) {
    $fields = $result->fetch_fields();
    foreach ($fields as $field) {
        $cellCoordinate = Coordinate::stringFromColumnIndex($colIndex) . $rowIndex;
        $sheet->setCellValue($cellCoordinate, $field->name);
        $headers[] = $field->name;
        $colIndex++;
    }
}

// Tuliskan data baris per baris
$rowIndex = 2;
while ($row = $result->fetch_assoc()) {
    $colIndex = 1;
    foreach ($headers as $colName) {
        $cellCoordinate = Coordinate::stringFromColumnIndex($colIndex) . $rowIndex;
        $sheet->setCellValue($cellCoordinate, $row[$colName]);
        $colIndex++;
    }
    $rowIndex++;
}

$conn->close();

// Atur header untuk mengunduh file Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="rencana_realisasi_tindak_lanjut.xlsx"');
$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
?>
