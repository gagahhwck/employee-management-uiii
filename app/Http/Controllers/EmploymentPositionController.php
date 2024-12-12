<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentPositionController extends Controller
{
    public function index()
    {
      $response = json_decode(http_request('get', '/1765f47fdeda02f2e2a42b5476b4dd1c', request()->all()));
      return view('content.employment-position.employee-position', compact('response'));
    }

    public function create()
    {
      $orgverid = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068/0/1'))->data;
      $orgverid = isset($orgverid[0]) ? $orgverid[0] : null;
      if ($orgverid) {
        return view('content.employment-position.create-employee-position', compact('orgverid'))->with('success', $orgverid->orgverdesc.'DIGUNAKAN');
      } else {
        return view('content.employment-position.create-employee-position')->with('error', 'SOTK Belum Dibuat');
      }
    }

    public function show($userid)
    {
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$userid, request()->all()))->Data[0];
      $status_histories = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/1/'.$userid, request()->all()))->data;
      $status_structurals = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/2/'.$userid, request()->all()))->data;
      $status_delegations = json_decode(http_request('get', '/2200e114e171737b3588a912a77db23d/0/'.$userid.'/1', request()->all()))->data;
      $functional_history = json_decode(http_request('get', '/employee-functional-history', array_merge(['include' => 'functional,functionalCategory,functionalType,employee,functional_document.humanresource_document','employeeidentitynumber' => $userid])))->data;
      return view('content.employment-position.employee-position-detail', compact('personal','status_histories','status_structurals','status_delegations', 'functional_history'));
    }

    public function edit($userid)
    {
      $employee_position = json_decode(http_request('get', '/1765f47fdeda02f2e2a42b5476b4dd1c/0/0/'.$userid, request()->all()))->data;
      $employee_position = isset($employee_position[0]) ? $employee_position[0] : null;
      $orgverid = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068/0/1'))->data;
      $orgverid = isset($orgverid[0]) ? $orgverid[0] : null;
      // $position = json_decode(http_request('get', '/3dc0984f96abc8947f046c225c87e47e/'.$orgverid->orgverid.'/'.($employee_position ? $employee_position->worklocationid : '0').'/0/'.($employee_position ? $employee_position->positionid : '0').'/1'))->data;
      $position = json_decode(http_request('get', '/3dc0984f96abc8947f046c225c87e47e/'.$orgverid->orgverid.'/'.($employee_position ? $employee_position->worklocationid : '0').'/0/'.($employee_position ? $employee_position->positionid : '0')))->data;
      if (count($position) > 1) {
        $position = null;
      } else {
        $position = $position[0];
      }
      $position_category = json_decode(http_request('get', '/d707940521a9c64579d7c70d7bf5089b/'.($position ? $position->category : '0')))->data;
      $position_category = isset($position_category[0]) ? $position_category[0] : null;
      return view('content.employment-position.edit-employee-position', compact('employee_position','orgverid','position','position_category'));
    }
}
