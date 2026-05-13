<?php

namespace App\Http\Controllers;

class EmploymentTaxController extends Controller
{
    public function index()
    {
        return view('content.tax.index');
    }

    public function approval_tax()
    {
        return view('content.tax.approval-tax');
    }

    public function blast_slip()
    {
      return view('content.tax.blast-slip');
    }
}
