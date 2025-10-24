<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResetDeviceController extends Controller
{
  public function index()
  {
    $response = json_decode(http_request('get', config('api.gw') . '/reset-device', array_merge(['include' => 'user.mapping_employee_user.employee.employment_status_history'],request()->all())));
    return view('content.reset-device.index',compact('response'));
  }

  public function store(Request $request)
    {
        $old_device = null;
        if (session('user')->cookie_device) {
            preg_match('/\(.*?\)/i', session('user')->cookie_device, $matches);
            $old_device = preg_replace('/(Android|OS)\s[0-9_;]+\s/i', '', $matches[0]);
        }

        preg_match('/\(.*?\)/i', request()->userAgent(), $matches);
        $new_device = preg_replace('/(Android|OS)\s[0-9_;]+\s/i', '', $matches[0]);
        $cookie_device_to_register = $new_device . ' ' . session('user')->username . ' UI3';

        setcookie('device', $cookie_device_to_register, time() + (10 * 365 * 24 * 60 * 60));

        $response = json_decode(http_request('post', config('api.gw') . '/reset-device', [
            'cookie_device_to_register' => $cookie_device_to_register,
            'old_device' => $old_device,
            'new_device' => $new_device,
        ]));

        $user = json_decode(http_request('get', config('api.gw') . '/profile')->getBody());
        session(['user' => $user->data]);

        return redirect()->back()->with($response->success ? 'success' : 'error', $response->message);
    }
}
