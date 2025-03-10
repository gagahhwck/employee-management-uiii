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
}
