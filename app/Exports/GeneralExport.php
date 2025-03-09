<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GeneralExport implements FromArray, WithHeadings
{
    protected $data;
    protected $headings;

    public function __construct(array $data, array $headings)
    {
        $this->data = $data;
        $this->headings = $headings;
    }

    public function array(): array
    {
        return array_map(function ($row) {
            return is_array($row) ? $row : (array) $row; // Ensure row is always an array
        }, $this->data);
    }

    public function headings(): array
    {
        return $this->headings;
    }
}
