<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentPositionController extends Controller
{
    public function index()
    {
      return view('content.employment-position.employee-position');
    }

    public function create()
    {
      $data = json_decode(http_request('get', config('api.ema') . '/4c76e10c981326a6fa92231afd15d068/0/1'))->data;
      if (!empty($data) && isset($data[0]->orgverid)) {
        $orgverid = $data[0]->orgverid;
      } else {
        $orgverid = null;
      }
      if ($orgverid) {
        return view('content.employment-position.create-employee-position', compact('orgverid'));
      } else {
        return view('content.employment-position.create-employee-position');
      }
    }

    public function show($userid)
    {
      return view('content.employment-position.employee-position-detail', compact('userid'));
    }

    public function edit($userid)
    {
      return view('content.employment-position.edit-employee-position', compact('userid'));
    }
}
