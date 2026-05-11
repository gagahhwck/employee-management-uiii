@extends('layouts.layoutMaster')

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
$(document).ready(function(){
  let payrollChannel = null;
  let payrollChannelMode = null;
  let payrollEventListener = null;
  let currentLogId = null;

  if (
    window.Echo &&
    window.Echo.connector &&
    window.Echo.connector.pusher &&
    typeof window.Echo.connector.pusher.subscribe === 'function'
  ) {
    payrollChannel = window.Echo.connector.pusher.subscribe('gaji-channel');
    payrollChannelMode = 'pusher';
  } else if (window.Echo && typeof window.Echo.channel === 'function') {
    payrollChannel = window.Echo.channel('gaji-channel');
    payrollChannelMode = 'echo';
  } else if (window.pusher && typeof window.pusher.subscribe === 'function') {
    payrollChannel = window.pusher.subscribe('gaji-channel');
    payrollChannelMode = 'pusher';
  }

  function detachPayrollListener() {
    if (!payrollChannel || !payrollEventListener) return;

    if (payrollChannelMode === 'pusher' && typeof payrollChannel.unbind === 'function') {
      payrollChannel.unbind('gaji-event', payrollEventListener);
    }

    if (payrollChannelMode === 'echo' && typeof payrollChannel.stopListening === 'function') {
      payrollChannel.stopListening('.gaji-event');
    }

    payrollEventListener = null;
  }

  function setProgress(percent) {
    let safe = Math.max(0, Math.min(100, Number(percent) || 0));
    $("#progress").css("width", safe + "%").attr("aria-valuenow", safe);
  }

  $('#schedulePayroll').blur(function() {
    let trimmedSchedule = $(this).val().replace(/-/g, '').slice(0, 6);
    $('#periodePayroll').val(trimmedSchedule);
  });

  $('#employeeLists').select2(data_select2({
    placeholder: 'Select',
    url: "{{ config('api.payroll') }}" + '/setting-gaji?include=user.mapping_employee_user.employee.employment_status_history&sort=user_id&order=asc',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.user.mapping_employee_user.employee.identity_card_number,
            text: item.user.mapping_employee_user.employee.fullname,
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
      url: "{{ config('api.payroll') }}" + '/setting-gaji?include=user.mapping_employee_user.employee.employment_status_history&sort=user_id&order=asc&get_all=true',
      method: 'GET',
      success: function(response) {
        Swal.close();
        response.data.forEach(element => {
          if (element != null) {
            $('#employeeLists').append(`<option value="${element.user.mapping_employee_user.employee.identity_card_number}" selected>${element.user.mapping_employee_user.employee.fullname}</option>`);
          }
        });
        Swal.fire({
          position: "center",
          icon: "success",
          title: "Getting all employees data success",
          text: "Total employees: " + response.data.length,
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
      $('#loadingModal').modal('show');
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/generate-payroll',
        type: 'POST',
        data: formDataPeriode,
        contentType: false,
        processData: false,
        success: function(response){
          let logId = response.log_generate.id ?? null;
          if (!logId) {
            $('#loadingModal').modal('hide');
            Swal.fire({
              position: "center",
              icon: "error",
              title: "Generate payroll failed",
              showConfirmButton: false,
              timer: 1500
            });
            return;
          }

          if (!payrollChannel) {
            $('#loadingModal').modal('hide');
            Swal.fire({
              position: "center",
              icon: "error",
              title: "Realtime channel is not ready",
              text: "Please refresh the page and try again.",
              showConfirmButton: true
            });
            return;
          }

          detachPayrollListener();

          currentLogId = Number(logId);

          payrollEventListener = function (payload) {
            if (!payload) return;
            if (Number(payload.id) !== currentLogId) return;

            const stage = payload.progress_stage || null;
            let percent = Number(payload.progress_percent || 0);
            let empCount = typeof payload.employee_count !== 'undefined' ? Number(payload.employee_count) : undefined;
            setProgress(percent, empCount);

            if (stage === 'employee_failed') {
              $('#loadingModal').modal('hide');
              Swal.fire({
                position: "center",
                icon: "error",
                title: "Generate payroll failed",
                text: `Payroll generation failed for ${empCount} employee(s). Please check the log for details.`,
              });
            }

            if (Number(payload.status) === 2 || percent >= 100) {
              setProgress(100, empCount);
              $('#loadingModal').modal('hide');
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Generate payroll selesai",
                showConfirmButton: true,
                timer: 1800,
              }).then(() => {
                 window.location.href = baseUrl +  "/pengaturan-penggajian";
              });

              detachPayrollListener();
              currentLogId = null;
            }
          };

          if (payrollChannelMode === 'pusher' && typeof payrollChannel.bind === 'function') {
            payrollChannel.bind('gaji-event', payrollEventListener);
          } else if (payrollChannelMode === 'echo' && typeof payrollChannel.listen === 'function') {
            payrollChannel.listen('.gaji-event', payrollEventListener);
          }
        },
        error: function(res){
          detachPayrollListener();
          currentLogId = null;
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
    <li class="breadcrumb-item active">{{ lang('Create Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <form id="formPeriode">
      @csrf
      <div class="row">
        <div class="col-md-6">
          <div>
            <label class="form-label">{{ lang('Periode') }}</label>
            <input class="form-control" type="text" name="periode" id="periodePayroll" placeholder="{{ lang('Periode') }}" readonly>
          </div>
        </div>
        <div class="col-md-6">
          <div>
            <label class="form-label"></label>{{ lang('Schedule') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="date" name="jadwal_pembayaran" id="schedulePayroll" placeholder="{{ lang('Periode') }}">
          </div>
        </div>
      </div>
      <div class="mb-2">
        <label class="form-label"></label>{{ lang('Description') }}</label>
        <input class="form-control" type="text" placeholder="{{ lang('Example').': Penggajian Januari 2024' }}" name="keterangan" id="descPayroll">
      </div>
      <div class="mb-2">
        <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
        <select class="form-control" name="identity_card_number[]" id="employeeLists" multiple></select>
      </div>
      <button class="btn btn-sm btn-primary" id="allEmployees" type="button">{{ lang('All Employees') }}</button>
      <div class="text-center">
        <button class="btn btn-sm btn-primary" type="submit">{{ lang('Save') }}</button>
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

