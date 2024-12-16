<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ReportExport;
use App\Exports\PresentExport;
use App\Exports\UserPresentExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
      $response = json_decode(http_request('get', '/presents', $request->all()));
      return view('content.attendance.index', compact('response'));
    }

    public function reports(Request $request)
    {
      $response = json_decode(http_request('get', '/presents/reports' , $request->all()));
      return view('content.attendance.reports', compact('response'));
    }

    public function reports_excel(Request $request)
    {
        return Excel::download(new ReportExport, 'kehadiran-' . $request->date_start . ' - ' . $request->date_end . '.xlsx');
    }

    public function show(Request $request)
    {
        $response = json_decode(http_request('get','/presents/show', $request->all()));
        return view('content.attendance.show', compact('response'));
    }

    public function employee_present(Request $request)
    {
      $response = json_decode(http_request('get', '/presents', array_merge(['include' => 'user.mapping_employee_user.employment_status_history'],$request->all())));
      return view('content.attendance.employee-present', compact('response'));
    }

    public function user($id)
    {
        $response = json_decode(http_request('get', '/presents/user/'. $id, request()->all()));
        dd($response);
        return view('content.attendance.detail', compact('response'));
    }

    public function excelUser(Request $request, $id)
    {
        $response = json_decode(http_request('get', '/presents/'. $id .'/excel-user/', $request->all()));
        return Excel::download(new PresentExport($response->data, request('month', date('Y-m'))), 'kehadiran-' . $response->data->user->username . '-' . request('month', date('Y-m')) . '.xlsx');
    }

    public function excelUsers(Request $request)
    {
        return Excel::download(new UserPresentExport($request->date), 'kehadiran-' . $request->date . '.xlsx');
    }

    public function problem(Request $request)
    {
      $response = json_decode(http_request('get', '/absents/problem', array_merge(['include' => 'present_status,user.mapping_employee_user.employee.employment_status_history', 'attributes' => 'status_display'],$request->all())));
        return view('content.check-in.problem.index', compact('response'));
    }

    public function approval_attendance(Request $request)
    {
      $response = json_decode(http_request('get', '/absents-approval', array_merge(['include' => 'absent.user.mapping_employee_user.employee.employment_status_history,absent.present_status,absent.detail_present_status', 'user_id' => session("user")->username, 'flag' => 1, 'attributes' => 'status_display'],$request->all())));
      return view('content.attendance.application', compact('response'));
    }
}
