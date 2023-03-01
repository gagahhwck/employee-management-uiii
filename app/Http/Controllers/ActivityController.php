<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $response = http_request('post', '/activities', $request->all(), $request->files);
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $response = http_request('delete', '/activities/' . $id)->json();
        return back()->with($response['success'] ? 'success' : 'error', $response['message']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy_attachment($id)
    {
        $response = http_request('delete', '/activities/' . $id . '/attachment')->json();
        return back()->with($response['success'] ? 'success' : 'error', $response['message']);
    }
}
