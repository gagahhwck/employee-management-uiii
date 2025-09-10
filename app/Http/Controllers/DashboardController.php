<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index(Request $request)
  {
    $default = (object) [
      'succes' => false,
      'data' => [],
      'message' => ''
    ];
    $response = $default;
    if (hasPermission('sipres.present.list')) {
      $response = json_decode(http_request('get', '/presents', array_merge(['include' => 'user.mapping_employee_user.employment_status_history,present_status'], $request->all())));
    }
    $employment_status = $default;
    if (hasPermission('ema.employment-work-period.over')) {
      $employment_status = json_decode(http_request('get', '/employment-work-period-over', array_merge(['include' => 'employee,employment_status'], $request->all())));
    }
    $kgbs = $default;
    if (hasPermission('payroll.setting-gaji.will-expired')) {
      $kgbs = json_decode(http_request('get', '/setting-gaji-will-expired', array_merge(['include' => 'user.mapping_employee_user.employee,pendapatan', 'get_all' => 'true'], $request->all())));
    }
    $employees = json_decode(http_request('get', '/employees',array_merge(['include' => 'employment_status_history.employment_status,position_history.position', 'active_status' => 'true'],request()->all())));
    return view('content.dashboard.home', compact('response', 'employment_status', 'kgbs', 'employees'));
  }
}
