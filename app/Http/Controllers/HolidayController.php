<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HolidayController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    $response = json_decode(http_request('get', config('api.sipres') . '/holidays', request()->all()));
    return view('content.holiday.index', compact('response'));
  }
}
