<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManageEmployeeDocumentController extends Controller
{
  public function index()
  {
    $response = json_decode(http_request('get', '/20764598aa9148dd2e81dff88ab7e247/0/0/0/0/null/0/0/0/0/0', request()->all()))->Data;
    return view('content.employee-document.index', compact('response'));
  }
}
