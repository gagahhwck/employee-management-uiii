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
      $orgverid = json_decode(http_request('get', '/4c76e10c981326a6fa92231afd15d068/0/1'))->data;
      $orgverid = isset($orgverid[0]) ? $orgverid[0] : null;
      $data = json_decode(http_request('get', '/employees/'.$userid, array_merge(['include' => 'employment_status_history.employment_status,position_history.position.work_location,position_history.position.position_category,position_structural_history.position.work_location,position_structural_history.position.position_category,position_delegation_history.position.position_category,position_delegation_history.position.work_location,position_delegation_history.position_type,position_functional_history.position,position_functional_history.functional,position_functional_history.functionalCategory,position_functional_history.functionalType,position_academic_history.position,position_academic_history.functional,position_academic_history.functional,position_academic_history.functionalCategory,position_academic_history.functionalType'], request()->all())))->data;
      $position = $data->position_history;
      $position_category = isset($position->position) ? $position->position->position_category : '';
      $structural = $data->position_structural_history;
      $delegation = $data->position_delegation_history;
      $functional = $data->position_functional_history;
      $functional_academic = $data->position_academic_history;
      $employment_status = $data->employment_status_history;
      $position_document = json_decode(http_request('get', '/adeed74755a2e3adb6589e6c96e656d2/0/'. $position->id . '/0/'. $userid))->data;
      $position_document = isset($position_document) ? $position_document : null;
      $structural_document = json_decode(http_request('get', '/adeed74755a2e3adb6589e6c96e656d2/0/'. $structural->id . '/0/'. $userid))->data;
      $structural_document = isset($structural_document) ? $structural_document : null;
      $delegation_document = json_decode(http_request('get', '/adeed74755a2e3adb6589e6c96e656d2/0/'. $delegation->id . '/0/'. $userid))->data;
      $delegation_document = isset($delegation_document) ? $delegation_document : null;
      return view('content.employment-position.edit-employee-position', compact('orgverid','data', 'position','position_category', 'structural', 'delegation', 'functional', 'functional_academic', 'employment_status', 'position_document', 'structural_document', 'delegation_document'));
    }
}
