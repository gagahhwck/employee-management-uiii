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
      $identity_card_number = session('user')->mapping_employee_user->employee->identity_card_number;
      $personal = json_decode(http_request('get', config('api.ema') . '/employees/'.$identity_card_number, array_merge(['include' => 'religion,gender,families.family_relationships,mapping_employee_user.employee,mapping_nationality.nationality,position_history.position,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_history.school,education_history.education_categories,education_history.education_program,education_histories.school,education_histories.education_categories,education_histories.education_program,bank_account,bank_accounts.bank,maritals.marriage_status,maritals.personalDocument.document,maritals,employment_rank_function_history.employment_rank,employment_status_history.employment_category,employment_status_history.employment_status.employment_type,position_structural_history.position,position_delegation_history.position,position_delegation_history.position_type'],request()->all())))->data;
      return view('content.personal-employee.index',compact('personal'));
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
      $personal = json_decode(http_request('get', config('api.ema') . '/77a5b48a29591d1639eb4d02ed7fc07b/'.$id));
      $personal = $personal ? $personal->Data[0] : null;
      $address = json_decode(http_request('get', config('api.ema') . '/5b3b899da475e8e90ba819b93b8000ed/'.$id));
      $address = $address ? $address->Data[0] : null;
      $contact = json_decode(http_request('get', config('api.ema') . '/8386c04d4c9a631ead065bf69e16227f/'.$id.'/5'));
      $nationalities = json_decode(http_request('get', config('api.ema') . '/6a26431bf91938ba604b384480f623d1/'.$id ));
      $ethnics = json_decode(http_request('get', config('api.ema') . '/10915aaf7ce6bf62e60107364dd058e3/'.$id ));
      $education_history = json_decode(http_request('get', config('api.ema') . '/2e029f22248e8141d6cdb669198d51be/'. $id ));
      $position_history = json_decode(http_request('get', config('api.ema') . '/54a1ed72613fe023c6d66921ee66844f/0/'. $id ));
      $reward_history = json_decode(http_request('get', config('api.ema') . '/669c9aea107d3690a3aeffaa61a30256/'. $id.'/24' ));
      $training_history = json_decode(http_request('get', config('api.ema') . '/669c9aea107d3690a3aeffaa61a30256/'. $id.'/28' ));
      return view('content.personal-employee.curriculum', compact('personal','address','contact','nationalities','ethnics','education_history','position_history','reward_history','training_history'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
      $data = json_decode(http_request('get', config('api.ema') . '/employees/'. $id, array_merge([
        'include' => 'religion,gender,families.family_relationships,families.family_gender,maritals.personalDocument.document,mapping_nationality.nationality,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_histories.school,education_histories.education_categories,education_histories.education_program,id_card_doc.document,tax_card_doc.document,insurance_card_doc.document,employment_ins_card_doc.document,family_card_doc.document,bank_accounts.bank,bank_account_doc.document'
      ])))->data;
      return view('content.personal-employee.edit', compact('data'));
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

    public function print_cv($id)
    {
      // $personal = json_decode(http_request('get', config('api.ema') . '/employees/'. $id, array_merge(['include' => 'gender,address.address_type,address.city_region,education_histories.school.city_region,education_histories.education_program,education_histories.education_categories,contacts.contact_type,mapping_nationality.nationality,mapping_hobby.hobby,employment_status_history.employment_status.employment_type,employment_status_history.employment_category,position_history.position,position_delegation_history.position,position_delegation_history.position_type,position_structural_history.position,position_functional_history.functional,position_functional_history.functionalCategory,position_functional_history.functionalType,positions'],request()->all())))->data;
      // $ethnics = json_decode(http_request('get', config('api.ema') . '/10915aaf7ce6bf62e60107364dd058e3/'.$id ))->Data;
      // Pdf::view('content.personal-employee.print-cv', compact('personal','ethnics'));
    }

    public function profile()
    {
      $identity_card_number = session('user')->mapping_employee_user->employee->identity_card_number;
      $personal = json_decode(http_request('get', config('api.ema') . '/employees/'.$identity_card_number, array_merge(['include' => 'religion,gender,mapping_employee_user,mapping_employee_user.employee,mapping_nationality.nationality,position_history.position,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_history.school,education_history.education_categories,education_history.education_program,education_histories.school,employment_rank_function_history.employment_rank,employment_status_history.employment_category,employment_status_history.employment_status.employment_type,position_structural_history.position,position_delegation_history.position,position_delegation_history.position_type'],request()->all())))->data;
      return view('content.personal-employee.profile', compact('personal'));
    }
}
