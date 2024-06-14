<?php

namespace App\Http\Controllers;

use App\Exports\PayrollExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ManagementPayrollController extends Controller
{
  public function setup_payroll()
  {
    $response = json_decode(http_request('get', '/periode-penggajian', array_merge(['include' => 'penggajian'], request()->all())));
    return view('content.payroll.setup-payroll', compact('response'));
  }

  public function run_allowance()
  {
    $response = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b', request()->all()))->Data;
    return view('content.payroll.run-allowance',compact('response'));
  }

  public function run_payroll()
  {
    if (request('periode_penggajian_id')) {
      $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id')]],request()->all())));
      $komponen_gaji = json_decode(http_request('get', '/komponen-gaji?sort=order&order=asc', request()->all()))->data;
      return view('content.payroll.run-payroll', compact('response','komponen_gaji'));
    }
    return view('content.payroll.run-payroll');
  }

  public function export_excel()
  {
    return Excel::download(new PayrollExport, 'penggajian.xlsx');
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

  public function detail_payroll()
  {
    $data = json_decode(http_request('get', '/periode-penggajian',array_merge(['include' => 'penggajian'],request()->all())))->data[0];
    return view('content.payroll.detail-payroll', compact('data'));
  }

  public function manage_employee_payroll()
  {
    $response = json_decode(http_request('get', '/setting-gaji', array_merge(['include' => 'user'], request()->all())))->data;
    return view('content.payroll.employees-payroll', compact('response'));
  }

  public function detail_component($id)
  {
    $pendapatan = json_decode(http_request('get', '/gaji/', array_merge(['include' => 'gaji', 'filters' => ['penggajian_id' => $id, 'tipe_gaji_id' => 1] , request()->all()])))->data;
    $potongan = json_decode(http_request('get', '/gaji/', array_merge(['include' => 'gaji', 'filters' => ['penggajian_id' => $id, 'tipe_gaji_id' => 2] , request()->all()])))->data;
    $penggajian = json_decode(http_request('get', '/penggajian/'.$id, array_merge(['include' => 'user,bank_account', request()->all()])))->data;
    dd($penggajian, $pendapatan, $potongan);
    return view('content.payroll.detail-component-salary', compact('pendapatan', 'potongan', 'penggajian'));
  }

  public function manage_component()
  {
    $response = json_decode(http_request('get', '/komponen-gaji/', array_merge(['include' => 'tipe_gaji', request()->all()])))->data;
    return view('content.payroll.component-payroll', compact('response'));
  }

  public function export()
  {
    return Excel::download(new UrlApplicationExport, 'urls.csv');
  }
}
