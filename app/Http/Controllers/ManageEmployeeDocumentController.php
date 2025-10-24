<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManageEmployeeDocumentController extends Controller
{
  public function index()
  {
    $response = json_decode(http_request('get', config('api.ema') . '/20764598aa9148dd2e81dff88ab7e247', request()->all()))->Data;
    $orgverid = json_decode(http_request('get', config('api.ema') . '/4c76e10c981326a6fa92231afd15d068/0/1', request()->all()))->data[0]->orgverid;
    return view('content.employee-document.index', compact('response', 'orgverid'));
  }
}
