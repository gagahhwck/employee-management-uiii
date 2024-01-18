<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use Illuminate\Support\Facades\DB;

class LogExport implements FromCollection, WithCustomValueBinder, ShouldAutoSize
{
    public function bindValue(Cell $cell, $value)
    {
        $cell->setValueExplicit($value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        return true;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        if (request()->has('search')) {
            $logs = DB::table('activity_log')
                ->select('activity_log.description', 'users.nama', 'users.nrp', 'activity_log.created_at', 'activity_log.updated_at')
                ->join('users', 'users.id', '=', 'activity_log.causer_id')
                ->when(request('created_at'), function ($query) {
                    $query->where('activity_log.created_at', 'LIKE', '%' . request('created_at') . '%');
                })
                ->where('description', 'LIKE', '%' . request('search') . '%')
                ->orWhere('users.nama', 'LIKE', '%' . request('search') . '%')
                ->orderBy('created_at', 'desc');
        } else {
            $logs = DB::table('activity_log')
                ->select('activity_log.*', 'users.nama', 'users.nrp')
                ->join('users', 'users.id', '=', 'activity_log.causer_id')
                ->orderBy('created_at', 'desc');
        }
        return $logs->get()->prepend(['Nama Log', 'Pegawai', 'NRP', 'created At', 'updated At']);
    }
}
