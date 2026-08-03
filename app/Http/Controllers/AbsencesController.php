<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AbsencesController extends Controller
{
  public function my_leave(Request $request)
  {
    $response = json_decode(http_request('get', config('api.sipres') . '/absents', array_merge(['include' => 'present_status,detail_present_status,user.mapping_employee_user.employee.employment_status_history', 'attributes' => 'status_display', 'q' => session('user')->username], $request->all())));
    return view('content.absences.my-leave', compact('response'));
  }

  public function index(Request $request)
  {
    $response = json_decode(http_request('get', config('api.sipres') . '/absents', array_merge(['include' => 'present_status,detail_present_status,user.mapping_employee_user.employee.employment_status_history', 'attributes' => 'status_display'], $request->all())));
    return view('content.absences.index', compact('response'));
  }

  public function create()
  {
    $present_statuses = json_decode(http_request('get', config('api.sipres') . '/presents/status-absent'))->data;
    return view('content.absences.create', compact('present_statuses'));
  }

  public function edit($id)
  {
    $absent = json_decode(http_request('get', config('api.sipres') . '/absents/' . $id))->data;
    $present_statuses = json_decode(http_request('get', config('api.sipres') . '/presents/status-absent'))->data;
    return view('content.absences.edit', compact('absent', 'present_statuses'));
  }

  public function problem(Request $request)
  {
    $response = json_decode(http_request('get', config('api.sipres') . '/absents/problem', array_merge(['include' => 'present_status,user.mapping_employee_user.employee.employment_status_history', 'attributes' => 'status_display'], $request->all())));
    return view('content.check-in.problem.index', compact('response'));
  }

  public function problem_create()
  {
    $present_statuses = json_decode(http_request('get', config('api.sipres') . '/presents/status-absent'))->data;
    return view('content.check-in.problem.create', compact('present_statuses'));
  }

  public function problem_edit($id)
  {
    $absent = json_decode(http_request('get', config('api.sipres') . '/absents/' . $id))->data;
    $present_statuses = json_decode(http_request('get', config('api.sipres') . '/presents/status-absent'))->data;
    return view('content.check-in.problem.edit', compact('absent', 'present_statuses'));
  }

  public function approval(Request $request)
  {
    $response = json_decode(http_request('get', config('api.sipres') . '/absents-approval', array_merge(['user_id' => session("user")->username, 'flag' => 1],  $request->all())));
    return view('content.absences.approval', compact('response'));
  }
}
