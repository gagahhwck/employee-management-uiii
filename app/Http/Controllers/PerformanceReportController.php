<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;

class PerformanceReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('user_permission:performance-report-list|performance-report-create|performance-report-edit|performance-report-delete', ['only' => ['index', 'store']]);
        $this->middleware('user_permission:performance-report-create', ['only' => ['create', 'store']]);
        $this->middleware('user_permission:performance-report-edit', ['only' => ['edit']]);
        $this->middleware('user_permission:performance-report-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $response = json_decode(http_request('get', '/performance-reports', array_merge($request->all(), ['include' => 'created_by,updated_by,activities'])));
        return view('content.performance-reports.index', compact('response'));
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $response = http_request('post', '/performance-reports', ['date' => $request->date]);
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    public function show($id)
    {
        $performance_report = json_decode(http_request('get', '/performance-reports/' . $id, ['include' => 'created_by,updated_by,activities']))->data;
        return view('content.performance-reports.show', compact('performance_report'));
    }

    public function archive(Request $request)
    {
        $performance_reports = json_decode(http_request('get', '/performance-reports/archive', ['created_by' => $request->created_by, 'date_start' => $request->date_start, 'date_end' => $request->date_end]))->data;

        if (count($performance_reports) > 0) {
            $fpdi = new Fpdi();
            foreach ($performance_reports as $performance_report) {
                $this->generate_pdf($fpdi, $performance_report);
            }
            return $fpdi->Output('Laporan kinerja ' . $performance_reports[0]->created_by->name . ' - ' . $performance_reports[0]->date . ' - ' . $performance_reports[count($performance_reports) - 1]->date . '.pdf', 'I');
        }

        return abort(404);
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
        Storage::put('public/performance-reports/Laporan Kinerja - ' . $performance_report->created_by->username . ' - ' . $performance_report->created_by->name . ' - ' . $performance_report->date . '.pdf', $fpdi->Output('Laporan kinerja ' . $performance_report->created_by->name . ' - ' . $performance_report->date . '.pdf', 'S'));
        return response()->json($result, $response->status());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $performance_report = json_decode(http_request('get', '/performance-reports/' . $id, ['include' => 'created_by,updated_by,activities']))->data;
        Storage::delete('public/performance-reports/Laporan Kinerja - ' . $performance_report->created_by->username . ' - ' . $performance_report->created_by->name . ' - ' . $performance_report->date . '.pdf');
        $response = http_request('delete', '/performance-reports/' . $id);
        return response()->json($response->json(), $response->status());
    }
}
