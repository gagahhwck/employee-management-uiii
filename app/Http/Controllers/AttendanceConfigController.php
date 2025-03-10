<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceConfigController extends Controller
{
  public function index()
  {
    $settings = json_decode(http_request('get', '/setting-present', array_merge(['include' => 'user.mapping_employee_user.employee'], request()->all())))->data;
    return view('content.config.index', compact('settings'));
  }

  public function create()
  {
    return view('content.config.create');
  }

  public function edit($id)
  {
    $setting = json_decode(http_request('get', '/setting-present/' . $id, ['include' => 'user.mapping_employee_user.employee']))->data;
    return view('content.config.edit', compact('setting'));
  }

}
