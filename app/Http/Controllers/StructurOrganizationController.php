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
    }

    public function employee_position()
    {
      $response = json_decode(http_request('get', '/1765f47fdeda02f2e2a42b5476b4dd1c', request()->all()));
      // dd($response);
      return view('content.structure-organization.employee-position', compact('response'));
    }

    public function employee_position_sotk($employee_identify)
    {
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employee_identify, request()->all()))->Data[0];
      $status_history = json_decode(http_request('get', '/d07209edfe3cc7eff70dee0985469658/'.$employee_identify, request()->all()))->data[0];
      $response = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/1/'.$employee_identify, request()->all()))->data;
      dd($response);
      return view('content.structure-organization.employee-position-sotk', compact('personal','status_history','response'));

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

    public function create_employee_position()
    {
      return view('content.structure-organization.create-employee-position');
    }

    public function update_employee_position($employee_identify)
    {
      $data = json_decode(http_request('get', '/1353810d1a39470bf97548c0999801d0/0/'. $employee_identify , request()->all()))->data[0];
      $position = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/0/'. $employee_identify .'/0/1' , request()->all()))->data;
      $position = isset($position[0]) ? $position[0] : null;
      $delegation = json_decode(http_request('get', '/2200e114e171737b3588a912a77db23d/0/'. $employee_identify .'/1/0' , request()->all()))->data;
      $delegation = isset($delegation[0]) ? $delegation[0] : null;
      $position_doc = json_decode(http_request('get', '/adeed74755a2e3adb6589e6c96e656d2/0/'. $position->positionhistoryid .'/0/'.$employee_identify , request()->all()))->data;
      return view('content.structure-organization.update-employee-position',compact('data','position','position_doc', 'delegation'));
    }

    public function personal_position_sotk()
    {
      $data = session('user')->mapping_employee_user->employment_status_history->employee_identify_number;
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$data, request()->all()))->Data[0];
      $response = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/1/'.$data, request()->all()))->data;
      return view('content.structure-organization.personal-employment-position', compact('personal','response'));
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

    public function detail_chart()
    {
      $sotk = json_decode(http_request('get', '/positions/structure-organization', request()->all()))->data;
      return view('content.structure-organization.detail-structure', compact('sotk'));
    }
}
