<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
      if (hasRole('Admin OKH')) {
        $response = json_decode(http_request('get', '/presents', array_merge(['include' => 'user.mapping_employee_user.employment_status_history'],$request->all())));
        $sallaries = json_decode(http_request('get', '/setting-gaji', array_merge(['include' => 'pendapatan,approve_by,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'filters' => ['tanggal_berlaku_sk_gaji' => Carbon::now()->subDays(45)->format('Y-m-d')], 'get_all' => 'true'])));
        return view('content.dashboard.index', compact('response', 'sallaries'));
      }
      return view('content.dashboard.home');
    }
}
