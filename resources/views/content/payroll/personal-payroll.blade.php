@extends('layouts/layoutMaster')
@section('title', lang('Personal Payroll'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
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
<script>
  $(document).ready(function() {
    $('.detail-payroll').on('click', function() {
      $('#detailPayrollModal').modal('show');
    });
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
    <li class="breadcrumb-item active">{{ lang('Personal Data Salary') }}</li>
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
        <p>{{ $personal->employee_identity_number }}</p>
        <p>{{ $personal->positionname }}</p>
        <div class="d-inline-block mb-2">
          {{ $personal->employee_status }}
        </div>
        {{-- <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p> --}}
      </div>
      <div class="col-md-4 text-end">
        &nbsp;
      </div>
    </div>
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-payroll">{{ lang('Salary History') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="d-inline-flex">
          <div class="mb-3">
            <label class="form-label">{{ lang('Period') }}</label>
            <select class="form-select">
              <option value="">Mei 2024</option>
            </select>
          </div>
          {{-- <div class="mb-3">
            <label class="form-label">{{ lang('Period') }}</label>
            <select class="form-select"></select>
          </div> --}}
        </div>
        <div class="tab-pane fade show active" id="nav-payroll" role="tabpanel">
          <table class="table table-hover table-striped">
            <thead class="table-dark">
              <tr>
                <th rowspan="2" class="align-content-around">{{ lang('basic salary') }}</th>
                <th rowspan="2" class="align-content-around">{{ lang('position allowance') }}</th>
                <th rowspan="2" class="align-content-around">{{ lang('rice allowance') }}</th>
                <th rowspan="2" class="align-content-around">{{ lang('performance allowance') }}</th>
                <th rowspan="2" class="align-content-around">{{ lang('marital') }}</th>
                <th colspan="2" class="text-center">{{ lang('child allowance') }}</th>
                <th rowspan="2" class="align-content-around">{{ lang('total') }}</th>
                <th rowspan="2" class="align-content-around">{{ lang('Action') }}</th>
              </tr>
              <tr>
                <th rowspan="">{{ lang('1st child') }}</th>
                <th>{{ lang('2nd child') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                  <button class="btn detail-payroll">
                    <i class="text-info fas fa-info-circle"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@include('content.payroll.modals.payroll-detail')
@endsection
