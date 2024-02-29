<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonalEmployeeController extends Controller
{
  public function index()
  {
    $data = json_decode(http_request('get', '/profile', request()->all()))->data;
    return view('content.personal-data.index',compact('data'));
  }
}
