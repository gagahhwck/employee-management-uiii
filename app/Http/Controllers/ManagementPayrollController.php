<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagementPayrollController extends Controller
{
  public function index()
  {
    $response = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b', request()->all()))->Data;
    return view('content.payroll.index',compact('response'));
  }

  public function run_payroll()
  {
    $response = json_decode(http_request('get', '/periode-penggajian', request()->all()))->data;
    return view('content.payroll.run-payroll', compact('response'));
  }

  public function run_allowance()
  {
    $response = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b', request()->all()))->Data;
    return view('content.payroll.run-allowance',compact('response'));
  }

  public function reports_payroll()
  {
    return view('content.payroll.reports-payroll');
  }

  public function personal_payroll()
  {
    $employee_identify = session('user')->mapping_employee_user->employee->identity_card_number;
    $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employee_identify, request()->all()))->Data[0];
    $rank = json_decode(http_request('get', '/af242c955b79a62d78df57ea84168e42/' . $employee_identify, request()->all()))->data;
    $rank = $rank ? $rank[0] : null;
    return view('content.payroll.personal-payroll', compact('personal','rank'));
  }
}
