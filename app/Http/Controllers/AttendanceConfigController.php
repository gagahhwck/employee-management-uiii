<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceConfigController extends Controller
{
  public function index()
  {
    $response = json_decode(http_request('get', config('api.sipres') . '/setting-present', array_merge(['include' => 'user.mapping_employee_user.employee'], request()->all())));
    return view('content.config.index', compact('response'));
  }

  public function create()
  {
    return view('content.config.create');
  }

  public function edit($id)
  {
    $setting = json_decode(http_request('get', config('api.sipres') . '/setting-present/' . $id, ['include' => 'user.mapping_employee_user.employee']))->data;
    return view('content.config.edit', compact('setting'));
  }

}
