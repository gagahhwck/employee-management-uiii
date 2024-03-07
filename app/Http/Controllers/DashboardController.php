<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
      // dd(session('user'));
        return view('content.dashboard.index');
    }
}
