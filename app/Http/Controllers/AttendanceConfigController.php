<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceConfigController extends Controller
{
  public function index()
    {
      $setting = setting();
      return view('content.config.index', compact('setting'));
    }
}
