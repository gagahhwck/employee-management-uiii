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
      $response = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068', request()->all()))->data;
      return view('content.structure-organization.index', compact('response'));
      // $data = session('user');
      // $identify_number = $data->mapping_employee_user->employee->identity_card_number;
      // $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$identify_number, request()->all()))->Data[0];
      // $data = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/0/'. $identify_number, request()->all()))->data;
      // return view('content.struktur.data-sotk', compact('personal','data'));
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
      $id_sotk = request('id');
      $sotk = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068/'. $id_sotk, request()->all()))->data;
      if (isset($sotk[0])) {
        $sotk = $sotk[0];
        $response = json_decode(http_request('get', '/0f539ca0f07cc61ca4d8b8728be3abe0/'. $sotk->orgverid, request()->all()))->data;
        $response_data = json_decode(http_request('get', '/3dc0984f96abc8947f046c225c87e47e/'.$sotk->orgverid, request()->all()))->data;
        return view('content.structure-organization.create', compact('response','response_data'));
      }
      return view('errors.404');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      //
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
      $sotk = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068/'. $id, request()->all()))->data;
      $sotk = $sotk[0];
      $response = json_decode(http_request('get', '/0f539ca0f07cc61ca4d8b8728be3abe0/'. $sotk->orgverid, request()->all()))->data;
      $response_data = json_decode(http_request('get', '/3dc0984f96abc8947f046c225c87e47e/'.$sotk->orgverid, request()->all()))->data;
      return view('content.structure-organization.edit', compact('response','response_data','sotk'));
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
      //
    }

    public function add_sotk()
    {
      //
    }

    public function edit_sotk($id)
    {
      $data = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068/'.$id , request()->all()))->data[0];
      $response = json_decode(http_request('get', '/0f539ca0f07cc61ca4d8b8728be3abe0/'. $id, request()->all()))->data;
      return view('content.struktur.sotk.edit', compact('data','response'));
    }
}
