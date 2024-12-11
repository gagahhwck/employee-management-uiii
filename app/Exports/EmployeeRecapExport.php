<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use Maatwebsite\Excel\Concerns\FromView;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;

class EmployeeRecapExport extends \PhpOffice\PhpSpreadsheet\Cell\StringValueBinder implements FromView, WithCustomValueBinder, WithStyles
{
    protected $employees;
    protected $sortColumn;
    protected $sortDirection;

    public function __construct($employees, $sortColumn = 'id', $sortDirection = 'asc')
    {
        $this->employees = $employees;
        $this->sortColumn = $sortColumn;
        $this->sortDirection = $sortDirection;
    }

    public function view(): View
    {
      $sortedEmployees = collect($this->employees)->sortBy([
        [$this->sortColumn, $this->sortDirection]
      ]);

      return view('content.employees.export-excel', [
        'employees' => $sortedEmployees ]);
    }

    public function bindValue(Cell $cell, $value)
    {
        // Cek apakah value adalah string, jika iya set sebagai string.
        if (is_numeric($value)) {
            $cell->setValueExplicit((string)$value, DataType::TYPE_STRING);
            return true;
        }
        // Jalankan default binder
        return parent::bindValue($cell, $value);
    }

    public function styles(Worksheet $sheet) {
      foreach (range('A', 'H') as $columnID) {
        $sheet->getColumnDimension($columnID)->setAutoSize(true);
      }
    }
}

