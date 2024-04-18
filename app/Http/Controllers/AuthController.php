<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function index()
    {
        $token = request('ict');
        $response = json_decode(Http::withOptions(['verify' => false])->withHeaders(['key' => config('setting.api_key')])->withToken($token)->get(config('setting.api_url') . '/profile', ['log_name' => config('app.name')])->getBody());
        if (isset($response->data)) {
            session(['token' => $token]);
            session(['user' => $response->data]);
            // if (hasRole('Admin OKH')) {
            //   $redirect = route('home');
            // } else {
            //   $redirect = route('employee-data.personal');
            // }
            return redirect('/performance-reports')->with('success', 'Welcome Back, ' . session('user')->name);
        }
        return redirect(config('app_link.sso') . '/login?redirect=' . url('/login'));
    }

    public function reset_session(Request $request)
    {
      $response = json_decode(Http::withOptions(['verify' => false])->withHeaders(['key' => config('setting.api_key')])->withToken(session('token'))->get(config('setting.api_url') . '/profile', ['log_name' => config('app.name')])->getBody());
      if (isset($response->data)) {
          session(['user' => $response->data]);
        }
        // if (hasRole('Admin OKH')) {
        //   $redirect = route('home');
        // } else {
        //   $redirect = route('employee-data.personal');
        // }
        return redirect('/performance-reports')->with('success', 'Welcome Back, ' . session('user')->name);
    }

    public function logout(Request $request)
    {
        $redirect = sso(config('app_link.sso') . '/logout-sso') . '&redirect=' . url('/login');
        session()->flush();
        return redirect($redirect);
    }
}
