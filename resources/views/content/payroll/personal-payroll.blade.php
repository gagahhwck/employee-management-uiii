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
    <div class="row">
      <div class="col-md-2 text-center">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p>{{ $personal->identify_number ?? 'No NRP yet'}}</p>
        <p>{{ $personal->positionname ?? lang('No Position yet') }}</p>
        <div class="d-inline-block mb-2">
          {{ $personal->employee_status ?? lang('No Employee Classification yet') }}
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
      <div class="col-md-4 text-end">
        &nbsp;
      </div>
      <hr>
      <div class="d-inline-flex justify-content-around">
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
          <i class="fa-solid fa-cake-candles fa-2xl"></i>
          <p class="fs-normal my-2">{{ $personal->age ? Carbon\Carbon::parse($personal->birthdate)->diff(Carbon\Carbon::now())->y .' '. strtoupper(lang('Years')) : '-'}}</p>
        </div>
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Status') }}">
          <i class="fa-solid fa-users fa-2xl"></i>
          <p class="fs-normal my-2">{{ $personal->employmentcategoryname ? $personal->employmentcategoryname : '-' }}</p>
        </div>
        @if ($personal->employment_type_id == 1)
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Academic Position') }}">
          <i class="fa-solid fa-handshake fa-2xl"></i>
          <p class="fs-normal my-2">-</p>
        </div>
        @endif
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Inpassing') }}">
          <i class="fa-solid fa-ranking-star fa-2xl"></i>
          <p class="fs-normal my-2">{{ $rank == null ? '-' : $rank->employmentrankname }}</p>
        </div>
      </div>
      <hr>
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
        </div>
        <div class="tab-pane fade show active" id="nav-payroll" role="tabpanel">
          <table class="table table-hover table-striped">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('No Slip') }}</th>
                <th>{{ lang('Period') }}</th>
                <th>{{ lang('Netto Basic Salary') }}</th>
                <th>{{ lang('Netto Allowance') }}</th>
                <th>{{ lang('Netto Cut') }}</th>
                <th>{{ lang('Netto Total') }}</th>
                <th>{{ lang('Created At') }}</th>
                <th>{{ lang('Updated At') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($payroll as $item)
              <tr>
                <td>{{ no($payroll,$loop) }}</td>
                <td>{{ $item->nomor_slip ?? '-' }}</td>
                <td>{{ $item->periode_penggajian->periode ?? '-' }}</td>
                <td>{{ $item->gaji_pokok_nett ?? '-' }}</td>
                <td>{{ $item->tunjangan_nett ?? '-' }}</td>
                <td>{{ $item->potongan_nett ?? '-' }}</td>
                <td>{{ $item->total_nett }}</td>
                <td>{{ date('d M Y', strtotime($item->created_at)) }}</td>
                <td>{{ date('d M Y', strtotime($item->updated_at)) }}</td>
                <td>
                  <a href="" data-fancybox><i class="text-info fas fa-info-circle"></i></a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="9" class="text-center">{{ lang('No Data') }}</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@include('content.payroll.modals.payroll-detail')
@endsection
