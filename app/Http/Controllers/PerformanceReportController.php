<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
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
        $data = $request->validate([
            'attachment.*'  => ['nullable', 'file', 'mimeTypes:application/pdf', 'max:8048'],
        ]);

        $response_pr = http_request('post', '/performance-reports', ['date' => $request->date]);
        $result_pr = json_decode($response_pr->getBody());
        $performance_report = $result_pr->data;
        try {
            if ($result_pr->success) {
                if ($request->activity) {
                    foreach ($request->activity as $key => $item) {
                        $data = [
                            'performance_report_id' => $result_pr->data->id,
                            'activity'              => $item,
                            'volume'                => $request->volume[$key],
                            'description'           => $request->description[$key],
                        ];
                        if ($request->attachment[$key] != null) {
                            $response = http_request('post', '/activities', $data, [
                                'attachment' => $request->attachment[$key]
                            ]);
                        } else {
                            $response = http_request('post', '/activities', $data);
                        }

                        if ($response->status() != 200) {
                            $destroy = http_request('delete', '/performance-reports/' . $result_pr->data->id);
                            $result = json_decode($response->getBody());
                            return response()->json($result, $response->status());
                        }
                    }
                }
            }
            $fpdi = new Fpdi();
            $this->generate_pdf($fpdi, $performance_report);
            Storage::put('public/performance-reports/Laporan Kinerja - ' . $performance_report->created_by->username . ' - ' . $performance_report->created_by->name . ' - ' . $performance_report->date . '.pdf', $fpdi->Output('Laporan kinerja ' . $performance_report->created_by->name . ' - ' . $performance_report->date . '.pdf', 'S'));
            return response()->json($result_pr, $response_pr->status());
        } catch (\Throwable $th) {
            $destroy = http_request('delete', '/performance-reports/' . $result_pr->data->id);
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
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
        $this->generate_pdf($fpdi, $performance_report);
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
        $response = http_request('delete', '/performance-reports/' . $id);
        return response()->json($response->json(), $response->status());
    }

    private function generate_pdf($fpdi, $performance_report)
    {
        $pdf = Pdf::loadView('content.performance-reports.pdf', ['data' => $performance_report]);
        $fpdi->setSourceFile(StreamReader::createByString($pdf->output()));
        $tplIdx = $fpdi->importPage(1);
        $fpdi->addPage();
        $fpdi->useTemplate($tplIdx, 0, 0);
        foreach ($performance_report->activities as $key => $activity) {
            if ($activity->attachment && substr($activity->attachment, -3) == 'pdf') {
                try {
                    preg_match('/storage\/(.*)/', $activity->attachment, $matches);
                    if (isset($matches[1])) {
                        $fpdi->setSourceFile(storage_path('app/public/'.$matches[1]));
                        $count = $fpdi->setSourceFile(storage_path('app/public/'.$matches[1]));
                        for ($i = 1; $i <= $count; $i++) {
                            $tplIdx = $fpdi->importPage($i);
                            $size = $fpdi->getTemplateSize($tplIdx);
                            if ($size[0] > $size[1]) {
                                $fpdi->AddPage('L', array($size[0], $size[1]));
                            } else {
                                $fpdi->AddPage('P', array($size[0], $size[1]));
                            }
                            $fpdi->useTemplate($tplIdx);
                            $fpdi->SetFont('Helvetica', 'B', 10);
                            $fpdi->SetTextColor(0, 0, 0);
                            $fpdi->Text(10, 10, 'Lampiran Kegiatan ' . ($key + 1));
                            $fpdi->_out('Q');
                        }
                    }
                } catch (\Throwable $th) {}
            }
        }
    }
}
