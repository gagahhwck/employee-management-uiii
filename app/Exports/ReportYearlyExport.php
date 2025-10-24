<?php

namespace App\Exports;

use App\Models\Present;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;

class ReportYearlyExport implements FromView, WithCustomValueBinder, ShouldAutoSize
{
    public function bindValue(Cell $cell, $value)
    {
        $cell->setValueExplicit($value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        return true;
    }

    public function view(): View
    {
      $response = json_decode(http_request('get', config('api.sipres') . '/yearly-reports-presents', array_merge(['get_all' => 'true'], request()->all())));
        return view('content.attendance.report-yearly', compact('response'));
    }
}
