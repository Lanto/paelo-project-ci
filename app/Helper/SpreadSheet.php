<?php 

namespace App\Helper;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class SpreadSheet 
{
    /**
     * setBold
     */
    public static function setBold($sheet, $line=1)
    {
        $highestColumn = $sheet->getHighestColumn();
        $range = "A$line:" . $highestColumn . "$line";
        $sheet->getStyle($range)->getFont()->setBold(true);
        return $sheet;
    }

    /**
     * setAutoSize
     */
    public static function setAutoSize($sheet)
    {
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
        for ($col = 1; $col <= $highestColumnIndex; $col++) 
        {
            $columnLetter = Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($columnLetter)->setAutoSize(true);
        }
        return $sheet;
    }
}

?>