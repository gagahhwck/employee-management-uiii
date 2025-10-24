<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonalEmployeeDocumentController extends Controller
{
  public function index()
    {
      $data = session('user');
      $identify_number = $data->mapping_employee_user->employee->identity_card_number;
      $response = json_decode(http_request('get', config('api.ema') . '/20764598aa9148dd2e81dff88ab7e247/' . $identify_number, request()->all()))->Data;
      return view('content.employee-document.personal-document', compact('response','identify_number'));
    }
}
