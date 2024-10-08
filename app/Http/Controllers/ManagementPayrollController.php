<?php

namespace App\Http\Controllers;

use App\Exports\TaxExport;
use Illuminate\Http\Request;
use App\Exports\PayrollExport;
use Maatwebsite\Excel\Facades\Excel;

class ManagementPayrollController extends Controller
{
  public function setup_payroll()
  {
    $response = json_decode(http_request('get', '/periode-penggajian', array_merge(['include' => 'penggajian,log_generate.failed_log_generates.employee'], request()->all())));
    return view('content.payroll.setup-payroll', compact('response'));
  }

  public function detail_payroll($id)
  {
    $response = json_decode(http_request('get', '/penggajian',array_merge(['include' => 'periode_penggajian,user.mapping_employee_user.employee.employment_status_history,user.mapping_employee_user.employee.position_history.position', 'filters' => ['periode_penggajian_id' => $id]],request()->all())));
    $periode_penggajian = json_decode(http_request('get', '/periode-penggajian/'.$id, array_merge(['include' => 'log_generate.failed_log_generates.employee.position_history.position,log_generate.failed_log_generates.employee.employment_status_history'],request()->all())))->data;
    return view('content.payroll.detail-payroll', compact('response','periode_penggajian'));
  }

  public function run_allowance()
  {
    $response = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b', request()->all()))->Data;
    return view('content.payroll.run-allowance',compact('response'));
  }

  // public function run_payroll()
  // {
  //   if (request('periode_penggajian_id')) {
  //     $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank,from_verify_by', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id')]],request()->all())));
  //     $previews = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'filters' => ['not_null_columns' => 'verified_by', 'periode_penggajian_id' => request('periode_penggajian_id')]],request()->all())));
  //     $taxes = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,from_verify_by', 'filters' => ['not_null_columns' => 'verified_by', 'periode_penggajian_id' => request('periode_penggajian_id'), 'get_all' => 'true']],request()->all())));
  //     $periode = json_decode(http_request('get', '/periode-penggajian/'.request('periode_penggajian_id', 0)))->data;
  //     return view('content.payroll.run-payroll', compact('response', 'previews', 'taxes','periode'));
  //   }
  //   return view('content.payroll.run-payroll');
  // }

  public function run_payroll()
  {
    if (request('periode_penggajian_id')) {
      $validations = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank,from_verify_by', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id')]],request()->all())));
      $previews = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id'), 'not_null_columns' => 'verified_by']])));
      $taxes = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,from_verify_by', 'filters' => ['not_null_columns' => 'verified_by', 'periode_penggajian_id' => request('periode_penggajian_id'), 'get_all' => 'true']],request()->all())));
      $reports = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'verify_by','filters' => ['periode_penggajian_id' => request('periode_penggajian_id')]],request()->all())));
      return view('content.payroll.run-payroll', compact('validations','previews', 'taxes', 'reports'));
    }
    return view('content.payroll.run-payroll');
  }

  public function export_excel()
  {
    return Excel::download(new PayrollExport, 'penggajian '.date('now').'.xlsx');
  }

  public function export_excel_tax()
  {
    return Excel::download(new TaxExport, 'Template Taxes-'.date('now').'.xlsx');
  }

  public function reports_payroll()
  {
    return view('content.payroll.reports-payroll');
  }

  public function personal_payroll()
  {
    $employee_indentity = session('user')->mapping_employee_user->employee->identity_card_number;
    $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employee_indentity))->Data[0];
    $rank = json_decode(http_request('get', '/af242c955b79a62d78df57ea84168e42/'. $employee_indentity))->data;
    $rank = isset($rank[0]) ? $rank[0] : null;
    $reports = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,periode_penggajian', 'filters' => ['user_id' => session('user')->email],'status' => '3', 'periode_penggajian_id' => request('periode_penggajian_id', null)])));
    return view('content.payroll.personal-payroll', compact('personal','rank','reports'));
  }

  public function manage_employee_payroll()
  {
    $response = json_decode(http_request('get', '/setting-gaji', array_merge(['include' => 'user'], request()->all())))->data;
    return view('content.payroll.employees-payroll', compact('response'));
  }

  public function detail_component($id)
  {
    $pendapatan = json_decode(http_request('get', '/gaji', array_merge(['get_all' => 'true', 'include' => 'gaji,tipe_gaji,penggajian', 'filters' => ['penggajian_id' => $id, 'tipe_gaji_id' => 1] ], request()->all())))->data;
    $potongan = json_decode(http_request('get', '/gaji', array_merge(['get_all' => 'true', 'include' => 'gaji', 'filters' => ['penggajian_id' => $id, 'tipe_gaji_id' => 2] ], request()->all())))->data;
    $penggajian = json_decode(http_request('get', '/penggajian/'.$id, array_merge(['include' => 'user,bank_account'], request()->all())))->data;
    return view('content.payroll.detail-component-salary', compact('pendapatan', 'potongan', 'penggajian'));
  }

  public function basic_salary()
  {
    $response = json_decode(http_request('get', '/setting-gaji', array_merge(['include' => 'user,pendapatan,update_by,create_by,approve_by'],request()->all())));
    return view('content.payroll.basic-salary', compact('response'));
  }

  public function manage_component()
  {
    $response = json_decode(http_request('get', '/komponen-gaji/', array_merge(['include' => 'tipe_gaji','sort' => 'order', 'order' => 'asc'],request()->all())));
    return view('content.payroll.component-payroll', compact('response'));
  }

  public function income_reference()
  {
    $response = json_decode(http_request('get', '/pendapatan', array_merge(request()->all())));
    return view('content.payroll.income-reference', compact('response'));
  }
}
