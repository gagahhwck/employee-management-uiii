@extends('layouts.layoutMaster')

@section('title', lang('Employee Performance Plan'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js')}}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 120px; /* adjust as needed */
    height: 120px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }

  .custom-gap {
    gap: 10rem;
    border-bottom: 1px solid #e3e3e3;
    margin-bottom: 10px;
  }
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    $('#addPerformancePlan').on('click', function() {
      $('#EperformancePlanModal').modal('show');
    });

    $('#bs-datepicker-daterange').daterangepicker({
      todayHighlight: true,
      
    });
  })
</script>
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
@include('content.e-performance.profile')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">{{ lang('Employee Performance Plan') }}</h5>
  <div class="d-flex align-items-center gap-3">
    <div>
      <label class="form-label">{{ lang('Periode') }}</label>
      <select class="form-select">
        <option>{{ lang('All') }}</option>
      </select>
    </div>
    <div>
      <label class="form-label">{{ lang('Status') }}</label>
      <select class="form-select">
        <option>{{ lang('All') }}</option>
      </select>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2 mt-3" type="button" id="addPerformancePlan">
      <i class="fas fa-plus"></i>
      {{ lang('Add Performance Period') }}
    </button>
  </div>
</div>
<div class="card">
  <div class="card-body">
    <div class="d-flex custom-gap">
      <div>
        <label class="form-label">{{ lang('Periode') }}</label>
        <p class="text-primary">1 January 2025 - 30 June 2025</p>
      </div>
      <div>
        <label class="form-label">{{ lang('Approach') }}</label>
        <p class="text-primary">{{ lang('Quantitative') }}</p>
      </div>
      <div>
        <label class="form-label">{{ lang('Status') }}</label>
        <p class="text-warning">{{ lang('Pending') }}</p>
      </div>
    </div>
    <div class="d-flex">
      <div>
        <a href="{{ route('performance-reports.e-performance.detail-plan') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-info-circle me-2"></i>{{ lang('Detail') }}</a>
        <a href="{{ route('performance-reports.e-performance.matrix-role-result') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-chart-bar me-2"></i>{{ lang('Role Result Matrix') }}</a>
        @if (!empty($personal->position_history->position->position_children) || !empty($personal->position_structural_history->position_children))
          <a href="{{ route('performance-reports.e-performance.team-plan') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-users me-2"></i>{{ lang('Team Plans') }}</a>
        @endif
        <a href="{{ route('performance-reports.e-performance.assessments') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-star me-2"></i>{{ lang('Assessments') }}</a>
      </div>
      <div class="ms-auto">
        <button class="btn btn-sm btn-warning me-md-3"><i class="fas fa-pen-to-square me-2"></i>{{ lang('Edit') }}</button>
        <button class="btn btn-sm btn-danger"><i class="fas fa-trash me-2"></i>{{ lang('Delete') }}</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="EperformancePlanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <form id="formPerformancePlan" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Add Periode') }}</h5>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Periode Plan') }} <span class="text-danger">*</span></label>
            <div class="input-group input-daterange" id="bs-datepicker-daterange">
              <input type="text" id="dateRangePicker" placeholder="MM/DD/YYYY" class="form-control" />
              <span class="input-group-text">to</span>
              <input type="text" placeholder="MM/DD/YYYY" class="form-control" />
            </div>
            <div class="invalid-feedback"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Approach') }} <span class="text-danger">*</span></label>
            <select class="form-select">
              <option value="">{{ lang('Select Approach') }}</option>
              <option value="1">{{ lang('Quantitative') }}</option>
              <option value="2">{{ lang('Qualitative') }}</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn-maritime">{{ lang('Submit') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
