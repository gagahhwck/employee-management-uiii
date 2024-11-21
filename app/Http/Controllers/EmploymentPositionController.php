<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentPositionController extends Controller
{
    public function index()
    {
      $response = json_decode(http_request('get', '/1765f47fdeda02f2e2a42b5476b4dd1c', request()->all()));
      return view('content.employment-status.employee-position', compact('response'));
    }

    public function create()
    {
      $orgverid = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068/0/1'))->data;
      $orgverid = isset($orgverid[0]) ? $orgverid[0] : null;
      if ($orgverid) {
        return view('content.employment-status.create-employee-position', compact('orgverid'))->with('success', $orgverid->orgverdesc.'DIGUNAKAN');
      } else {
        return view('content.employment-status.create-employee-position')->with('error', 'SOTK Belum Dibuat');
      }

    }
}
