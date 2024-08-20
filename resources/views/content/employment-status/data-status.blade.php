@extends('layouts/layoutMaster')
@section('title', lang('Status Data'))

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

          // classification scripts
          $('.add-classification-detail').click(function() {
            $('#employeeClassificationModal').modal('show');
            $('#employeeClassificationModalLabel').text(`{{ lang('Add Employee Classification Details') }}`);
            $('.btn-classification').text(`{{ lang('Save') }}`);
            $('#endpoint-classification').val($(this).data('url'));
            $('#method-classification').val('POST');
          });

          $('.edit-classification-detail').click(function() {
            $('#employeeClassificationModal').modal('show');
            $('#employeeClassificationModalLabel').text(`{{ lang('Edit Employee Classification Details') }}`);
            $('.btn-classification').text(`{{ lang('Update') }}`);
            $('#endpoint-classification').val($(this).data('url'));
            $('#method-classification').val('PUT');
            $('#id-classification').val($(this).data('id'));
            $('#name-classification').val($(this).data('name'));
            $('#desc-classification').val($(this).data('desc'));
            $('#employmentypeid-classification').val($(this).data('employeetypeid'));
            $('#activestatus-classification').val($(this).data('activestatus'));
          });

          $('#employeeClassificationForm').submit(function(e){
            e.preventDefault();
            const form = $(this);
            const formClassification = new FormData();
            formClassification.append('employmentstatusid', $('#id-classification').val() ?? '');
            formClassification.append('name', $('#name-classification').val());
            formClassification.append('desc', $('#desc-classification').val() ?? '');
            formClassification.append('employmentypeid', $('#employmentypeid-classification').val());
            formClassification.append('activestatus', $('#activestatus-classification').val());
            formClassification.append('_method', $('#method-classification').val());
            loading();
            $.ajax({
              url : apiUrl + $('#endpoint-classification').val(),
              type: 'POST',
              data: formClassification,
              contentType: false,
              processData: false,
              success: function(response){
                $('#employeeClassificationModal').modal('hide');
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: response.message,
                });
                location.reload();

              },
              error: function(res){
                Swal.close();
                $.each((JSON.parse(res.responseText).data), function(i, e) {
                  toastr.error(e);
                  if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
                    $(form).find("[name='" + i + "']").addClass('is-invalid');
                    $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
                    if ($(form).find("[name='" + i + "']").is(':radio')) {
                        $(form).find("[name='" + i + "']").parent().parent()
                            .siblings(
                                '.invalid-feedback').html(e);
                    }
                    if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                        $(form).find("[name='" + i + "']").parent().parent()
                            .siblings(
                                '.invalid-feedback').html(e);
                    }
                    if (focus) {
                        $(form).find("[name='" + i + "']").focus();
                        focus = false;
                    }
                  }
                });
              }
            });
          });

          // academic position scripts
          $('.add-position-academic').click(function() {
            $('#academicPositionModal').modal('show');
            $('#academicPositionModalLabel').text(`{{ lang('Add Academic Position') }}`);
            $('.btn-academic').text(`{{ lang('Save') }}`);
            $('#endpoint-academic').val($(this).data('url'));
            $('#method-academic').val('POST');
          });

          $('.edit-position-academic').click(function(){
            $('#academicPositionModal').modal('show');
            $('#academicPositionModalLabel').text(`{{ lang('Edit Academic Position') }}`);
            $('.btn-academic').text(`{{ lang('Update') }}`);
            $('#endpoint-academic').val($(this).data('url'));
            $('#method-academic').val('PUT');
            $('#id-academic').val($(this).data('id'));
            $('#name-academic').val($(this).data('name'));
            $('#description-academic').val($(this).data('desc'));
            $('#level-academic').val($(this).data('tier'));
            $('#abbreviation-academic').val($(this).data('abbreviation'));
            $('#employeeType-academic').val($(this).data('employeetypeid'));
            // $('#activeStatus-academic').html(`<option value="1" ${$(this).data('activestatus') == 1 ? 'selected' : ''}>YES</option><option value="0" ${$(this).data('activestatus') == 0 ? 'selected' : ''}>NO</option>`);
            $('#activeStatus-academic').val($(this).data('activestatus'));
          });

          // Ketika tombol tambah diklik
          $('#btn-tier-plus').click(function() {
            let $input = $('#level-academic');
            let currentValue = parseInt($input.val(), 10);
            $input.val(currentValue + 1);
          });

          // Ketika tombol kurangi diklik
          $('#btn-tier-minus').click(function() {
            let $input = $('#level-academic');
            let currentValue = parseInt($input.val(), 10);
            if (currentValue > 0) {
              $input.val(currentValue - 1);
            }
          });

          $('#academicPositionForm').submit(function(e){
            e.preventDefault();
            const form = $(this);
            const formAcademicPosition = new FormData();
            formAcademicPosition.append('employmentfunctionid', $('#id-academic').val() ?? '');
            formAcademicPosition.append('name', $('#name-academic').val());
            formAcademicPosition.append('abbreviation', $('#abbreviation-academic').val() ?? '');
            formAcademicPosition.append('desc', $('#description-academic').val() ?? '');
            formAcademicPosition.append('tier', $('#level-academic').val());
            formAcademicPosition.append('employmentypeid', $('#employeeType-academic').val());
            formAcademicPosition.append('activestatus', $('#activeStatus-academic').val());
            formAcademicPosition.append('_method', $('#method-academic').val());
            loading();
            $.ajax({
              url : apiUrl + $('#endpoint-academic').val(),
              type: 'POST',
              data: formAcademicPosition,
              contentType: false,
              processData: false,
              success: function(response){
                $('#academicPositionModal').modal('hide');
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: response.message,
                });
                location.reload();
              },
              error: function(res){
                Swal.close();
                $.each((JSON.parse(res.responseText).data), function(i, e) {
                  toastr.error(e);
                  if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
                    $(form).find("[name='" + i + "']").addClass('is-invalid');
                    $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
                    if ($(form).find("[name='" + i + "']").is(':radio')) {
                        $(form).find("[name='" + i + "']").parent().parent()
                            .siblings(
                                '.invalid-feedback').html(e);
                    }
                    if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                        $(form).find("[name='" + i + "']").parent().parent()
                            .siblings(
                                '.invalid-feedback').html(e);
                    }
                    if (focus) {
                        $(form).find("[name='" + i + "']").focus();
                        focus = false;
                    }
                  }
                });
              }
            });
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
