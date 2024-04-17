<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeDataApprovalController extends Controller
{
  public function index()
  {
    if (hasPermission('old-admin-sdm')) {
      $data = session('user');
      $identify_number = $data->mapping_employee_user->employee->identity_card_number;
      $educations = json_decode(http_request('get', '/f86412702842aef491ddbe6614ba075a/'.$identify_number, request()->all()))->Data;
      $banks = json_decode(http_request('get', '/b0112fd8319adb32dd627a46f272eca9/'.$identify_number, request()->all()))->Data;
      $martial = json_decode(http_request('get', '/0a82b6c39cdebe530c570701b3276847/'.$identify_number, request()->all()))->Data;
      $family = json_decode(http_request('get', '/faf1eab46f1bca6cd4e5e301003a0196/'.$identify_number, request()->all()))->Data;
      return view('content.employee-data-approval.index', compact('educations','banks','martial','family'));
    }
    return view('errors.403');
  }
}
