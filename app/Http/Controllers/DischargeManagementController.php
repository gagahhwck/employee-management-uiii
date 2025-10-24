<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DischargeManagementController extends Controller
{
    public function index()
    {
      $classification = json_decode(http_request('get', config('api.ema') . '/8d8a35533d087bfce2ff5c2a77f0a7f4', request()->all()));
      $discharge = json_decode(http_request('get', config('api.ema') . '/fe2cc71d11bac0895bf4239e055d7faf/0/1', request()->all()));
      $classification_details = json_decode(http_request('get', config('api.ema') . '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1', request()->all()));
      $functional_positions = json_decode(http_request('get', config('api.ema') . '/79663a73db8d080be13ee387c057585d/0/0/1', request()->all()));
      $positions = json_decode(http_request('get', config('api.ema') . '/3dc0984f96abc8947f046c225c87e47e/0/0/0/0/1', request()->all()));
      $response = json_decode(http_request('get', config('api.ema') . '/797a13a2e4c1d77b274d532f6b14a14c', request()->all()));
      return view('content.discharge.index', compact('response', 'classification', 'discharge', 'classification_details', 'functional_positions', 'positions'));
    }

    public function personal_discharge()
    {
      $employeeidentitynumber = session('user')->mapping_employee_user->employee_identity_number;
      $response = json_decode(http_request('get', config('api.ema') . '/f4b3f1053a39eea1e4b15730df9f56c0/'.$employeeidentitynumber, request()->all()));
      return view('content.discharge.personal', compact('response', 'employeeidentitynumber'));
    }

    public function history()
    {
      $classification = json_decode(http_request('get', config('api.ema') . '/8d8a35533d087bfce2ff5c2a77f0a7f4', request()->all()));
      $discharge = json_decode(http_request('get', config('api.ema') . '/fe2cc71d11bac0895bf4239e055d7faf/0/1', request()->all()));
      $classification_details = json_decode(http_request('get', config('api.ema') . '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1', request()->all()));
      $functional_positions = json_decode(http_request('get', config('api.ema') . '/79663a73db8d080be13ee387c057585d/0/0/1', request()->all()));
      $positions = json_decode(http_request('get', config('api.ema') . '/3dc0984f96abc8947f046c225c87e47e/0/0/0/0/1', request()->all()));
      $response = json_decode(http_request('get', config('api.ema') . '/f4b3f1053a39eea1e4b15730df9f56c0', request()->all()));
      return view('content.discharge.history', compact('response', 'classification', 'discharge', 'classification_details', 'functional_positions', 'positions'));
    }
}
