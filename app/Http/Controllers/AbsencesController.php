<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AbsencesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
      $response = json_decode(http_request('get', '/absents', array_merge(['include' => 'present_status,detail_present_status,user.mapping_employee_user.employee.employment_status_history', 'attributes' => 'status_display','q' => session('user')->username],$request->all())));
      return view('content.absences.index', compact('response'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      $present_statuses = json_decode(http_request('get', '/presents/status-absent'))->data;
      return view('content.absences.create', compact('present_statuses'));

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
        $absent = json_decode(http_request('get', '/absents/'.$id))->data;
        $present_statuses = json_decode(http_request('get', '/presents/status-absent'))->data;
        return view('content.absences.edit', compact('absent','present_statuses'));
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

    public function problem(Request $request)
    {
        $response = json_decode(http_request('get', '/absents/problem', array_merge(['include' => 'present_status,user', 'attributes' => 'status_display'],$request->all())));
        return view('content.check-in.problem.index', compact('response'));
    }

    public function problem_create()
    {
        $present_statuses = json_decode(http_request('get', '/presents/status-absent'))->data;
        return view('content.check-in.problem.create', compact('present_statuses'));
    }

    public function problem_edit($id)
    {
        $absent = json_decode(http_request('get', '/absents/'.$id))->data;
        $present_statuses = json_decode(http_request('get', '/presents/status-absent'))->data;
        return view('content.check-in.problem.edit', compact('absent','present_statuses'));
    }

    public function application(Request $request)
    {
        $response = json_decode(http_request('get', '/absents-approval', array_merge(['include' => 'absent.user,absent.present_status,absent.detail_present_status', 'user_id' => session("user")->username, 'flag' => 1, 'attributes' => 'status_display'],$request->all())));
        return view('content.absences.application', compact('response'));
    }
}
