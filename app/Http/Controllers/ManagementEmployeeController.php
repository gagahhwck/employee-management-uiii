<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagementEmployeeController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index()
  {
    $response = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b', request()->all()))->Data;
    return view('content.employees.index', compact('response'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    if (request('identity_card_number') == null) {
      return view(('content.employees.create'));
    }
    $identity_number = request('identity_card_number');
    $employee = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'. $identity_number,request()->all()))->Data;
    $address = json_decode(http_request('get', '/5b3b899da475e8e90ba819b93b8000ed/'.$identity_number,request()->all()))->Data;
    $contacts = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'.$identity_number,request()->all()))->Data;
    $educations = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'.$identity_number,request()->all()))->Data;
    $bank = json_decode(http_request('get', '/149662757a4ffa04448303b4b4715ede/'.$identity_number,request()->all()))->Data;
    $family = json_decode(http_request('get', '/9a01bca1e20f48f736f8238943518334/' . $identity_number, request()->all()))->Data;
    $marital = json_decode(http_request('get', '/ce615625f27ad8a56a45037ab2364141/' . $identity_number, request()->all()))->Data;
    $family_doc = json_decode(http_request('get', '/a29cb7a07bc9874c442f05ca1e620142/' . $identity_number . '/7', request()->all()))->Data;
    $family_doc = isset($family_doc[0]) ? $family_doc[0] : null;
    return view('content.employees.create',compact('address','contacts','educations','employee','bank','family','marital','family_doc'));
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

      $personal = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$id, request()->all()))->Data[0];
      $graduate = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'.$id, request()->all()))->Data;
      $graduate = isset($graduate[0]) ? $graduate[0] : null;
      $hobbies = json_decode(http_request('get', '/f22bd21e471eb02a44dbc85600ba82a7/'. $id, request()->all()))->Data;
      $contacts = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. $id, request()->all()))->Data;
      $addresses = json_decode(http_request('get', '/5b3b899da475e8e90ba819b93b8000ed/'. $id, request()->all()))->Data;
      $educations = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'. $id, request()->all()))->Data;
      $banks = json_decode(http_request('get', '/149662757a4ffa04448303b4b4715ede/'. $id, request()->all()))->Data;
      $maritals = json_decode(http_request('get', '/ce615625f27ad8a56a45037ab2364141/'. $id, request()->all()))->Data;
      $families = json_decode(http_request('get', '/9a01bca1e20f48f736f8238943518334/'. $id, request()->all()))->Data;
      $rank = json_decode(http_request('get', '/af242c955b79a62d78df57ea84168e42/'. $id, request()->all()))->data;
      $rank = isset($rank[0]) ? $rank[0] : null;
    return view('content.employees.show', compact('personal','graduate','hobbies','contacts','addresses','educations','banks','families','maritals','rank'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    $data = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/' . $id, request()->all()))->Data[0];
    $address = json_decode(http_request('get', '/5b3b899da475e8e90ba819b93b8000ed/' . $id, request()->all()))->Data;
    $contacts = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/' . $id, request()->all()))->Data;
    $educations = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/' . $id, request()->all()))->Data;
    $bank = json_decode(http_request('get', '/149662757a4ffa04448303b4b4715ede/' . $id, request()->all()))->Data;
    $family = json_decode(http_request('get', '/9a01bca1e20f48f736f8238943518334/' . $id, request()->all()))->Data;
    $family_doc = json_decode(http_request('get', '/20764598aa9148dd2e81dff88ab7e247/' . $id . '/1/7', request()->all()))->Data;
    $family_doc = isset($family_doc[0]) ? $family_doc[0] : null;
    $marital = json_decode(http_request('get', '/ce615625f27ad8a56a45037ab2364141/' . $id, request()->all()))->Data;
    return view('content.employees.edit', compact('data', 'address', 'contacts', 'educations', 'bank', 'family', 'marital', 'family_doc'));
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

  public function store_bank_doc(Request $request)
  {
    $data = $request->validate([
      'employeeidentitynumber'  => ['required'],
      'bankid'                  => ['required'],
      'accountname'             => ['required'],
      'accountnumber'           => ['required'],
      'mainprioritystatus'      => ['required'],
      'letternumber'            => ['nullable'],
      'documentdate'            => ['nullable'],
      'url'                     => ['required', 'file', 'max:2048'],
    ]);

    $document = json_decode(http_post('/852691340a60f4cf23c00d3b8a2ea007', $request));
    $data['personal_document_id'] = $document->id;
    $bank = http_request('post', '/4b5d69e584f72e529157af82ab9a94d8', $data);
    return response()->json($bank->json(), $bank->status());
  }

  public function mapping_employee_user($email)
  {
    $response = json_decode(http_request('get', '/4c6a1b1f71da885e04eead0c55bd8eff/'. $email, request()->all()))->data;
    dd($response);
    return view('content.employees.mapping-employee-user', compact('response'));
  }
}
