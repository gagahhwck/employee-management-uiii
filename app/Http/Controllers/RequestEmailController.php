<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RequestEmailController extends Controller
{
  public function index()
  {
    return view('content.ticketing.index');
  }
}
