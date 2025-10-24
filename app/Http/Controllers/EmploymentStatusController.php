<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmploymentStatusController extends Controller
{
    public function data_status()
    {
      $data = session('user');

      #GetEmploymentStatus
      $employment_status_response = json_decode(http_request('get', config('api.ema') . '/b26a98ce2dcf27a19d94ffc201d1b328/', request()->all()));
      $employment_status = isset($employment_status_response->data) ? $employment_status_response->data : [];

      #GetEmploymentFunction
      $academic_position_response = json_decode(http_request('get', config('api.ema') . '/79663a73db8d080be13ee387c057585d/', request()->all()));
      $academic_position = isset($academic_position_response->data) ? $academic_position_response->data : [];

      #GetEmploymentRankFunction
      $inpassing_response = json_decode(http_request('get', config('api.ema') . '/06142ac7337f51ef376672a4ffc45338/', request()->all()));
      $inpassing = isset($inpassing_response->data) ? $inpassing_response->data : [];

      return view('content.employment-status.data-status', compact('employment_status', 'academic_position', 'inpassing'));
    }

    public function manage_status()
    {
      $response = json_decode(http_request('get', config('api.ema') . '/0af289f54a30afab09fccb91db68ec8e/', request()->all()))->data;
      return view('content.employment-status.kelola-status', compact('response'));
    }

    public function detail_status($employee_indentity)
    {
      $personal = json_decode(http_request('get', config('api.ema') . '/77a5b48a29591d1639eb4d02ed7fc07b/'.$employee_indentity, request()->all()))->Data[0];
      $graduate = json_decode(http_request('get', config('api.ema') . '/2e029f22248e8141d6cdb669198d51be/'.$employee_indentity, request()->all()))->Data;
      $graduate = isset($graduate[0]) ? $graduate[0] : null;
      $rank = json_decode(http_request('get', config('api.ema') . '/1267c0a33266014b441ba9121a65a86d/'. $employee_indentity, request()->all()))->data; // GetEmploymentRankFunctionHistoryActive
      $rank = isset($rank[0]) ? $rank[0] : null;
      $rank_histories = json_decode(http_request('get', config('api.ema') . '/af242c955b79a62d78df57ea84168e42/'. $employee_indentity, request()->all()))->data;
      $clasifications = json_decode(http_request('get', config('api.ema') . '/d07209edfe3cc7eff70dee0985469658/'. $employee_indentity .'/0', request()->all()))->data;
      $functionals = json_decode(http_request('get', config('api.ema') . '/97e741e5c02ee4098ed4cf5c5cabbd01/'. $employee_indentity, request()->all()))->data;
      return view('content.employment-status.detail-status', compact('personal','graduate','rank','rank_histories','clasifications','functionals'));
    }

    public function approval_history()
    {
      $status_histories = json_decode(http_request('get', config('api.ema') . '/5238d2d5b7006fa1f8b433b2fc1dd199/0/0', request()->all()))->data;
      return view('content.employment-status.approval-status',compact('status_histories'));
    }

    public function employee_status()
    {
      $data = session('user')->mapping_employee_user->employee->identity_card_number;
      $personal = json_decode(http_request('get', config('api.ema') . '/77a5b48a29591d1639eb4d02ed7fc07b/'.$data, request()->all()))->Data[0];
      $graduate = json_decode(http_request('get', config('api.ema') . '/2e029f22248e8141d6cdb669198d51be/'.$data, request()->all()))->Data;
      $graduate = isset($graduate[0]) ? $graduate[0] : null;
      $rank = json_decode(http_request('get', config('api.ema') . '/1267c0a33266014b441ba9121a65a86d/'. $data, request()->all()))->data; // GetEmploymentRankFunctionHistoryActive
      $rank = isset($rank[0]) ? $rank[0] : null;
      $rank_histories = json_decode(http_request('get', config('api.ema') . '/af242c955b79a62d78df57ea84168e42/'. $data, request()->all()))->data;
      $clasifications = json_decode(http_request('get', config('api.ema') . '/d07209edfe3cc7eff70dee0985469658/'. $data .'/0', request()->all()))->data;
      $functionals = json_decode(http_request('get', config('api.ema') . '/97e741e5c02ee4098ed4cf5c5cabbd01/'. $data .'/0/0', request()->all()))->data;
      return view('content.employment-status.personal-status', compact('personal','graduate','rank','rank_histories','clasifications', 'functionals'));
    }
}
