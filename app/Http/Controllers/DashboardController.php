<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $response = json_decode(http_request('get', '/presents', array_merge(['include' => 'user.mapping_employee_user.employment_status_history,present_status'],$request->all())));
        $kgbs = json_decode(http_request('get', '/setting-gaji-will-expired', array_merge(['include' => 'user.mapping_employee_user.employee,pendapatan','get_all' => 'true'], $request->all())));
        $educations = json_decode(http_request('get', '/f86412702842aef491ddbe6614ba075a', request()->all()))->Data;
        $banks = json_decode(http_request('get', '/b0112fd8319adb32dd627a46f272eca9', request()->all()))->Data;
        $martials = json_decode(http_request('get', '/0a82b6c39cdebe530c570701b3276847', request()->all()))->Data;
        $families = json_decode(http_request('get', '/faf1eab46f1bca6cd4e5e301003a0196', request()->all()))->Data;
        return view('content.dashboard.home', compact('response', 'kgbs', 'educations', 'banks', 'martials', 'families'));
    }
}
