<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotifyEmployeeController extends Controller
{
    public function index(Request $request)
    {
      return view('content.notify-employee.index');
    }
}
