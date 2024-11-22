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

    public function show($employee_identify)
    {
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employee_identify, request()->all()))->Data[0];
      $status_histories = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/1/'.$employee_identify, request()->all()))->data;
      $status_structurals = json_decode(http_request('get', '/54a1ed72613fe023c6d66921ee66844f/2/'.$employee_identify, request()->all()))->data;
      $status_delegations = json_decode(http_request('get', '/2200e114e171737b3588a912a77db23d/0/'.$employee_identify.'/1', request()->all()))->data;
      $functional_history = json_decode(http_request('get', '/employee-functional-history', array_merge(['include' => 'functional,functionalCategory,functionalType,employee,functional_document.humanresource_document','employeeidentitynumber' => $employee_identify])))->data;
      return view('content.employment-position.employee-position-detail', compact('personal','status_histories','status_structurals','status_delegations', 'functional_history'));
    }
}
