<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ReportExport;
use App\Exports\PresentExport;
use App\Exports\ReportYearlyExport;
use App\Exports\UserPresentExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
      $response = json_decode(http_request('get', config('api.sipres') . '/presents', $request->all()));
      return view('content.attendance.index', compact('response'));
    }

    public function reports_daily(Request $request)
    {
      $response = json_decode(http_request('get', config('api.sipres') . '/presents/reports' , $request->all()));
      return view('content.attendance.reports', compact('response'));
    }

    public function reports_excel(Request $request)
    {
      return Excel::download(new ReportExport, 'kehadiran-' . $request->date_start . ' - ' . $request->date_end . '.xlsx');
    }

    public function reports_yearly(Request $request)
    {
      $response = json_decode(http_request('get', config('api.sipres') . '/yearly-reports-presents' , $request->all()));
      return view('content.attendance.yearly-reports', compact('response'));
    }

    public function reports_excel_yearly(Request $request)
    {
      return Excel::download(new ReportYearlyExport, 'kehadiran-' . request('year',date('Y')) .'.xlsx');
    }

    public function show(Request $request)
    {
        $response = json_decode(http_request('get', config('api.sipres') . '/presents/show', $request->all()));
        return view('content.attendance.show', compact('response'));
    }

    public function employee_present(Request $request)
    {
      $response = json_decode(http_request('get', config('api.sipres') . '/presents', array_merge(['include' => 'user.mapping_employee_user.employment_status_history,present_status'],$request->all())));
      return view('content.attendance.employee-present', compact('response'));
    }

    public function user($id)
    {
        $data = json_decode(http_request('get', config('api.sipres') . '/presents/user/'. $id, request()->all()));
        return view('content.attendance.detail', compact('data'));
    }

    public function excelUser(Request $request, $username)
    {
        $response = json_decode(http_request('get', config('api.sipres') . '/presents/excel-user/'. $username, $request->all()));
        return Excel::download(new PresentExport($response->data, request('month', date('Y-m'))), 'kehadiran-' . $response->data->user->username . '-' . request('month', date('Y-m')) . '.xlsx');
    }

    public function excelUsers(Request $request)
    {
        return Excel::download(new UserPresentExport($request->date), 'kehadiran-' . $request->date . '.xlsx');
    }
}
