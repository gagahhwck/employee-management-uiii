<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RequestEmailController extends Controller
{
  public function index(Request $request)
  {
    $response = json_decode(http_request('get', config('api.gw') . '/users', array_merge($request->all(), ['include' => 'mapping_employee_user.employee.position_history.position.work_location', 'get_all' => 'true'])));
    return view('content.ticketing.index', compact('response'));
  }
}
