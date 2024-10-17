<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentTaxController extends Controller
{
    public function index()
    {
      if (request('periode')) {
        $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,from_verify_by', 'filters' => ['not_null_columns' => 'verified_by', 'periode' => request('periode'), 'status' => '3'],'get_all' => 'true'])));
        $reports = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'from_verify_by','filters' => ['not_null_columns' => 'verified_by', 'status' => '4'],'periode' => request('periode')])));
        return view('content.tax.index', compact('response', 'reports'));
      }
      return view('content.tax.index');
    }
}
