<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagementDocumentTypeController extends Controller
{
    public function document_types()
    {
      return view('content.document-type.document-types');
    }

    public function document_support_types()
    {
      return view('content.document-type.document-support-types');
    }
}
