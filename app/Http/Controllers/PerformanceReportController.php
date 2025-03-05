<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;

class PerformanceReportController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $response = json_decode(http_request('get', '/performance-reports', array_merge($request->all(), ['include' => 'create_by.mapping_employee_user.employee.employment_status_history,create_by.mapping_employee_user.employee.position_history.position,activities', 'attributes' => 'status_display'])));
    return view('content.performance-reports.index', compact('response'));
  }

  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function approval(Request $request)
  {
    $response = json_decode(http_request('get', '/performance-reports/approval', array_merge($request->all(), ['include' => 'create_by.mapping_employee_user.employee.employment_status_history,create_by.mapping_employee_user.employee.position_history.position,activities', 'attributes' => 'status_display'])));
    return view('content.performance-reports.approval', compact('response'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    return view('content.performance-reports.create', ['title' => 'Daily Reports', 'subtitle' => 'Tambah']);
  }

  public function show($id)
  {
    // $performance_report = json_decode(http_request('get', '/performance-reports/' . $id))->data;
    // return view('content.performance-reports.show', compact('performance_report'));
  }

  public function archive(Request $request)
  {
    $performance_reports = json_decode(http_request('get', '/performance-reports/archive', ['created_by' => $request->created_by, 'date_start' => $request->date_start, 'date_end' => $request->date_end]))->data;

    if (count($performance_reports) > 0) {
      $fpdi = new Fpdi();
      foreach ($performance_reports as $performance_report) {
        generate_pdf($fpdi, $performance_report);
      }
      return $fpdi->Output('Laporan kinerja ' . $performance_reports[0]->create_by->name . ' - ' . $performance_reports[0]->date . ' - ' . $performance_reports[count($performance_reports) - 1]->date . '.pdf', 'I');
    }

    return abort(404);
  }

  public function pdf($id)
  {
    $id = base64_decode($id);
    $performance_report = json_decode(http_request('get', '/performance-reports/' . $id))->data;
    return view('content.performance-reports.pdf', compact('performance_report'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    $performance_report = json_decode(http_request('get', '/performance-reports/' . $id))->data;
    return view('content.performance-reports.edit', ['title' => 'Laporan Kinerja', 'subtitle' => 'Edit'], compact('performance_report'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $id)
  {
    $response = http_request('post', '/performance-reports/' . $id, $request->all());
    $result = json_decode($response->getBody());
    $performance_report = $result->data;
    $fpdi = new Fpdi();
    generate_pdf($fpdi, $performance_report);
    Storage::put('public/performance-reports/Laporan Kinerja - ' . $performance_report->create_by->username . ' - ' . $performance_report->create_by->name . ' - ' . $performance_report->date . '.pdf', $fpdi->Output('Laporan kinerja ' . $performance_report->create_by->name . ' - ' . $performance_report->date . '.pdf', 'S'));
    return response()->json($result, $response->status());
  }

  public function reports()
  {
    $response = json_decode(http_request('get', '/report-performance', array_merge(['include' => 'create_by.mapping_employee_user.employee.employment_status_history,create_by.mapping_employee_user.employee.position_history.position,activities' ,'attributes' => 'status_display'], request()->all())));
    return view('content.performance-reports.reports', compact('response'));
  }
}
