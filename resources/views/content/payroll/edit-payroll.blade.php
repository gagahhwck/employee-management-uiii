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
  $('#schedulePayroll').blur(function() {
    var trimmedSchedule = $(this).val().replace(/-/g, '').slice(0, 6);
    $('#periodePayroll').val(trimmedSchedule);
  });

  $('#employeeLists').select2(data_select2({
    placeholder: 'Select',
    url: apiUrl + '/employees?status_active=1',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.identity_card_number,
            text: item.fullname,
        }
    })
  }));

  $('#group_id').select2(data_select2({
    dropdownParent: $('#offcanvasGroupAddressedTo'),
    placeholder: '{{ lang('Select Group') }}',
    url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b/0/1',
    callback: (response) => response.data.map(item => ({
        id: item.id,
        text: item.name,
    }))
  }));

  $("#group_id").change(function(event){
      event.preventDefault();
      if ($("#group_id").val() == null) {
          toastr.error('Please select group');
          return false;
      } else {
          loading();
          $.get(apiUrl + '/positions?include=employees.mapping_employee_user&filters[position_category_id]='+ $("#group_id").val(), function (response) {
              Swal.close();
              $.each(response.data, function (key_position, position) {
                  $.each(position.employees, function (key_employee, employee) {
                    let keep = true;
                      $.each($("#employeeLists").val(), function (key, value) {
                          if (value == employee.identity_card_number) {
                              keep = false;
                          }
                      });
                      if (keep) {
                        $("#employeeLists").append(
                          '<option value="' + employee.identity_card_number + '" selected>' +
                          employee.fullname + '</option>');
                      }
                  });
              });
          });
          $('#groups').addClass('d-none');
          $('#group_id').html('');
      }
  });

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
      url: apiUrl + '/employees?active_status=1&get_all=true',
      method: 'GET',
      success: function(response) {
        Swal.close();
        response.data.forEach(element => {
          if (element != null) {
            $('#employeeLists').append(`<option value="${element.identity_card_number}" selected>${element.fullname}</option>`);
          }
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

  $('#btnUnit').click(function() {
    $('#groups').toggleClass('d-none');
  });

  $('#formPeriode').submit(function(e){
    e.preventDefault();
    if($('#employeeLists').val().length == 0 || $('#schedulePayroll').val() == '') {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Please fill all required fields",
        showConfirmButton: false,
        timer: 1500
      });
    } else {
      const form = $(this);
      const formDataPeriode = new FormData();
      let schedule = $('#schedulePayroll').val();
      let scheduleVarchar = schedule.toString();
      formDataPeriode.append('id', $('#idPeriode').val());
      formDataPeriode.append('periode', $('#periodePayroll').val());
      formDataPeriode.append('jadwal_pembayaran', scheduleVarchar);
      formDataPeriode.append('keterangan', $('#descPayroll').val() ?? "");
      let employeeList = $('#employeeLists').val();
      employeeList.forEach(function(item){
        formDataPeriode.append('identity_card_number[]', item);
      });
      formDataPeriode.append('is_regular', 1);
      formDataPeriode.append('status', 0);
      formDataPeriode.append('_method', 'POST');
      loading();
      $.ajax({
        url: apiUrl + '/generate-payroll',
        type: 'POST',
        data: formDataPeriode,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          $('#loadingModal').modal('show');
          progress(response.log_generate.id);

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
    }
  });

  function progress(id) {
    $.ajax({
      url: apiUrl + '/log-generate/'+ id,
      type: 'GET',
      success: function(response){
        $('#progress').css('width', ((response.data.jumlah / response.data.total) * 100) + '%');
        if (response.data.status == 1 || response.data.status == 0) {
          progress(id);
        } else {
          $('#loadingModal').modal('hide');
          Swal.fire({
            position: "center",
            icon: "success",
            title: "Generate payroll success",
            showConfirmButton: false,
            timer: 1500
          });
          setTimeout(() => {
            window.location.href = baseUrl +  "/pengaturan-penggajian";
          }, 1500);
        }
      }
    });
  }
});
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.setup-payroll') }}">{{ lang('Setup Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Edit Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <form id="formPeriode">
      @csrf
      <input type="hidden" id="idPeriode" name="id" value="{{ $data->id }}">
      <div class="row">
        <div class="col-md-6">
          <div>
            <label class="form-label">{{ lang('Periode') }}</label>
            <input class="form-control" type="text" name="periode" id="periodePayroll" value="{{ $data->periode }}" readonly>
          </div>
        </div>
        <div class="col-md-6">
          <div>
            <label class="form-label"></label>{{ lang('Schedule') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="date" name="jadwal_pembayaran" id="schedulePayroll" value="{{ $data->jadwal_pembayaran }}">
          </div>
        </div>
      </div>
      <div class="mb-2">
        <label class="form-label"></label>{{ lang('Description') }}</label>
        <input class="form-control" type="text" value="{{ $data->keterangan }}" name="keterangan" id="descPayroll">
      </div>
      <div class="mb-2">
        <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
        <select class="form-control" name="identity_card_number[]" id="employeeLists" multiple>
          @if ($data->penggajian)
            @foreach ($data->penggajian as $item)
              <option value="{{ $item->user->mapping_employee_user->employee->identity_card_number }}" selected>{{ $item->user->mapping_employee_user->employee->fullname }}</option>
            @endforeach
          @endif
        </select>
      </div>
      <button class="btn btn-sm btn-primary" id="allEmployees" type="button">{{ lang('All Employees') }}</button>
      <div class="text-center">
        <button class="btn btn-sm btn-warning" type="submit">{{ lang('Update') }}</button>
        <a class="btn btn-sm btn-label-secondary" href="{{ route('payroll.setup-payroll') }}">{{ lang('Back') }}</a>
      </div>
    </form>
  </div>
</div>

{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="text-center mb-2">
                  <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                  <h3>Process Generate Payroll</h3>
              </div>
              <div class="progress">
                  <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
          </div>
      </div>
  </div>
</div>
@endsection

