<?php

require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$targetDirectory = __DIR__ . '/../storage/app/samples';

if (!is_dir($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Attendances');

$validRows = [
    ['employee_id', 'time_in', 'time_out'],
    ['09bbf244-e987-4424-98b9-9ef40b4e8a7f', '2026-05-01 08:00:00', '2026-05-01 17:10:00'],
    ['fe637116-3aa0-4afd-802e-d80e8fdedeca', '2026-05-01 08:12:00', '2026-05-01 17:05:00'],
    ['822f5ee9-ead5-4af0-bca0-8dc7f699ee3b', '2026-05-02 08:03:00', '2026-05-02 17:02:00'],
    ['fb6bdad1-3e74-4801-9e48-e0b1afa62701', '2026-05-02 08:15:00', ''],
];

$previewRows = [
    ['employee_id', 'time_in', 'time_out'],
    ['09bbf244-e987-4424-98b9-9ef40b4e8a7f', '2026-05-01 08:00:00', '2026-05-01 17:10:00'],
    ['fe637116-3aa0-4afd-802e-d80e8fdedeca', '2026-05-01 08:12:00', '2026-05-01 17:05:00'],
    ['00000000-0000-0000-0000-999999999999', '2026-05-03 08:05:00', '2026-05-03 17:00:00'],
    ['09bbf244-e987-4424-98b9-9ef40b4e8a7f', '', '2026-05-03 17:00:00'],
];
writeSheet($spreadsheet->getActiveSheet(), 'Attendances', $validRows);

$previewSheet = $spreadsheet->createSheet();
writeSheet($previewSheet, 'Preview Cases', $previewRows);

$filePath = $targetDirectory . '/attendance_upload_sample.xlsx';
(new Xlsx($spreadsheet))->save($filePath);
$defaultFilePath = $targetDirectory . '/attendance_sample.xlsx';
(new Xlsx($spreadsheet))->save($defaultFilePath);

$previewSpreadsheet = new Spreadsheet();
writeSheet($previewSpreadsheet->getActiveSheet(), 'Preview Cases', $previewRows);
$previewFilePath = $targetDirectory . '/attendance_preview_sample.xlsx';
(new Xlsx($previewSpreadsheet))->save($previewFilePath);

echo $filePath . PHP_EOL;
echo $defaultFilePath . PHP_EOL;
echo $previewFilePath . PHP_EOL;

function writeSheet($sheet, $title, array $rows)
{
    $sheet->setTitle($title);

    foreach ($rows as $rowIndex => $row) {
        $columnIndex = 1;

        foreach ($row as $value) {
            $sheet->setCellValueByColumnAndRow($columnIndex, $rowIndex + 1, $value);
            $columnIndex++;
        }
    }

    $sheet->getStyle('A1:C1')->getFont()->setBold(true);
    $sheet->getColumnDimension('A')->setWidth(18);
    $sheet->getColumnDimension('B')->setWidth(24);
    $sheet->getColumnDimension('C')->setWidth(24);
}
