<?php

namespace App\Http\Controllers;

use App\Exports\PayrollExport;
use Maatwebsite\Excel\Facades\Excel;

class ManagementPayrollController extends Controller
{
  public function setup_payroll()
  {
    $response = json_decode(http_request('get', config('api.payroll') . '/periode-penggajian', array_merge(['include' => 'penggajian,log_generate.failed_log_generates.employee', 'sort' => 'id', 'order' => 'desc'], request()->all())));
    return view('content.payroll.setup-payroll', compact('response'));
  }

  public function create_payroll()
  {
    return view('content.payroll.create-payroll');
  }

  public function detail_payroll($id)
  {
    $periode_penggajian = json_decode(http_request('get', config('api.payroll') . '/periode-penggajian/'.$id, array_merge(['include' => 'history_declines.create_by.mapping_employee_user.employee,log_generate.failed_log_generates.employee.position_history.position,log_generate.failed_log_generates.employee.employment_status_history'],request()->all())))->data;
    return view('content.payroll.detail-payroll', compact('periode_penggajian'));
  }

  public function verify_payroll()
  {
      return view('content.payroll.verify-payroll');
  }

  public function export_excel($id)
  {
    $periode = json_decode(http_request('get', config('api.payroll') . '/periode-penggajian/'.$id))->data;
    return Excel::download(new PayrollExport($id), $periode->keterangan .'.xlsx');
  }

  public function reports()
  {
    $response = json_decode(http_request('get', config('api.payroll') . '/periode-penggajian', array_merge(['include' => 'penggajian.gaji,log_generate.failed_log_generates.employee'], request()->all())));
    return view('content.payroll.reports', compact('response'));
  }

  public function report_detail($id)
  {
    return $this->detail_payroll($id);
  }

  public function personal_payroll()
  {
    $data = session('user')->mapping_employee_user->employee;
    $identity_number = $data->identity_card_number;
    return view('content.payroll.personal-payroll', compact('identity_number'));
  }

  public function manage_employee_payroll()
  {
    $response = json_decode(http_request('get', config('api.payroll') . '/setting-gaji', array_merge(['include' => 'user'], request()->all())))->data;
    return view('content.payroll.employees-payroll', compact('response'));
  }

  public function salary_increase()
  {
    $response = json_decode(http_request('get', config('api.payroll') . '/setting-gaji', array_merge(['include' => 'user.mapping_employee_user.employee.position_history.position,pendapatan,update_by,create_by,approve_by'],request()->all())));
    // dd($response);
    return view('content.payroll.increase-salary');
  }

  public function manage_component()
  {
    $response = json_decode(http_request('get', config('api.payroll') . '/komponen-gaji/', array_merge(['include' => 'tipe_gaji,sub_komponen_gaji,mapping_komponen_pegawai.employee','sort' => 'order', 'order' => 'asc'],request()->all())));
    $total_component = count($response->data);
    return view('content.payroll.component-payroll', compact('response', 'total_component'));
  }

  public function income_reference()
  {
    $response = json_decode(http_request('get', config('api.payroll') . '/pendapatan',request()->all()));
    return view('content.payroll.income-reference', compact('response'));
  }
}
