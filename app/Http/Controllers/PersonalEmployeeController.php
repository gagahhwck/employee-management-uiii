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
      $personal = json_decode(http_request('get', '/employees/'. $identity_card_number, array_merge(['include' => 'religion,gender,mapping_employee_user.employee,mapping_nationality.nationality,position_history.position,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_history.school,education_history.education_categories,education_history.education_program,education_histories.school,education_histories.education_categories,education_histories.education_program,bank_account,bank_accounts.bank,maritals.marriage_status,maritals.personalDocument.documet,maritals,families.family_gender,families.family_relationships,employment_rank_function_history.employment_rank,employment_status_history.employment_category,employment_status_history.employment_status.employment_type,position_delegation_history.position,position_delegation_history.position_type'],request()->all())))->data;
      dd($personal);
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
    public function edit($id)
    {
      $data = json_decode(http_request('get', '/employees/'. $id, array_merge([
        'include' => 'religion,gender,mapping_nationality.nationality,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_histories.school,education_histories.education_categories,education_histories.education_program,bank_accounts.bank,maritals.marriage_status,maritals.personalDocument.documet,maritals,families.family_gender,families.family_relationships,id_card_doc.document,tax_card_doc.document,insurance_card_doc.document,employment_ins_card_doc.document,family_card_doc.document,bank_account_doc.document'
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

    public function curriculum_vitae($id)
    {
      //
    }
}
