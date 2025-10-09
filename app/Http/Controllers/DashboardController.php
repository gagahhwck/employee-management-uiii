<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index()
  {
    $orgverid = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068/0/1'))->data[0];
    return view('content.dashboard.home', compact('orgverid'));
  }
}
