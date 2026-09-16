<?php

declare(strict_types=1);

namespace App\Services;

use App\Helper\SpreadSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet as PhpSpreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SpreadsheetExportService
{
    /**
     * @param  array<int, array<int, string|null>>  $rows
     */
    public function download(array $rows, string $filenameBase, string $format, string $sheetTitle): BinaryFileResponse
    {
        $filename = $filenameBase.'_'.now()->format('Y-m-d').'.'.$format;

        if ($format === 'xlsx') {
            return $this->downloadXlsx($rows, $filename, $sheetTitle);
        }

        return $this->downloadCsv($rows, $filename);
    }

    /**
     * @param  array<int, array<int, string|null>>  $rows
     */
    private function downloadXlsx(array $rows, string $filename, string $sheetTitle): BinaryFileResponse
    {
        $spreadsheet = new PhpSpreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(mb_substr($sheetTitle, 0, 31));

        $rowIndex = 1;
        foreach ($rows as $row) {
            $colIndex = 1;
            foreach ($row as $cell) {
                $colLetter = Coordinate::stringFromColumnIndex($colIndex++);
                $sheet->setCellValue("{$colLetter}{$rowIndex}", $cell !== null ? (string) $cell : '');
            }
            $rowIndex++;
        }

        SpreadSheet::setBold($sheet, 1);
        SpreadSheet::setAutoSize($sheet);

        $writer = new Xlsx($spreadsheet);
        $tempPath = tempnam(sys_get_temp_dir(), 'export_').'.xlsx';
        $writer->save($tempPath);

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    /**
     * @param  array<int, array<int, string|null>>  $rows
     */
    private function downloadCsv(array $rows, string $filename): BinaryFileResponse
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'export_').'.csv';
        $handle = fopen($tempPath, 'w');
        fwrite($handle, "\xEF\xBB\xBF");
        foreach ($rows as $row) {
            fputcsv($handle, array_map(fn ($value) => $value !== null ? (string) $value : '', $row), ';');
        }
        fclose($handle);

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ])->deleteFileAfterSend();
    }
}
