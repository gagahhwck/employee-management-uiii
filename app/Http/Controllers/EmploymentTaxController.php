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
      if (!request()->has('periode_penggajian_id')) {
          return redirect()->route('tax.configure-tax')->with('error', 'Periode Penggajian tidak ditemukan.');
      } else {
        $columns = json_decode(http_request('get', '/tabel-penggajian-matrix', array_merge(['periode_penggajian_id' => request('periode_penggajian_id')])))->data;
        $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id')]], request()->all())));
        return view('content.tax.check-tax', compact('columns','response'));
      }
    }

    public function approval_tax()
    {
        if (!request()->has('periode_penggajian_id')) {
            return redirect()->route('home')->with('error', 'Periode Penggajian required.');
        } else {
          $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id')], 'get_all' => 'true'], request()->all())));
          return view('content.tax.approval-tax', compact('response'));
        }
    }

    public function blast_slip()
    {
        if (request()->has('periode_penggajian_id')) {
            $response = json_decode(http_request('get', '/penggajian', array_merge(['include' => 'gaji', 'filters' => ['periode_penggajian_id' => request('periode_penggajian_id')], 'get_all' => 'true'], request()->all())));
            $total_data = count($response->data);
            $filter_send = array_filter($response->data, function($item) {
                return $item->status == 8;
            });
            $total_send = count($filter_send);
            $approve = false;
            if ($total_data == $total_send) {
                $approve = true;
            }  else {
                $approve = false;
            }
            return view('content.tax.blast-slip', compact('response','approve'));
        }
      return view('content.tax.blast-slip');
    }
}
