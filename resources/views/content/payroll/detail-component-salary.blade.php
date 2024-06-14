@extends('layouts/layoutMaster')
@section('title', lang('Employee Component'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    table_datatable('#table-pendapatan');
    table_datatable('#table-potongan');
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
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.setup-payroll') }}">{{ lang('Setup Payroll') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.detail-payroll', $penggajian->periode_penggajian_id) }}">{{ lang('Detail Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail Components') .' '. $penggajian->nama }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
    <h5>{{ lang('Income Component') }}</h5>
  </div>
  <div class="card-body">
    <table class="table table-bordered" id="table-pendapatan">
      <thead class="table-dark">
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('Slip Number') }}</th>
          <th>{{ lang('NRP') }}</th>
          <th>{{ lang('Fullname') }}</th>
          <th>{{ lang('Position') }}</th>
          <th>{{ lang('Status') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($pendapatan as $item)

        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
