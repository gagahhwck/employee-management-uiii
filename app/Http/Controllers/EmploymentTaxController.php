<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentTaxController extends Controller
{
    public function index()
    {
      if (request('periode_penggajian_id')) {
        $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,from_verify_by', 'filters' => ['not_null_columns' => 'verified_by', 'periode_penggajian_id' => request('periode_penggajian_id')],'status' => '5','get_all' => 'true'])));
        $reports = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'from_verify_by,user.mapping_employee_user.employee','filters' => ['not_null_columns' => 'verified_by','periode_penggajian_id' => request('periode_penggajian_id')], 'get_all' => 'true'])));
        return view('content.tax.index', compact('response', 'reports'));
      }
      return view('content.tax.index');
    }

    public function check_tax()
    {
      return view('content.tax.check-tax');
    }
}
