<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ReportExport;
use App\Exports\PresentExport;
use App\Exports\UsersPresentExport;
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
        $response = http_request('get', '/presents/reports', array_merge(['include' => 'presents,mapping_employee_user.employee.position_history.position'], $request->all()))->json();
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

    public function user($id)
    {
        $response = json_decode(http_request('get', '/presents/user/'. $id, request()->all()));
        return view('content.attendance.user', compact('response'));
    }

    public function excelUser(Request $request, $id)
    {
        $response = json_decode(http_request('get', '/presents/'. $id .'/excel-user/', $request->all()));
        return Excel::download(new PresentExport($response->data, request('month', date('Y-m'))), 'kehadiran-' . $response->data->user->username . '-' . request('month', date('Y-m')) . '.xlsx');
    }

    public function excelUsers(Request $request)
    {
        return Excel::download(new UsersPresentExport($request->date), 'kehadiran-' . $request->date . '.xlsx');
    }
}
