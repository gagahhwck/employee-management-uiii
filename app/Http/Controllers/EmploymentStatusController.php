<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentStatusController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    $data = session('user');

    #GetEmploymentStatus
    $employment_status_response = json_decode(http_request('get', '/b26a98ce2dcf27a19d94ffc201d1b328/', request()->all()));
    $employment_status = isset($employment_status_response->data) ? $employment_status_response->data : [];

    #GetEmploymentFunction
    $academic_position_response = json_decode(http_request('get', '/79663a73db8d080be13ee387c057585d/', request()->all()));
    $academic_position = isset($academic_position_response->data) ? $academic_position_response->data : [];

    #GetEmploymentRankFunction
    $inpassing_response = json_decode(http_request('get', '/06142ac7337f51ef376672a4ffc45338/', request()->all()));
    $inpassing = isset($inpassing_response->data) ? $inpassing_response->data : [];


    return view('content.employment-status.index', compact('employment_status', 'academic_position', 'inpassing'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    return view('content.employment-status.create');
  }


  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    // bntr tak edit
    $data = session('user');

    #GetEmploymentStatus
    $employment_status_response = json_decode(http_request('get', '/b26a98ce2dcf27a19d94ffc201d1b328/', request()->all()));
    $employment_status = isset($employment_status_response->data) ? $employment_status_response->data : [];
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
}
