<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentTaxController extends Controller
{
    public function index()
    {
        return view('content.tax.index');
    }

    public function check_tax()
    {
      return view('content.tax.check-tax');
    }
}
