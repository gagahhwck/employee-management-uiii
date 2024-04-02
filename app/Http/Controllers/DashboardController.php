<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
      if (hasPermission('old-admin-sdm')) {
        $response = json_decode(http_request('get', '/presents', $request->all()));
        return view('content.dashboard.index', compact('response'));
      }
      return redirect()->route('employee-data.personal');
    }
}
