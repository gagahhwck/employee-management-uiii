@extends('layouts/layoutMaster')
@section('title', lang('Detail').' '.lang('report').' '. $response->data[0]->periode_penggajian->keterangan)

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
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.reports') }}">{{ lang('Reports') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail').' - '. $response->data[0]->periode_penggajian->keterangan}}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Detail').' - '.$response->data[0]->periode_penggajian->keterangan }}</h5>
    </div>
    <div></div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>{{ lang('Employee').' & '.lang('Inpassing') }}</th>
            <th>{{ lang('Position') }}</th>
            <th>{{ lang('Income') }}</th>
            <th>{{ lang('Deduction') }}</th>
            <th>{{ lang('Total') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($response->data as $item)
          <tr>
            <td>{{ no($response,$loop) }}</td>
            <td>{{ $item->nama.' - '.$item->golongan }}</td>
            <td>{{ $item->jabatan }}</td>
            <td>{{ '-' }}</td>
            <td>{{ '-' }}</td>
            <td>{{ '-' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
