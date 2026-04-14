<?php

namespace App\Http\Controllers;

class EperformanceController extends Controller
{
    public function individual()
    {
        $identity_card_number = session('user')->mapping_employee_user->employee->identity_card_number;
        $personal = json_decode(http_request('get', config('api.ema') . '/employees/'.$identity_card_number, array_merge(['include' => 'religion,gender,mapping_employee_user.employee,mapping_nationality.nationality,position_history.position,mapping_hobby.hobby,contacts.contact_type,addresses.address_type,addresses.city_region,education_history.school,education_history.education_categories,education_history.education_program,education_histories.school,education_histories.education_categories,education_histories.education_program,bank_account,bank_accounts.bank,maritals.marriage_status,maritals.personalDocument.document,maritals,families.family_gender,families.family_relationships,employment_rank_function_history.employment_rank,employment_status_history.employment_category,employment_status_history.employment_status.employment_type,position_structural_history.position,position_delegation_history.position,position_delegation_history.position_type'],request()->all())))->data;
        return view('content.e-performance.individual', compact('personal'));
    }
}
