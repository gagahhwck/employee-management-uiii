<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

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
      $personal = json_decode(http_request('get', config('api.ema') . '/employees/'. $identity_card_number, array_merge(['include' => 'religion,gender,mapping_employee_user.employee,mapping_nationality.nationality,position_history.position,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_history.school,education_history.education_categories,education_history.education_program,education_histories.school,education_histories.education_categories,education_histories.education_program,bank_account,bank_accounts.bank,maritals.marriage_status,maritals.personalDocument.document,maritals,families.family_gender,families.family_relationships,employment_rank_function_history.employment_rank,employment_status_history.employment_category,employment_status_history.employment_status.employment_type,position_delegation_history.position,position_delegation_history.position_type'],request()->all())))->data;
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
      $personal = json_decode(http_request('get', config('api.ema') . '/employees/'. $id, array_merge(['include' => 'gender,address.address_type,address.city_region,education_histories.school.city_region,education_histories.education_program,education_histories.education_categories,contacts.contact_type,mapping_nationality.nationality,mapping_hobby.hobby,employment_status_history.employment_status.employment_type,employment_status_history.employment_category,position_history.position,position_delegation_history.position,position_delegation_history.position_type,position_structural_history.position,position_functional_history.functional,position_functional_history.functionalCategory,position_functional_history.functionalType,positions,id_card_doc'],request()->all())))->data;
      $ethnics = json_decode(http_request('get', config('api.ema') . '/10915aaf7ce6bf62e60107364dd058e3/'.$id ))->Data;
      return view('content.personal-employee.curriculum', compact('personal','ethnics'));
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
        'include' => 'religion,gender,mapping_nationality.nationality,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_histories.school,education_histories.education_categories,education_histories.education_program,bank_accounts.bank,maritals.marriage_status,maritals.personalDocument.document,maritals,families.family_gender,families.family_relationships,id_card_doc.document,tax_card_doc.document,insurance_card_doc.document,employment_ins_card_doc.document,family_card_doc.document,bank_account_doc.document,id_card_doc.document'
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
}
