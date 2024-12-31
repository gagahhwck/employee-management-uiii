@extends('layouts/layoutMaster')

@section('title', lang('Employee Attendance'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .pdf-body {
            background-image: url('/assets/img/loading.gif');
            background-repeat: no-repeat;
            background-position: center;
        }
    </style>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {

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
      <a href="javascript:void(0);">{{ lang('Employee Attendance') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="javascript:void(0);">{{ lang('Attendance') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
    <h5>
      {{ lang('Attendance') }}
  </h5>
  </div>
  <div class="card-body">
    <form class="mb-4">
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">{{ lang('Date') }}</label>
        <div class="col-sm-10">
          <input type="date" class="form-control" name="date" id="date" value="{{ request('date', date('Y-m-d')) }}">
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">{{ lang('Search') }}</label>
        <div class="col-sm-10">
          <input type="search" class="form-control" name="q" id="q" placeholder="Search ..." value="{{ request('q') }}">
        </div>
      </div>
      <div class="text-end">
          <button class="btn btn-outline-primary btn-loading" type="submit" style="z-index: 0;">
              <i class="fas fa-search"></i>
          </button>
          <a target="_blank" href="{{ route('attendance.excel-users') }}?date={{ request('date', date('Y-m-d')) }}&present_status_id={{ request('present_status_id') }}" class="btn btn-success {{ $response->data == 0 ? 'disabled' : '' }}" data-toggle="tooltip" title="Export Excel"><i class="fas fa-download"></i></a>
          <a href="" class="btn btn-outline-info btn-loading" data-toggle="tooltip" title="Reset"><i class="fas fa-undo"></i></a>
      </div>
    </form>
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover" >
          <thead>
              <tr>
                  <th>{{ lang('NRP') }}</th>
                  <th>{{ lang('Name') }}</th>
                  <th><a class="th-link text-body" href="#" data-sort="present_status_id">{{ lang('Status') }}</a></th>
                  <th><a class="th-link text-body" href="#" data-sort="check_in">{{ lang('Check In') }}</a></th>
                  <th><a class="th-link text-body" href="#" data-sort="check_out">{{ lang('Check Out') }}</a></th>
                  <th>{{ lang('Working Hours') }}</th>
              </tr>
          </thead>
          <tbody>
              @forelse ($response->data as $present)
                  <tr>
                      <td><a href="{{ $present->user ? route('presents.user', $present->user->username) : '' }}">{{ $present->user->mapping_employee_user?->employment_status_history?->employee_identify_number ?? '-' }}</a></td>
                      <td>{{ $present->user?->name ?? '-' }}</td>
                      <td>{{ $present->present_status->name }}</td>
                      @if ($present->check_in)
                          <td>{{ date('H:i:s', strtotime($present->check_in)) }}</td>
                      @else
                          <td>-</td>
                      @endif
                      @if($present->check_out)
                          <td>{{ date('H:i:s', strtotime($present->check_out)) }}</td>
                          <td>{{ $present->working_hours_frmtd }}</td>
                      @else
                          <td>-</td>
                          <td>-</td>
                      @endif
                  </tr>
              @empty
                  <tr>
                      <td colspan="6" class="text-center">{{ lang('No Data Available') }}</td>
                  </tr>
              @endforelse
          </tbody>
      </table>
    </div>
    <div class="card-footer">
      @include('_partials.pagination', ['paginator' => $response])
    </div>
  </div>
</div>
@endsection
