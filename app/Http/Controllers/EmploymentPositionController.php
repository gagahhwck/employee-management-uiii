<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentPositionController extends Controller
{
    public function index()
    {
      return view('content.employment-position.employee-position');
    }

    public function create()
    {
      $data = json_decode(http_request('get', config('api.ema') . '/4c76e10c981326a6fa92231afd15d068/0/1'))->data;
      if (!empty($data) && isset($data[0]->orgverid)) {
        $orgverid = $data[0]->orgverid;
      } else {
        $orgverid = null;
      }
      if ($orgverid) {
        return view('content.employment-position.create-employee-position', compact('orgverid'));
      } else {
        return view('content.employment-position.create-employee-position');
      }
    }

    public function show($userid)
    {
      $personal = json_decode(http_request('get', config('api.ema') . '/77a5b48a29591d1639eb4d02ed7fc07b/'.$userid, request()->all()))->Data[0];
      $status_histories = json_decode(http_request('get', config('api.ema') . '/54a1ed72613fe023c6d66921ee66844f/1/'.$userid, request()->all()))->data;
      $status_structurals = json_decode(http_request('get', config('api.ema') . '/54a1ed72613fe023c6d66921ee66844f/2/'.$userid, request()->all()))->data;
      $status_delegations = json_decode(http_request('get', config('api.ema') . '/2200e114e171737b3588a912a77db23d/0/'.$userid.'/1', request()->all()))->data;
      $functional_history = json_decode(http_request('get', config('api.ema') . '/employee-functional-history', array_merge(['include' => 'functional,functionalCategory,functionalType,employee,functional_document.humanresource_document','employeeidentitynumber' => $userid])))->data;
      return view('content.employment-position.employee-position-detail', compact('personal','status_histories','status_structurals','status_delegations', 'functional_history'));
    }

    public function edit($userid)
    {
      return view('content.employment-position.edit-employee-position', compact('userid'));
    }
}
