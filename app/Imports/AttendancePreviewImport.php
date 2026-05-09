<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AttendancePreviewImport implements ToCollection, WithHeadingRow, WithCalculatedFormulas
{
    /**
     * @var \Illuminate\Support\Collection
     */
    public $rows;

    public function collection(Collection $rows)
    {
        $this->rows = $rows;
    }
}
