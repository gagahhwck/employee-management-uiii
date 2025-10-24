<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagementDocumentTypeController extends Controller
{
    public function document_types()
    {
      $response = json_decode(http_request('get', config('api.ema') . '/6e0a2791ef2515a50a5e2d76c2ad84c6', request()->all()));
      return view('content.document-type.document-types', compact('response'));
    }

    public function document_support_types()
    {
      $response = json_decode(http_request('get', config('api.ema') . '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/5', request()->all()));
      return view('content.document-type.document-support-types', compact('response'));
    }
}
