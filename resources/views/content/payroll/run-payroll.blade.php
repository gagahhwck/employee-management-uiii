@extends('layouts/layoutMaster')

@section('title', 'Management Payroll')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
$('document').ready(function(){
  table_datatable('#table-payroll');

  $('.add-periode').click(function(){
    $('#title-periode').html(`{{ lang('Add Periode') }}`);
  });

  $('#schedulePayroll').on('input', function() {
    var schedule = $(this).val();
    var trimmedSchedule = schedule.replace(/-/g, '');
    $('#periodePayroll').val(trimmedSchedule);
  });

  $('#employeeLists').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: $('#periodeModal'),
    url: apiUrl + '/employees?include=mapping_employee_user.user',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.mapping_employee_user.user_id,
            text: item.fullname,
        }
    })
  }));

  $('#allEmployees').click(function() {
    Swal.fire({
        title: 'Please Wait !',
        html: 'Get data...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
    });
    $.ajax({
      url: apiUrl + '/employees?include=mapping_employee_user.user&get_all=true',
      method: 'GET',
      success: function(response) {
        Swal.close();
        response.data.forEach(element => {
          if (element.mapping_employee_user != null) {
            $('#employeeLists').append(`<option value="${element.mapping_employee_user.user_id}" selected>${element.fullname}</option>`);
          }
          var total = response.data.length;
          $('#allEmployees').html(`All Employees (${total})`);
        });
        Swal.fire({
          position: "center",
          icon: "success",
          title: "Getting all employees data success",
          showConfirmButton: false,
          timer: 1500
        });
      },
      error: function(error) {
        console.log(error);
      }
    });
  });

  $('#formPeriode').submit(function(e){
    e.preventDefault();
    const form = $(this);
    const formDataPeriode = new FormData();
    const formDataEmployees = new FormData();
    formDataPeriode.append('periode', $('#periodePayroll').val());
    formDataPeriode.append('schedule', $('#schedulePayroll').val());
    formDataPeriode.append('keterangan', 'Setup Payroll '+$('#periodePayroll').val());
    formDataPeriode.append('_method', 'POST');
    Swal.fire({
      title: 'Please Wait !',
      html: 'Saving data...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
        Swal.showLoading();
      },
    });
    $.ajax({
      url: apiUrl + '/periode-penggajian',
      method: 'POST',
      data: formDataPeriode,
      contentType: false,
      processData: false,
      success: function(response){
        console.log(response);
        formDataEmployees.append('periode_penggajian_id', response.data.id);
        $.ajax({
          url : apiUrl + '/penggajian',
          method: 'POST',
          data: formDataEmployees,
          contentType: false,
          processData: false,
          success: function(response){
            console.log(response);
            Swal.close();
            Swal.fire({
              position: "center",
              icon: "success",
              title: response.message,
              showConfirmButton: false,
              timer: 1500
            });
            // location.reload();
          },
        })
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
    })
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
    <li class="breadcrumb-item active">{{ lang('Setup Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <div>
      <h4 class="card-title">{{ lang('Setup Payroll') }}</h4>
    </div>
    <div>
      <button class="btn btn-sm btn-primary add-periode" data-bs-toggle="modal" data-bs-target="#periodeModal"><i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}</button>
    </div>
  </div>
  <div class="card-body">
    <table class="table table-bordered" id="table-payroll">
      <thead class="table-dark">
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('Periode') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($response as $item)
        <tr>
          <td>{{ no($response,$loop) }}</td>
          <td>{{ $item->periode }}</td>
          <td>
            <button class="btn"><i class="text-warning fa-solid fa-pen-to-square"></i></button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="periodeModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-periode"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formPeriode">
        @csrf
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">{{ lang('Periode') }}</label>
            <input class="form-control" type="text" name="periode" id="periodePayroll" placeholder="{{ lang('Periode') }}" readonly>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Schedule') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="month" name="periode" id="schedulePayroll" placeholder="{{ lang('Periode') }}">
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id[]" id="employeeLists" multiple></select>
          </div>
          <button class="btn btn-sm btn-primary" id="allEmployees" type="button">{{ lang('All Employees') }}</button>
          <div class="text-center">
            <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

