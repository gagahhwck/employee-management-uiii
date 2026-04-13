<?php

namespace App\Http\Controllers;

use App\Exports\EmployeeRecapExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ManagementEmployeeController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index()
  {
    $orgverid = json_decode(http_request('get', config('api.ema') . '/4c76e10c981326a6fa92231afd15d068/0/1'))->data[0];
    return view('content.employees.index', compact('orgverid'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    return view('content.employees.create');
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
    $personal = json_decode(http_request('get', config('api.ema') . '/employees/'. $id, array_merge(['include' => 'religion,gender,mapping_employee_user.employee,mapping_nationality.nationality,position_history.position,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_history.school,education_history.education_categories,education_history.education_program,education_histories.school,education_histories.education_categories,education_histories.education_program,bank_account,bank_accounts.bank,maritals.marriage_status,maritals.personalDocument.document,maritals,families.family_gender,families.family_relationships,employment_rank_function_history.employment_rank,employment_status_history.employment_category,employment_status_history.employment_status.employment_type,position_structural_history.position,position_delegation_history.position,position_delegation_history.position_type'],request()->all())))->data;
    return view('content.employees.show', compact('personal'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    $data = json_decode(http_request('get', config('api.ema') . '/77a5b48a29591d1639eb4d02ed7fc07b/' . $id, request()->all()))->Data[0];
    $nationality = json_decode(http_request('get', config('api.ema') . '/6a26431bf91938ba604b384480f623d1/' . $id, request()->all()))->Data;
    $identity_card = json_decode(http_request('get', config('api.ema') . '/a29cb7a07bc9874c442f05ca1e620142/' . $id . '/11', request()->all()))->Data;
    $tax_card = json_decode(http_request('get', config('api.ema') . '/a29cb7a07bc9874c442f05ca1e620142/' . $id . '/13', request()->all()))->Data;
    $insurance_card = json_decode(http_request('get', config('api.ema') . '/a29cb7a07bc9874c442f05ca1e620142/' . $id . '/14', request()->all()))->Data;
    $employment_card = json_decode(http_request('get', config('api.ema') . '/a29cb7a07bc9874c442f05ca1e620142/' . $id . '/34', request()->all()))->Data;
    $identity_card = isset($identity_card[0]) ? $identity_card[0] : null;
    $tax_card = isset($tax_card[0]) ? $tax_card[0] : null;
    $insurance_card = isset($insurance_card[0]) ? $insurance_card[0] : null;
    $employment_card = isset($employment_card[0]) ? $employment_card[0] : null;
    $address = json_decode(http_request('get', config('api.ema') . '/5b3b899da475e8e90ba819b93b8000ed/' . $id, request()->all()))->Data;
    $contacts = json_decode(http_request('get', config('api.ema') . '/8386c04d4c9a631ead065bf69e16227f/' . $id, request()->all()))->Data;
    $educations = json_decode(http_request('get', config('api.ema') . '/2e029f22248e8141d6cdb669198d51be/' . $id, request()->all()))->Data;
    $bank = json_decode(http_request('get', config('api.ema') . '/149662757a4ffa04448303b4b4715ede/' . $id, request()->all()))->Data;
    $family = json_decode(http_request('get', config('api.ema') . '/9a01bca1e20f48f736f8238943518334/' . $id, request()->all()))->Data;
    $family_doc = json_decode(http_request('get', config('api.ema') . '/20764598aa9148dd2e81dff88ab7e247/' . $id . '/1/7', request()->all()))->Data;
    $family_doc = isset($family_doc[0]) ? $family_doc[0] : null;
    $marital = json_decode(http_request('get', config('api.ema') . '/ce615625f27ad8a56a45037ab2364141/' . $id, request()->all()))->Data;
    return view('content.employees.edit', compact('data','nationality','identity_card','insurance_card','tax_card','employment_card', 'address', 'contacts', 'educations', 'bank', 'family', 'marital', 'family_doc'));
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
    $bank = http_request('post', config('api.ema') . '/4b5d69e584f72e529157af82ab9a94d8', $data);
    return response()->json($bank->json(), $bank->status());
  }

  public function export()
  {
    $response = json_decode(http_request('get', config('api.ema') . '/employees', array_merge(['include' => 'position_history.position,position_structural_history.position,position_delegation_history.position,employment_status_history.employment_status','active_status' => '1', 'get_all' => 'true'], request()->all())));
    if ($response && isset($response->data)) {
      $employees = collect($response->data)->map(function($employee){
        $work_start_date = Carbon::parse($employee->work_start_date)->diff(Carbon::now());
        return [
          'fullname'                    => ucwords(strtolower($employee->fullname)),
          'nrp'                         => $employee->employment_status_history?->employee_identify_number,
          'place_and_birth_date'        => ucwords(strtolower($employee->birth_place)).', '.date('d M Y', strtotime($employee->birth_date)),
          'employee_classification'     => ucwords(strtolower($employee->employment_status_history?->employment_status->detail_name)),
          'position'                    => ucwords(strtolower($employee->position_history?->position->detail_name)),
          'structural_position'         => ucwords(strtolower($employee->position_structural_history?->position->detail_name)),
          'delegation_position'         => ucwords(strtolower($employee->position_delegation_history?->position->detail_name)),
          'periode_employment'          => $work_start_date?->y .' '.lang('Year').' '.$work_start_date?->m.' '.lang('Month').' '.$work_start_date?->d.' '.lang('Day')
        ];
      });
      return Excel::download(new EmployeeRecapExport($employees), 'Recap Employees '.date('d M Y').'.xlsx');
    }
    return response()->json(['message' => 'Data not found'], 404);
  }

  public function cv_employee($id)
  {
    $employee = json_decode(http_request('get', config('api.ema') . '/employees/'. $id, array_merge(['include' => 'gender,address.address_type,address.city_region,education_histories.school.city_region,education_histories.education_program,education_histories.education_categories,contacts.contact_type,mapping_nationality.nationality,mapping_hobby.hobby,employment_status_history.employment_status.employment_type,employment_status_history.employment_category,position_history.position,position_delegation_history.position,position_delegation_history.position_type,position_structural_history.position,position_functional_history.functional,position_functional_history.functionalCategory,position_functional_history.functionalType,positions'],request()->all())))->data;
    $ethnics = json_decode(http_request('get', config('api.ema') . '/10915aaf7ce6bf62e60107364dd058e3/'.$id ))->Data;
    return view('content.employees.curriculum', compact('employee','ethnics'));
  }
}
