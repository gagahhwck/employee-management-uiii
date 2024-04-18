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
      $data = session('user');
      $avatar = $data->mapping_employee_user->employee->photo_url;
      $identify_number = $data->mapping_employee_user->employee->identity_card_number;
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$identify_number, request()->all()))->Data[0];
      $graduate = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'.$identify_number, request()->all()))->Data;
      $graduate = isset($graduate[0]) ? $graduate[0] : null;
      $hobbies = json_decode(http_request('get', '/f22bd21e471eb02a44dbc85600ba82a7/'. $identify_number, request()->all()))->Data;
      $contacts = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. $identify_number, request()->all()))->Data;
      $addresses = json_decode(http_request('get', '/5b3b899da475e8e90ba819b93b8000ed/'. $identify_number, request()->all()))->Data;
      $educations = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'. $identify_number, request()->all()))->Data;
      $banks = json_decode(http_request('get', '/149662757a4ffa04448303b4b4715ede/'. $identify_number, request()->all()))->Data;
      $maritals = json_decode(http_request('get', '/ce615625f27ad8a56a45037ab2364141/'. $identify_number, request()->all()))->Data;
      $families = json_decode(http_request('get', '/9a01bca1e20f48f736f8238943518334/'. $identify_number, request()->all()))->Data;
      return view('content.personal-employee.index',compact('data','personal','graduate','hobbies','contacts','addresses','educations','banks','families','maritals'));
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
      $data = session('user');
      $identify_number = $data->mapping_employee_user->employee->identity_card_number;
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$identify_number, request()->all()))->Data[0];
      $email = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. $identify_number.'/1/1', request()->all()))->Data;
      $email = isset($email[0]) ? $email[0] : null;
      $contact = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. $identify_number.'/3/11/0', request()->all()))->Data;
      $contact = isset($contact[0]) ? $contact[0] : null;
      $educations = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'. $identify_number, request()->all()))->Data;
      return view('content.personal-employee.curriculum', compact('personal','email','contact','educations'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($employee_identity_number)
    {
      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employee_identity_number, request()->all()))->Data[0];
      $nationality = json_decode(http_request('get', '/6a26431bf91938ba604b384480f623d1/' .$employee_identity_number, request()->all()))->Data;
      $ethics = json_decode(http_request('get', '/10915aaf7ce6bf62e60107364dd058e3/' .$employee_identity_number, request()->all()))->Data;
      $hobbies = json_decode(http_request('get', '/f22bd21e471eb02a44dbc85600ba82a7/' .$employee_identity_number, request()->all()))->Data;
      // $id_card = json_decode(http_request('get', '/20764598aa9148dd2e81dff88ab7e247/' .$employee_identity_number.'/1/11', request()->all()))->Data[0];
      // $tax_card = json_decode(http_request('get', '/20764598aa9148dd2e81dff88ab7e247/' .$employee_identity_number.'/1/13', request()->all()))->Data[0];
      // $health_card = json_decode(http_request('get', '/20764598aa9148dd2e81dff88ab7e247/' .$employee_identity_number.'/1/14', request()->all()))->Data[0];
      // $health_emp_card = json_decode(http_request('get', '/20764598aa9148dd2e81dff88ab7e247/' .$employee_identity_number.'/1/34', request()->all()))->Data[0];
      $address = json_decode(http_request('get', '/5b3b899da475e8e90ba819b93b8000ed/'. $employee_identity_number, request()->all()))->Data;
      $contacts = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. $employee_identity_number, request()->all()))->Data;
      $educations = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'. $employee_identity_number, request()->all()))->Data;
      $bank = json_decode(http_request('get', '/149662757a4ffa04448303b4b4715ede/'. $employee_identity_number, request()->all()))->Data;
      $marital = json_decode(http_request('get', '/ce615625f27ad8a56a45037ab2364141/'. $employee_identity_number, request()->all()))->Data;
      $family = json_decode(http_request('get', '/9a01bca1e20f48f736f8238943518334/'. $employee_identity_number, request()->all()))->Data;
      $family_doc = json_decode(http_request('get', '/20764598aa9148dd2e81dff88ab7e247/' .  $employee_identity_number . '/1/7', request()->all()))->Data;
      $family_doc = isset($family_doc[0]) ? $family_doc[0] : null;
      return view('content.personal-employee.edit.edit', compact('personal','nationality','ethics','hobbies','address','contacts','educations','bank','family','family_doc','marital'));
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

    public function curriculum_vitae($id)
    {
      //
    }
}
