<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index()
  {
    $response = json_decode(http_request('get', config('api.ema') . '/4c76e10c981326a6fa92231afd15d068/0/1'));
    $orgverid = isset($response->data[0]) ? $response->data[0] : null;
    return view('content.dashboard.home', compact('orgverid'));
  }
}
