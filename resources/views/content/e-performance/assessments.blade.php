@extends('layouts.layoutMaster')

@section('title', lang('Performance Assessments'))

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
    <li class="breadcrumb-item">
      <a href="{{ route('performance-reports.e-performance.individual') }}">{{ lang('Employee Performance Plan') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('performance-reports.e-performance.assessments') }}">{{ lang('Performance Assessments') }}</a>
    </li>
  </ol>
</nav>
@include('content.e-performance.profile')
<div class="card">
  <div class="card-body">
    <h5 class="text-center">{{ lang('Employee Performance Target Assessment') }}</h5>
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
    <div class="d-flex align-items-center custom-gap">
      <div class="mb-3">
        <button class="btn btn-sm btn-primary me-md-3" id="addPerformancePlan"><i class="fas fa-plus me-2"></i>{{ lang('Add Evaluation Period') }}</button>
      </div>
      <div class="ms-auto mb-2">
        <label class="form-label">{{ lang('Periode') }}</label>
        <select class="form-select" name="" id="">
          <option>{{ lang('All') }}</option>
          <option>{{ lang('Triwulan I') }}</option>
          <option>{{ lang('Triwulan II') }}</option>
          <option>{{ lang('Triwulan III') }}</option>
          <option>{{ lang('Triwulan IV') }}</option>
        </select>
      </div>
    </div>
    <table class="table table-bordered mb-3">
      <thead class="text-center align-middle table-maritime">
        <tr>
          <th class="px-2" style="width: 20px;">{{ lang('No') }}</th>
          <th class="px-2">{{ lang('Period') }}</th>
          <th class="px-2">{{ lang('Supervisor') }}</th>
          <th class="px-2">{{ lang('Work Performance') }}</th>
          <th class="px-2">{{ lang('Work Behavior') }}</th>
          <th class="px-2">{{ lang('SKP Score') }}</th>
          <th class="px-2">{{ lang('Organizational Achievements') }}</th>
          <th class="px-2">{{ lang('Actions') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="px-2 text-center">1</td>
          <td class="px-2">Quartal I</td>
          <td class="px-2">Yanuar Firdaus Arie Wibowo</td>
          <td class="px-2">Sesuai</td>
          <td class="px-2">Sesuai</td>
          <td class="px-2">Baik</td>
          <td class="px-2">Baik</td>
          <td class="text-center px-2" style="width: 130px;">
            <button class="btn px-1"><i class="text-info fas fa-info-circle"></i></button>
            <button class="btn px-1"><i class="text-dark fas fa-print"></i></button>
            <button class="btn px-1"><i class="text-warning fas fa-pen-to-square"></i></button>
            <button class="btn px-1"><i class="text-danger fas fa-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="EperformancePlanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <form id="formPerformancePlan" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Add Employee Performance Plan') }}</h5>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Periode Plan') }} <span class="text-danger">*</span></label>
            <div class="d-flex gap-2">
              <div class="w-100">
                <small>{{ lang('Start Date') }}</small>
                <input type="text" class="form-control">
              </div>
              <div class="w-100">
                <small>{{ lang('End Date') }}</small>
                <input type="text" class="form-control">
              </div>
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
