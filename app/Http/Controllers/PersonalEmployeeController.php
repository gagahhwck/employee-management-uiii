<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonalEmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $personal_data = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/' . session('user')->username))->Data[0];
      $nationality_data = json_decode(http_request('get', '/6a26431bf91938ba604b384480f623d1/' . session('user')->username))->Data[0];
      $employee_status = json_decode(http_request('get', '/f0ea47a99c8f6b9d420bbfa284ba5c2d/' . session('user')->username))->data;
      $hobbies_data = json_decode(http_request('get', '/f22bd21e471eb02a44dbc85600ba82a7/' . session('user')->username))->Data;
      $contact_data = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. session('user')->username));
      $get_email = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. session('user')->username))->Data;
      $get_address = json_decode(http_request('get', '/5b3b899da475e8e90ba819b93b8000ed/'. session('user')->username))->Data;
      $get_education = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'. session('user')->username))->Data;
      $get_bank = json_decode(http_request('get', '/149662757a4ffa04448303b4b4715ede/'. session('user')->username))->Data;
      $get_marital = json_decode(http_request('get', '/ce615625f27ad8a56a45037ab2364141/'. session('user')->username))->Data;
      $get_family = json_decode(http_request('get', '/9a01bca1e20f48f736f8238943518334/'. session('user')->username))->Data;
      // dd($get_address);
      return view('content.personal-data.index', compact('personal_data','nationality_data','hobbies_data','employee_status','get_email','get_address','get_education','get_bank','get_marital','get_family'));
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
