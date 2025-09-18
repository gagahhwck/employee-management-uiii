<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeDataApprovalController extends Controller
{
  public function index()
  {
    return view('content.employee-data-approval.index');
  }
}
