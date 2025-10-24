<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;

class ActivityController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'attachment' => ['nullable', 'file', 'mimes:pdf', 'max:8048'],
        ]);
        $response = http_request('post', config('api.lkh') . '/activities', $request->all(), $request->files);
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }
}
