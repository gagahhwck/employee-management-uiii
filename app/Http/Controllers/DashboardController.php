<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
      if (hasRole('Admin OKH')) {
        $response = json_decode(http_request('get', '/presents', array_merge(['include' => 'user.mapping_employee_user.employment_status_history,present_status'],$request->all())));
        return view('content.dashboard.index', compact('response'));
      }
      return view('content.dashboard.home');
    }
}
