@extends('layouts.layoutMaster')

@section('title', lang('Manage Employees SSO'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 180px; /* adjust as needed */
    height: 180px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }
</style>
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
      <a href="javascript:void(0)">{{ lang('Performance Reports') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('performance-reports.e-performance.individual') }}">{{ lang('E-Performance') }}</a>
    </li>
  </ol>
</nav>
<div class="card mb-3">
  <div class="card-body">
    <div class="row">
      <div class="col-md-2 text-center">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p class="mb-0">{{ $personal->employment_status_history?->employee_identify_number ?? '-' }}</p>
        <p class="mb-0">{{ $personal->position_history?->position?->detail_name ?? lang('No Position') }}</p>
        <p class="mb-0 fw-bold">{{ $personal->position_structural_history ? '*'.$personal->position_structural_history?->position?->detail_name ?? lang('No Structural Position') : lang('No Structural Position') }}</p>
        <p class="mb-0">{{ $personal->position_delegation_history ? ($personal->position_delegation_history?->position_type?->abbreviation .' - '. $personal->position_delegation_history?->position?->detail_name) ?? lang('No Delegation Position') : lang('No Delegation Position') }}</p>
        <div class="row mb-2">
          <div class="col">
            <div class="d-inline-block">
              {{ $personal->employment_status_history?->employment_status?->detail_name ?? '-' }}
              <a href="{{ route('employment-status.employee-status') }}" target="_blank">{{ lang('Show History') }}</a>
            </div>
          </div>
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-header justify-content-between align-items-lg-center">
    <div>
      <h5>{{ lang('E-Performance') }}</h5>
    </div>
    <div></div>
  </div>
  <div class="card-body">

  </div>
</div>
@endsection
