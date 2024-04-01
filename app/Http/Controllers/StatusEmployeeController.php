<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatusEmployeeController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    $data = session('user');
    $avatar = $data->mapping_employee_user->employee->photo_url;
    $identify_number = $data->mapping_employee_user->employee->identity_card_number;

    // Panggilan untuk mendapatkan daftar lulusan
    $graduates_response = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/' . $identify_number, request()->all()));
    $graduates = isset($graduates_response->Data) ? $graduates_response->Data : [];

    // Panggilan untuk mendapatkan data personal
    $personal_response = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/' . $identify_number, request()->all()));
    $personal = isset($personal_response->Data[0]) ? $personal_response->Data[0] : null;

    // Panggilan untuk mendapatkan data lulusan individu
    $graduate_response = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/' . $identify_number, request()->all()));
    $graduate = isset($graduate_response->Data[0]) ? $graduate_response->Data[0] : null;

    // Panggilan untuk mendapatkan respons lainnya
    $response_response = json_decode(http_request('get', '/d07209edfe3cc7eff70dee0985469658/' . $identify_number, request()->all()));
    $response = isset($response_response->data) ? $response_response->data : null;

    return view('content.employee-status.index', compact('data', 'graduates', 'avatar', 'personal', 'graduate', 'response'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    //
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
