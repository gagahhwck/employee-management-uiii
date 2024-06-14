<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class PayrollExport extends StringValueBinder implements FromView, ShouldAutoSize, WithCustomValueBinder
{
    public function view(): View
    {
        if (request('periode_penggajian_id')) {
          $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'get_all' => true, 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id')]],request()->all())));
          $komponen_gaji = json_decode(http_request('get', '/komponen-gaji?sort=order&order=asc', request()->all()))->data;
          return view('content.payroll.export-excel', compact('response','komponen_gaji'));
        }
    }
}
