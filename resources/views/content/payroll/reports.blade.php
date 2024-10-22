@extends('layouts/layoutMaster')
@section('title', lang('Reports').' '.lang('Payroll'))

@section('vendor-style')

@endsection

@section('vendor-script')

@endsection

@section('page-style')

@endsection

@section('page-script')

@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Payroll Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Reports') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Reports').' '.lang('Payroll') }}</h5>
    </div>
    <div>
      <button class="btn btn-secondary">{{ lang('Import') }}</button>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Periode</th>
            <th>Tanggal Pembayaran</th>
            <th>Jumlah Pegawai</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="text-center" colspan="5">{{ lang('No Data Available') }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
