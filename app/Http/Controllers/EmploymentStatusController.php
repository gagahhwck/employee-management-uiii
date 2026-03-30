<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentStatusController extends Controller
{
    public function index()
    {
      return view('content.employment-status.data-status');
    }

    public function manage_status()
    {
      return view('content.employment-status.kelola-status');
    }

    public function detail_status($employeeidentitynumber)
    {
      return view('content.employment-status.detail-status', compact('employeeidentitynumber'));
    }

    public function approval_history()
    {
      $sotk = json_decode(http_request('get', config('api.ema') . '/4c76e10c981326a6fa92231afd15d068/0/1', request()->all()))->data[0];
      if ($sotk != null) {
        $sotk_id = $sotk->orgverid;
        return view('content.employment-status.approval-status', compact('sotk_id'));
      }
      return view('content.employment-status.approval-status');
    }

    public function employee_status()
    {
      $employeeidentitynumber = session('user')->mapping_employee_user->employee->identity_card_number;
      $personal = json_decode(http_request('get', config('api.ema') . '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employeeidentitynumber, request()->all()))->Data[0];
      return view('content.employment-status.personal-status', compact('employeeidentitynumber', 'personal'));
    }
}
