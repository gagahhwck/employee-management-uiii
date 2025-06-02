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
      return view('content.structure-organization.employee-position', compact('response'));
    }

    public function employee_position_sotk($employee_identify)
    {
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employee_identify, request()->all()))->Data[0];
      $status_histories = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/1/'.$employee_identify, request()->all()))->data;
      $status_structurals = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/2/'.$employee_identify, request()->all()))->data;
      $status_delegations = json_decode(http_request('get', '/2200e114e171737b3588a912a77db23d/0/'.$employee_identify.'/1', request()->all()))->data;
      return view('content.structure-organization.employee-position-sotk', compact('personal','status_histories','status_structurals','status_delegations'));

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
      $data = json_decode(http_request('get', '/1765f47fdeda02f2e2a42b5476b4dd1c/0/0/'. $employee_identify));
      $data = $data->data[0] ?? null;
      $homebase_history = json_decode(http_request('get', '/dc7f49463e40fc35a72fc6b606afa206/1/'.$data->userid))->data;
      $homebase_history = isset($homebase_history[0]) ? $homebase_history[0] : null;
      if ($homebase_history) {
        $homebase_doc = json_decode(http_request('get', '/adeed74755a2e3adb6589e6c96e656d2/0/'.$homebase_history->positionhistoryid.'/0/'.$homebase_history->employeeidentitycardnumber))->data;
      }
      $structure_history = json_decode(http_request('get', '/dc7f49463e40fc35a72fc6b606afa206/2/'.$data->userid))->data;
      $structure_history = isset($structure_history[0]) ? $structure_history[0] : null;
      if ($structure_history) {
        $structure_doc = json_decode(http_request('get', '/adeed74755a2e3adb6589e6c96e656d2/0/'.$structure_history->positionhistoryid.'/0/'.$structure_history->employeeidentitycardnumber))->data;
      }
      $delegation_history = json_decode(http_request('get', '/2200e114e171737b3588a912a77db23d/0/'.$data->userid.'/1/0'))->data;
      $delegation_history = isset($delegation_history[0]) ? $delegation_history[0] : null;
      if ($delegation_history) {
        $delegation_doc = json_decode(http_request('get', '/0cff7074847d7349d584a59d83be55f2/0/'.$delegation_history->id))->data;
      }
      $viewData = ['data'];

      if ($homebase_history) {
          $viewData['homebase_history'] = $homebase_history;
          if (isset($homebase_doc)) {
              $viewData['homebase_doc'] = $homebase_doc;
          }
      }

      if ($structure_history) {
          $viewData['structure_history'] = $structure_history;
          if (isset($structure_doc)) {
              $viewData['structure_doc'] = $structure_doc;
          }
      }

      if ($delegation_history) {
        $viewData['delegation_history'] = $delegation_history;
        if (isset($delegation_doc)) {
            $viewData['delegation_doc'] = $delegation_doc;
        }
    }
      return view('content.structure-organization.update-employee-position', $viewData, compact('data'));
    }

    public function personal_position_sotk()
    {
      $data = session('user')->mapping_employee_user;
      $employeeindentitynumber = $data->employment_status_history->employee_identity_number;
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employeeindentitynumber, request()->all()))->Data[0];
      $response = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/1/'.$employeeindentitynumber, request()->all()))->data;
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
      // $sotk = json_decode(http_request('get', '/positions/structure-organization', request()->all()))->data;
      return view('content.structure-organization.detail-structure');
    }
}
