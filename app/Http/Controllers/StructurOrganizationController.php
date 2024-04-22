<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StructurOrganizationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $data = session('user');
      $identify_number = $data->mapping_employee_user->employee->identity_card_number;
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$identify_number, request()->all()))->Data[0];
      $data = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/0/'. $identify_number, request()->all()))->data;
      return view('content.struktur.data-sotk', compact('personal','data'));
    }

    public function employee_position()
    {
      $response = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f', request()->all()));
      return view('content.struktur.index', compact('response'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('content.struktur.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $data = $request->validate([
        //   'orgvername' => ['required'],
        //   'orgverdesc' => ['nullable'],
        //   ''
        // ]);

        // dd($request->all());

        // $document = json_decode(http_post('/c5a27f890c837cbc63802ca3d6f06e40', $request));
        // $data['docid'] = $document->id;
        // return response()->json($document->json(), $document->status());
        // $organization = http_request('post', '/578aeca6b8baf066974d9ffcaf2bf448', $data);
        // return response()->json($organization->json(), $organization->status());

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function sotk()
    {
      $response = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068', request()->all()))->data;
      return view('content.struktur.sotk.index', compact('response'));
    }

    public function add_sotk()
    {
      return view('content.struktur.sotk.create');
    }
}
