<?php

namespace App\Exports;

use App\Models\Present;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;

class UserPresentExport implements FromView, WithCustomValueBinder, ShouldAutoSize
{
    private $tanggal;

    public function __construct($tanggal)
    {
        $this->tanggal = $tanggal;
    }

    public function bindValue(Cell $cell, $value)
    {
        $cell->setValueExplicit($value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        return true;
    }

    public function view(): View
    {
        $response = json_decode(http_request('get', config('api.sipres') . '/presents/excel-users/', request()->all()));
        return view('content.attendance.users-excel', compact('response'));
    }
}
