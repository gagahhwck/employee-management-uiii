<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagementEmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b', request()->all()))->Data;
        return view('content.employees.index', compact('response'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('content.employees.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
      $data = json_decode(http_request('get', '/77a5b48a29591d1639eb4d02ed7fc07b/'.$id, request()->all()))->Data[0];
      $address = json_decode(http_request('get', '/5b3b899da475e8e90ba819b93b8000ed/'. $id, request()->all()))->Data;
      $contacts = json_decode(http_request('get', '/8386c04d4c9a631ead065bf69e16227f/'. $id, request()->all()))->Data;
      $educations = json_decode(http_request('get', '/2e029f22248e8141d6cdb669198d51be/'. $id, request()->all()))->Data;
      // $education_documents = json_decode(http_request('get', '/4d445686022c1896439b81fd6fb2a6c5/'. $id, request()->all()))->Data;
      return view('content.employees.edit',compact('data', 'address','contacts','educations'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
