<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class UserPresentExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
    }
}
