<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DischargeManagementController extends Controller
{
    public function index()
    {
      $response = json_decode(http_request('get', '/797a13a2e4c1d77b274d532f6b14a14c', request()->all()));
      return view('content.discharge.index', compact('response'));
    }

    public function history()
    {

    }
}
