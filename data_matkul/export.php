<?php
require_once "../database/config.php";
require '../vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

ob_start();

$nama_file = "Data-Matkul-" . date('Y-m-d');

$query_matkul = mysqli_query($conn, "SELECT * FROM matkul")or die(mysqli_error($conn));

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Mapel');

// Set header cells
$sheet->setCellValue('A1', 'NO');
$sheet->setCellValue('B1', 'Kode MATKUL');
$sheet->setCellValue('C1', 'NAMA MATKUL');
$sheet->setCellValue('D1', 'JUMLAH SKS');
$sheet->setCellValue('E1', 'JUMLAH CPMK');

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
    $code = $data['kode_matkul'];
    $nama = $data['nama_matkul'];
    $sks = $data['jml_sks'];
    $cpmk = $data['jml_cpmk'];

    $sheet->setCellValue("A" . $rowNumber, $no);
    $sheet->setCellValue("B" . $rowNumber, $code);
    $sheet->setCellValue("C" . $rowNumber, $nama);
    $sheet->setCellValue("D" . $rowNumber, $sks);
    $sheet->setCellValue("E" . $rowNumber, $cpmk);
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