@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Data'))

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
          table_datatable('#table-line-card-active');
          table_datatable('#table-functional-position-academic');
          table_datatable('#table-functional-position-inpassing');
        });

        function openModalEmployeeClassification() {
            $('#employeeClassificationModal').modal('show')
        }

        function openModalAcademicPosition() {
            $('#academicPositionModal').modal('show');
        }

        function openModalInpassingPromotion() {
            $('#inpassingPromotionModal').modal('show');
        }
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
        <li class="breadcrumb-item active">{{ lang('Employee Status Data') }}</li>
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
  <div class="card">
    <div class="card-body">
      <div>
        <ul class="nav nav-tabs tabs-line" role="tablist">
          <li class="nav-item">
              <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                  data-bs-target="#navs-tabs-line-card-active">{{ lang('Employee Classification Details') }}</button>
          </li>
          <li class="nav-item">
              <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                  data-bs-target="#navs-tabs-functional-position-academic">{{ lang('Academic Position') }}</button>
          </li>
          <li class="nav-item">
              <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                  data-bs-target="#navs-tabs-functional-position-inpassing">{{ lang('Inpassing and Promotion') }}</button>
          </li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane fade show active" id="navs-tabs-line-card-active" role="tabpanel">
            @include('content.employment-status.navs.clasification')
          </div>
          <div class="tab-pane fade" id="navs-tabs-functional-position-academic" role="tabpanel">
            @include('content.employment-status.navs.academic')
          </div>
          <div class="tab-pane fade" id="navs-tabs-functional-position-inpassing" role="tabpanel">
            @include('content.employment-status.navs.inpassing-promotion')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
