<?php
require_once "../database/config.php";
require '../vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

ob_start();

$nama_file = "Data-Akademik-" . date('Y-m-d');

$query_matkul = mysqli_query($conn, "SELECT * FROM akademik")or die(mysqli_error($conn));

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Akademik');

// Set header cells
$sheet->setCellValue('A1', 'NO');
$sheet->setCellValue('B1', 'KODE AKADEMIK');
$sheet->setCellValue('C1', 'TAHUN');
$sheet->setCellValue('D1', 'SEMESTER');
$sheet->setCellValue('E1', 'IS ACTIVE');

$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
            'color' => ['rgb' => '808080'],
        ],
    ],
];
$sheet->getStyle('A1:E1')->applyFromArray($styleArray);
$sheet->getStyle('A1:E1')->getFont()->setBold(true);

foreach (array('B', 'C','D','E') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

$no = 1;
$rowNumber = 2;
while ($data = mysqli_fetch_assoc($query_matkul)) {
    $code = $data['kode_akd'];
    $tahun = $data['tahun'];
    $semester = $data['semester'];
    $aktif = ($data['is_active'] == 1) ? 'Aktif' : 'Non-Aktif';

    $sheet->setCellValue("A" . $rowNumber, $no);
    $sheet->setCellValue("B" . $rowNumber, $code);
    $sheet->setCellValue("C" . $rowNumber, $tahun);
    $sheet->setCellValue("D" . $rowNumber, ($semester == 'GL')? 'Ganjil' : 'Genap');
    $sheet->setCellValue("E" . $rowNumber, $aktif);
    $rowNumber++;
    $no++;
}

// Buat file excel
$filename = $nama_file . ".xlsx";
$writer = new Xlsx($spreadsheet);

ob_end_clean(); // Bersihkan output buffer

// Atur header untuk pengunduhan file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
?>