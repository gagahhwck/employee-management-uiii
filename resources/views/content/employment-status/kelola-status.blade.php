@extends('layouts/layoutMaster')
@section('title', lang('Manage Employee Status'))

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/jszip/jszip.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js') }}"></script>
@endsection

@section('page-style')
    <style>
    </style>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
          table_datatable('#table-employee-status');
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
            <a href="javascript:void(0);">{{ lang('Employee Status') }}</a>
        </li>
        <li class="breadcrumb-item active">{{ lang('Manage Employee Status') }}</li>
    </ol>
</nav>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Status Data') }}
      </h5>
    </div>
  </div>
  <div class="mx-3">
    <table class="table table-bordered" id="table-employee-status">
      <thead class="table-dark">
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('NRP') }}</th>
          <th>{{ lang('Name') }}</th>
          <th>{{ lang('Employee Classification') }}</th>
          <th>{{ lang('Academic Position') }}</th>
          <th>{{ lang('Rank') }}</th>
          <th>{{ lang('Functional Promotion') }}</th>
          {{-- <th>{{ lang('Class Promotion') }}</th> --}}
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($response as $item)
        <tr>
          <td>{{ no($response, $loop) }}</td>
          <td>{{ $item->employeeidentifynumber }}</td>
          <td>{{ $item->fullname }}</td>
          <td>{{ $item->employmentstatusname }}</td>
          <td>{{ $item->employmentfunctionname }}</td>
          <td>{{ $item->rankgroup }}</td>
          <td>{{ $item->functionalpromotion }}</td>
          {{-- <td>{{ $item->rankpromotion }}</td> --}}
          <td>
            @permission('ema.ema.admin-employee-status-edit')
            <a class="btn" href="{{ route('employment-status.detail-status', $item->employeeidentitynumber) }}">
              <i class="text-info fa-solid fa-circle-info"></i>
            </a>
            @endpermission
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
