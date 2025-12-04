<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonalEmployeeDocumentController extends Controller
{
  public function index()
    {
      $data = session('user');
      $identify_number = $data->mapping_employee_user->employee->identify_number;
      $identity_number = $data->mapping_employee_user->employee->identity_card_number;
      return view('content.employee-document.personal-document', compact('identify_number', 'identity_number'));
    }
}
