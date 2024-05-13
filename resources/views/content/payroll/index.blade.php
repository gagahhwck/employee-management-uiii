@extends('layouts/layoutMaster')

@section('title', 'Management Payroll')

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
@endsection

@section('page-script')
<script>
$('document').ready(function(){
  $('#table-payroll').DataTable({
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
    order: [[0, 'desc']],
    dom: 'Bfrtip',
    displayLength: 20,
    responsive: true,
    language: {
      searchPlaceholder: "{{ lang('Search') }}",
      search: "",
      lengthMenu: "MENU",
      paginate: {
        previous: "<i class='fa-solid fa-less-than'></i>",
        next: "<i class='fa-solid fa-greater-than'></i>"
      }
    },
    buttons: [
      {
        extend: 'copy',
        text: 'Copy',
        className: 'btn btn-secondary'
      },
      {
        extend: 'csv',
        text: 'CSV',
        className: 'btn btn-secondary'
      },
      {
        extend: 'excel',
        text: 'Excel',
        className: 'btn btn-secondary'
      },
      {
        extend: 'pdf',
        text: 'PDF',
        className: 'btn btn-secondary'
      },
      {
        extend: 'print',
        text: 'Print',
        className: 'btn btn-secondary'
      }
    ]
  });

  setTimeout(() => {
    $(".dt-button").removeClass('dt-button');
    $(".buttons-copy").addClass('btn');
    $(".buttons-copy").addClass('btn-secondary');
    $(".buttons-csv").addClass('btn');
    $(".buttons-csv").addClass('btn-secondary');
    $(".buttons-excel").addClass('btn');
    $(".buttons-excel").addClass('btn-secondary');
    $(".buttons-pdf").addClass('btn');
    $(".buttons-pdf").addClass('btn-secondary');
    $(".buttons-print").addClass('btn');
    $(".buttons-print").addClass('btn-secondary');
  }, 100);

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
    <li class="breadcrumb-item active">{{ lang('Management') }}</li>
  </ol>
</nav>
<div class="card shadow-none">
  <div class="card-header">
    <h5>{{ lang('Review Payroll') }}</h5>
  </div>
  <div class="card-body">
    <table id="table-payroll" class="table table-bordered">
      <thead>
        <tr>
          <th><input type="checkbox" name="check_all" id="checkAll"></th>
          <th>{{ lang('Fullname') }}</th>
          <th>{{ lang('Basic Salary') }}</th>
          <th>{{ lang('Allowance') }}</th>
          <th>{{ lang('Additional earnings') }}</th>
          <th>{{ lang('Deduction') }}</th>
          <th>{{ lang('Benefit') }}</th>
          <th>{{ lang('Total') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($response as $item)
        <tr>
          <td><input type="checkbox" name="check_once" id="checkOnce"></td>
          <td>{{ $item->name }}</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
