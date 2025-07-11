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

  public function create_payroll()
  {
    return view('content.payroll.create-payroll');
  }

  public function edit_payroll($id)
  {
    $data = json_decode(http_request('get', '/periode-penggajian/'.$id,array_merge(['include' => 'penggajian.user.mapping_employee_user.employee'],request()->all())))->data;
    return view('content.payroll.edit-payroll', compact('data'));
  }

  public function detail_payroll($id)
  {
    $response = json_decode(http_request('get', '/penggajian',array_merge(['include' => 'verify_by,create_by,update_by,periode_penggajian,gaji,user.mapping_employee_user.employee.employment_status_history,user.mapping_employee_user.employee.position_history.position', 'filters' => ['periode_penggajian_id' => $id]],request()->all())));
    $periode_penggajian = json_decode(http_request('get', '/periode-penggajian/'.$id, array_merge(['include' => 'log_generate.failed_log_generates.employee.position_history.position,log_generate.failed_log_generates.employee.employment_status_history'],request()->all())))->data;
    $empApprove = array_filter($response->data, function($item) {
      return $item->status == 1;
    });
    $payroll_approve = count($empApprove);
    $periode_emp = count($response->data);
    return view('content.payroll.detail-payroll', compact('response','periode_penggajian','payroll_approve','periode_emp'));
  }

  public function detail_component($id)
  {
    $pendapatan = json_decode(http_request('get', '/gaji', array_merge(['get_all' => 'true', 'include' => 'gaji,tipe_gaji,penggajian', 'filters' => ['penggajian_id' => $id, 'tipe_gaji_id' => 1] ], request()->all())))->data;
    $potongan = json_decode(http_request('get', '/gaji', array_merge(['get_all' => 'true', 'include' => 'gaji,tipe_gaji,penggajian', 'filters' => ['penggajian_id' => $id, 'tipe_gaji_id' => 2] ], request()->all())))->data;
    $penggajian = json_decode(http_request('get', '/penggajian/'.$id, array_merge(['include' => 'user,bank_account'], request()->all())))->data;
    return view('content.payroll.detail-component-salary', compact('pendapatan', 'potongan', 'penggajian'));
  }

  public function run_payroll()
  {
    if (request('periode_penggajian_id')) {
      $penggajian_report = json_decode(http_request('get', '/penggajian-report',array_merge(['include' => 'periode_penggajian,gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id'), 'not_null_columns' => 'verified_by', 'status' => '1']], request()->all())));
      $validations = json_decode(http_request('get', '/penggajian',array_merge(['include' => 'periode_penggajian,gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id'), 'not_null_columns' => 'verified_by', 'status' => '1']], request()->all())));
      $approves = array_filter($validations->data, function($item) {
        return $item->status == 2;
      });
      $empValidate = count($validations->data);
      $approveCount = count($approves);
      $previews = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'periode_penggajian,gaji,user.mapping_employee_user.employee.position_history.position,user.mapping_employee_user.employee.employment_rank_function_history.employment_rank', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id'), 'not_null_columns' => 'verified_by', 'status' => '2']],request()->all())));
      return view('content.payroll.run-payroll', compact('validations', 'penggajian_report', 'empValidate','previews','approveCount'));
    }
    return view('content.payroll.run-payroll');
  }

  public function export_excel($id)
  {
    $periode = json_decode(http_request('get', '/periode-penggajian/'.$id))->data;
    return Excel::download(new PayrollExport, $periode->keterangan .'.xlsx');
  }

  public function reports()
  {
    $response = json_decode(http_request('get', '/periode-penggajian', array_merge(['include' => 'penggajian.gaji,log_generate.failed_log_generates.employee'], request()->all())));
    return view('content.payroll.reports', compact('response'));
  }

  public function report_detail($id)
  {
    $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'periode_penggajian,gaji','filters' => ['periode_penggajian_id' => $id], 'get_all' => 'true'],request()->all())));
    return view('content.payroll.detail-report', compact('response'));
  }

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
