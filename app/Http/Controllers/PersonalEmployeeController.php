<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonalEmployeeController extends Controller
{
  public function index()
  {
    $data = session('user');
    $avatar = $data->mapping_employee_user->employee->photo_url;
    $identify_number = $data->mapping_employee_user->employee->identity_card_number;
    $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$identify_number, request()->all()))->Data[0];
    $graduate = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'.$identify_number, request()->all()))->Data[0];
    $hobbies = json_decode(http_request('get', '/f22bd21e471eb02a44dbc85600ba82a7/'. $identify_number, request()->all()))->Data;
    $contacts = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. $identify_number, request()->all()))->Data;
    $addresses = json_decode(http_request('get', '/5b3b899da475e8e90ba819b93b8000ed/'. $identify_number, request()->all()))->Data;
    $educations = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'. $identify_number, request()->all()))->Data;
    $banks = json_decode(http_request('get', '/149662757a4ffa04448303b4b4715ede/'. $identify_number, request()->all()))->Data;
    $maritals = json_decode(http_request('get', '/ce615625f27ad8a56a45037ab2364141/'. $identify_number, request()->all()))->Data;
    $families = json_decode(http_request('get', '/9a01bca1e20f48f736f8238943518334/'. $identify_number, request()->all()))->Data;
    return view('content.personal-data.index',compact('data','avatar','personal','graduate','hobbies','contacts','addresses','educations','banks','families','maritals'));
  }
}
