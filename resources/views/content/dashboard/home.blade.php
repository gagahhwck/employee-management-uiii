@extends('layouts/layoutMaster')
@section('title', lang('Home'))

@section('vendor-style')

@endsection

@section('vendor-script')
@endsection

@section('page-script')
<script>
  sortable();
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item active">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
  </ol>
</nav>
<div class="card mb-3">
    <div class="card-body">
      <span class="fs-3">Welcome to Employee Application</span>
      <p style="text-align:justify ">Application to manage main data for Education Staff and Lecturer employees at the Indonesian International Islamic University. This application includes personal data, employee work location, employment status, personal documents, filling in daily performance reports, and submitting leave and official travel documents. To use this application, we will immediately enter the method.</p>
    </div>
</div>
{{-- <div class="card">
  <div class="card-body">

  </div>
</div> --}}
@endsection
