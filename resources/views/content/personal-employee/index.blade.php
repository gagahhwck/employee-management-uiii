@extends('layouts.layoutMaster')
@section('title', lang('Employee Personal Data'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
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
      <a href="javascript:void(0);">{{ lang('Employee Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Personal Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row mb-5">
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
      <div class="col-md-4 text-end">
        @permission('ema.personal-data-cv')
        {{-- <a href="{{ route('data-pribadi-pegawai.show', $personal->identity_card_number) }}" data-bs-toggle="tooltip" title="Open CV">
          <i class="text-primary fas fa-file fa-xl me-3"></i>
        </a> --}}
        @endpermission
        @permission('ema.personal-data-edit')
        <a href="{{ route('data-pribadi-pegawai.edit', $personal->identity_card_number) }}" data-bs-toggle="tooltip" title="Edit Personal Data">
          <i class="text-warning fas fa-user-edit fa-xl me-3"></i>
        </a>
        @endpermission
      </div>
    </div>
    <hr>
    <div class="d-flex justify-content-between px-5 py">
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
        <i class="fa-solid fa-cake-candles fa-2xl"></i>
        <p class="fs-normal my-2">{{ $personal->age ? $personal->age .' '. strtoupper(lang('Years')) : '-'}}</p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Status') }}">
        <i class="fa-solid fa-users fa-2xl"></i>
        <p class="fs-normal my-2">{{ $personal->employment_status_history?->employment_category?->detail_name ?? '-' }}</p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Graduate') }}">
        <i class="fa-solid fa-user-graduate fa-2xl"></i>
        <p class="fs-normal my-2">{{ $personal->education_history ? $personal->education_history->school->name .' - '. strtoupper($personal->education_history->education_program->program_name) : '' }}</p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Inpassing') }}">
        <i class="fa-solid fa-ranking-star fa-2xl"></i>
        <p class="fs-normal my-2">{{ $personal->employment_rank_function_history?->employment_rank ? $personal->employment_rank_function_history->employment_rank->detail_name.' - '.$personal->employment_rank_function_history->employment_rank->group : '-'  }}</p>
      </div>
    </div>
    <hr class="border-bottom border-1">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-personal-data">{{ lang('Personal Data') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-contact">{{ lang('Contact') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-education">{{ lang('Education') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-bank-account">{{ lang('Bank Account') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-family">{{ lang('Family') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-personal-data" role="tabpanel">
          @include('content.personal-employee.tabs.personal-data')
        </div>
        <div class="tab-pane fade" id="navs-contact" role="tabpanel">
          @include('content.personal-employee.tabs.contact-data')
        </div>
        <div class="tab-pane fade" id="navs-education" role="tabpanel">
          @include('content.personal-employee.tabs.education-data')
        </div>
        <div class="tab-pane fade" id="navs-bank-account" role="tabpanel">
          @include('content.personal-employee.tabs.bank-account-data')
        </div>
        <div class="tab-pane fade" id="navs-family" role="tabpanel">
          @include('content.personal-employee.tabs.family-data')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
