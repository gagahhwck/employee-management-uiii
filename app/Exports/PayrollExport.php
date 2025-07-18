<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithTitle;

class PayrollExport extends StringValueBinder implements FromView, ShouldAutoSize, WithCustomValueBinder, WithColumnFormatting, WithTitle
{
    public function styles(Worksheet $sheet)
    {
        return [
            // Format kolom D (Balance) sebagai mata uang
            'F' => [
                'numberFormat' => [
                    'formatCode' => NumberFormat::FORMAT_CURRENCY_USD_INTEGER, // Ubah sesuai dengan format mata uang yang diinginkan
                ],
            ],
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_CURRENCY_USD_INTEGER, // Ubah sesuai dengan format mata uang yang diinginkan
        ];
    }

    public function view(): View
    {
        if (request('periode_penggajian_id')) {
          $columns = json_decode(http_request('get', '/tabel-penggajian-matrix', array_merge(['periode_penggajian_id' => request('periode_penggajian_id')])))->data;
          $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'get_all' => 'true', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id'), 'not_null_columns' => 'verified_by']],request()->all())));
          return view('content.payroll.export-excel', compact('columns','response'));
        }
    }

    public function title(): string
    {
      if (request('periode_penggajian_id')) {
        $periode_penggajian = json_decode(http_request('get', '/periode-penggajian/'.request('periode_penggajian_id')))->data;
        return $periode_penggajian->keterangan;
      }
    }
}
