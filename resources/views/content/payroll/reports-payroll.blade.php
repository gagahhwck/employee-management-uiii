@extends('layouts/layoutMaster')

@section('title', 'Manage Payroll')

@section('vendor-style')

@endsection

@section('vendor-script')

@endsection

@section('page-style')
    <style>
    </style>
@endsection

@section('page-script')
    <script>
      $('document').ready(function(){
        table_datatable('#table-payroll');
      });
    </script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Reports Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    ini buat laporan :)
  </div>
</div>
@endsection
