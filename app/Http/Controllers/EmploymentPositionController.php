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
      return view('content.employment-status.create-employee-position');
    }
}
