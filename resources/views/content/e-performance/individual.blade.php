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
    const personalEmployee = @json($personal);
    const supervisorEmployee = @json($supervisor);
    console.log(personalEmployee);
    
    function getQuarterEndDate(date) {
      const month = date.getMonth();
      const year = date.getFullYear();

      // Q1: Jan-Mar, Q2: Apr-Jun, Q3: Jul-Sep, Q4: Oct-Dec$
      if (month <= 2) {
        return new Date(year, 2, 31);
      }
      if (month <= 5) {
        return new Date(year, 5, 30);
      }
      if (month <= 8) {
        return new Date(year, 8, 30);
      }
      return new Date(year, 11, 31);
    }

    function getQuarterLabel(date) {
      const month = date.getMonth();
      if (month <= 2) return 'Q1 (Januari - Maret)';
      if (month <= 5) return 'Q2 (April - Juni)';
      if (month <= 8) return 'Q3 (Juli - September)';
      return 'Q4 (Oktober - Desember)';
    }

    $('#bs-datepicker-daterange').datepicker({
      todayHighlight: true,
      format: 'dd/mm/yyyy',
    });

    $('#addPerformancePlan').on('click', function() {
      $('.employeeNameInfo').text(personalEmployee.fullname);
      $('.superVisorNameInfo').text(supervisorEmployee.fullname);
      $('.employeeNrpInfo').text(personalEmployee.employment_status_history.employee_identify_number ?? `{{ lang('No NRP') }}`);
      $('.employeePositionInfo').text(personalEmployee.position_structural_history?.position?.detail_name ?? personalEmployee.position_history?.position?.detail_name ?? `{{ lang('No Position') }}`);
      $('.employeeWorkLocationInfo').text(personalEmployee.position_structural_history?.position?.work_location?.detail_name ?? personalEmployee.position_history?.position?.work_location?.detail_name ?? `{{ lang('No Work Location') }}`);
      $('.employeeRankInfo').text(personalEmployee.employment_rank_function_history?.employment_rank?.group ?? `{{ lang('No Rank') }}`)
      $('.modal-title').text("{{ lang('Add Periode') }}");
      $('#EperformancePlanModal').modal('show');
    });

    $('.edit-performance-plan').click(function(){
      $('.modal-title').text(`{{ lang('Edit Periode') }}`);
      $('#EperformancePlanModal').modal('show');
    });

    $('#formPerformancePlan').on('submit', function(e) {
      e.preventDefault();
      $('#EperformancePlanModal').modal('hide');
      Swal.fire({
        title: `{{ lang('Success') }}`,
        text: `{{ lang('Performance plan Successfully updated') }}`,
        icon: 'success',
       });
    });

    $('.delete-performance-plan').on('click', function() {
      Swal.fire({
        title: `{{ lang('Delete Performance Plan?') }}`,
        text: `{{ lang('Performance Plan permanently deleted. Are you sure?') }}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: `{{ lang('Delete') }}`,
        cancelButtonText: `{{ lang('Cancel') }}`
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: `{{ lang('Deleted!') }}`,
            text: `{{ lang('The performance plan has been deleted.') }}`,
            icon: 'success',
          });
        }
      });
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
  <h5 class="mb-0">{{ lang('List of Employee Performance Targets') }}</h5>
  <div class="d-flex align-items-center gap-3">
    <div>
      <label class="form-label">{{ lang('Period') }}</label>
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
        <label class="form-label">{{ lang('Period') }}</label>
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
        <a href="{{ route('performance-reports.e-performance.detail-plan') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-info-circle me-2"></i>{{ lang('Details') }}</a>
        <a href="{{ route('performance-reports.e-performance.matrix-role-result') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-chart-bar me-2"></i>{{ lang('Role-Outcome Matrix') }}</a>
        @if (!empty($personal->position_history->position->position_children) || !empty($personal->position_structural_history->position->position_children))
          <a href="{{ route('performance-reports.e-performance.team-plan') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-users me-2"></i>{{ lang('Subordinate Performance Targets') }}</a>
        @endif
        <a href="{{ route('performance-reports.e-performance.assessments') }}" class="btn btn-sm btn-primary me-md-3"><i class="fas fa-star me-2"></i>{{ lang('Evaluation') }}</a>
      </div>
      <div class="ms-auto">
        <button class="btn btn-sm btn-warning me-md-3 edit-performance-plan"><i class="fas fa-pen-to-square me-2"></i>{{ lang('Edit') }}</button>
        <button class="btn btn-sm btn-danger delete-performance-plan" type="button"><i class="fas fa-trash me-2"></i>{{ lang('Delete') }}</button>
      </div>
    </div>
  </div>
</div>
<div class="d-flex justify-content-between align-items-center gap-3 mt-4">
  <div>
    <span class="me-3">{{ lang('Page') }} 1 of 10</span>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-sm btn-secondary"><i class="fas fa-angle-left"></i></button>
    <nav aria-label="Page navigation">
      <ul class="pagination mb-0">
        <li class="page-item active"><a class="page-link btn-primary" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item"><a class="page-link" href="#">...</a></li>
        <li class="page-item"><a class="page-link" href="#">10</a></li>
      </ul>
    </nav>
    <button class="btn btn-sm btn-secondary"><i class="fas fa-angle-right"></i></button>
  </div>
</div>

<div class="modal fade" id="EperformancePlanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <form id="formPerformancePlan" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Add Period') }}</h5>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <div class="row">
              <div class="col-md-6">
                <label class="form-label">{{ lang('Employee Name') }}</label>
                <p class="employeeNameInfo fs-6"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Supervisor Name') }}</label>
                <p class="superVisorNameInfo fs-6"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">NRP</label>
                <p class="employeeNrpInfo fs-6"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Work Location') }}</label>
                <p class="employeeWorkLocationInfo fs-6"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Rank') }}</label>
                <p class="employeeRankInfo fs-6"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Position') }}</label>
                <p class="employeePositionInfo fs-6"></p>
              </div>
            </div>
            <label class="form-label">{{ lang('Period Plan') }} <span class="text-danger">*</span></label>
            {{-- <div class="input-group input-daterange" id="bs-datepicker-daterange">
              <div class="d-flex justify-content-between">
                <label class="form-label">{{ lang('Start Date') }}</label>
                <label class="form-label">{{ lang('End Date') }}</label>
              </div>
              <input type="text" id="dateRangePicker" placeholder="DD/MM/YYYY" class="form-control" />
              <span class="input-group-text">to</span>
              <input type="text" placeholder="DD/MM/YYYY" class="form-control" />
            </div> --}}
            <div class="input-group input-daterange row" id="bs-datepicker-daterange">
              <div class="col-md-6">
                  <label class="form-label">{{ lang('Start Date') }}</label>
                  <div class="input-group">
                      <span class="input-group-text">
                          <i class="bx bx-calendar"></i>
                      </span>
                      <input type="text" id="dateRangePicker" placeholder="DD/MM/YYYY" class="form-control" />
                  </div>
              </div>
              <div class="col-md-6">
                  <label class="form-label">{{ lang('End Date') }}</label>
                  <div class="input-group">
                      <span class="input-group-text">
                          <i class="bx bx-calendar"></i>
                      </span>
                      <input type="text" placeholder="DD/MM/YYYY" class="form-control" />
                  </div>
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
