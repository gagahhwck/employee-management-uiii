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
    protected $periodeId;

    public function __construct($periodeId = null)
    {
        $this->periodeId = $periodeId;
    }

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
        $id = $this->periodeId;

        $columns = json_decode(http_request('get', config('api.payroll') . '/tabel-penggajian-matrix', ['periode_penggajian_id' => $id]))->data;
        $response = json_decode(http_request('get', config('api.payroll') . '/penggajian', array_merge(['include' => 'gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'get_all' => 'true', 'filters' => ['periode_penggajian_id' => $id]],request()->all())));
        return view('content.payroll.export-excel', compact('columns','response'));
    }

    public function title(): string
    {
      $periode = json_decode(http_request('get', config('api.payroll') . '/periode-penggajian/'.$this->periodeId))->data;
      return $periode->keterangan ?? 'Payroll';
    }
}
