<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $response = json_decode(http_request('get', '/presents', array_merge(['include' => 'user.mapping_employee_user.employment_status_history,present_status'],$request->all())));
        $employment_status = json_decode(http_request('get', '/employment-work-period-over', array_merge(['include' => 'employee,employment_status'], $request->all())));
        $kgbs = [];
        $employment_status = json_decode(http_request('get', '/employment-work-period-over', array_merge(['include' => 'employee,employment_status'], request()->all())));
        if (hasPermission('ema.setting-gaji-list')) {
          $kgbs = json_decode(http_request('get', '/setting-gaji-will-expired', array_merge(['include' => 'user.mapping_employee_user.employee,pendapatan','get_all' => 'true'], $request->all())));
        }
        return view('content.dashboard.home', compact('response', 'kgbs', 'employment_status'));
    }
}
