<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\PayrollExport;
use Maatwebsite\Excel\Facades\Excel;

class ManagementPayrollController extends Controller
{
  public function setup_payroll()
  {
    $response = json_decode(http_request('get', '/periode-penggajian', array_merge(['include' => 'penggajian,log_generate.failed_log_generates.employee', 'sort' => 'id', 'order' => 'desc'], request()->all())));
    return view('content.payroll.setup-payroll', compact('response'));
  }

  public function create_payroll()
  {
    return view('content.payroll.create-payroll');
  }

  public function detail_payroll($id)
  {
    $periode_penggajian = json_decode(http_request('get', '/periode-penggajian/'.$id, array_merge(['include' => 'history_declines.create_by.mapping_employee_user.employee,log_generate.failed_log_generates.employee.position_history.position,log_generate.failed_log_generates.employee.employment_status_history'],request()->all())))->data;
    return view('content.payroll.detail-payroll', compact('periode_penggajian'));
  }

  public function verify_payroll()
  {
      return view('content.payroll.verify-payroll');
  }

  public function export_excel($id)
  {
    $periode = json_decode(http_request('get', '/periode-penggajian/'.$id))->data;
    return Excel::download(new PayrollExport($id), $periode->keterangan .'.xlsx');
  }

  public function reports()
  {
    $response = json_decode(http_request('get', '/periode-penggajian', array_merge(['include' => 'penggajian.gaji,log_generate.failed_log_generates.employee'], request()->all())));
    return view('content.payroll.reports', compact('response'));
  }

  // public function report_detail($id)
  // {
  //   $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'periode_penggajian,gaji','filters' => ['periode_penggajian_id' => $id], 'get_all' => 'true'],request()->all())));
  //   return view('content.payroll.detail-report', compact('response'));
  // }

  public function personal_payroll()
  {
    $data = session('user');
    $identity_number = $data->mapping_employee_user->employee->identity_card_number;
    $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$identity_number, request()->all()))->Data[0];
    $rank = json_decode(http_request('get', '/af242c955b79a62d78df57ea84168e42/'. $identity_number, request()->all()))->data;
    $rank = isset($rank[0]) ? $rank[0] : null;
    $reports = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji,periode_penggajian', 'status' => '6', 'filters' => ['user_id' => session('user')->email, 'periode_penggajian_id' => request('periode_penggajian_id', null)], 'sort' => 'periode_penggajian_id', 'order' => 'asc'],request()->all())));
    return view('content.payroll.personal-payroll', compact('personal','rank','reports'));
  }

  public function manage_employee_payroll()
  {
    $response = json_decode(http_request('get', '/setting-gaji', array_merge(['include' => 'user'], request()->all())))->data;
    return view('content.payroll.employees-payroll', compact('response'));
  }

  public function salary_increase()
  {
    $response = json_decode(http_request('get', '/setting-gaji', array_merge(['include' => 'user,pendapatan,update_by,create_by,approve_by'],request()->all())));
    return view('content.payroll.increase-salary', compact('response'));
  }

  public function manage_component()
  {
    $response = json_decode(http_request('get', '/komponen-gaji/', array_merge(['include' => 'tipe_gaji,sub_komponen_gaji,mapping_komponen_pegawai.employee','sort' => 'order', 'order' => 'asc'],request()->all())));
    $total_component = count($response->data);
    return view('content.payroll.component-payroll', compact('response', 'total_component'));
  }

  public function income_reference()
  {
    $response = json_decode(http_request('get', '/pendapatan',request()->all()));
    return view('content.payroll.income-reference', compact('response'));
  }
}
