<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaxConfigurationController extends Controller
{
    public function index()
    {
        $response = json_decode(http_request('get', '/periode-penggajian/'.request('periode_penggajian_id'),array_merge(['include' => 'penggajian.user.mapping_employee_user,penggajian.gaji'],request()->all())))->data;
        return view('content.tax.index', compact('response'));
    }
}
