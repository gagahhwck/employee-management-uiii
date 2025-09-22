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
$('document').ready(function(){
  ajax_remove('.remove', response => location.reload());

  $('.add-periode').click(function(){
    $('#title-periode').html("{{ lang('Add Periode') }}");
    $('#periodePayroll').val('');
    $('#schedulePayroll').val('');
    $('#descPayroll').val('');
    $('#employeeLists').html("");
    $('.btn-periode').html("{{ lang('Save') }}");
    $('.btn-periode').addClass('btn-primary');
  });

  $('.edit-periode').click(function(){
    $('#title-periode').html(`{{ lang('Edit Periode') }}`);
    $('#periodePayroll').val($(this).data('periode'));
    $('#schedulePayroll').val($(this).data('schedule'));
    $('#descPayroll').val($(this).data('desc'));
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
      url: apiUrl + '/periode-penggajian',
      method: 'GET',
      success: function(response){
        response.data.forEach(element => {
          if (element.mapping_employee_user != null) {
            $('#employeeLists').append(`<option value="${element.identity_card_number}" selected>${element.fullname}</option>`);
          }
        });
        Swal.close();
      },
    })
    $('.btn-periode').html(`{{ lang('Update') }}`);
    $('.btn-periode').addClass('btn-primary');
  });

  $('#schedulePayroll').blur(function() {
    var trimmedSchedule = $(this).val().replace(/-/g, '').slice(0, 6);
    $('#periodePayroll').val(trimmedSchedule);
  });

  $('#employeeLists').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: $('#periodeModal'),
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
    dropdownParent: $('#periodeModal'),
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
        Swal.close();
        console.log(error);
      }
    });
  });

  $('#btnUnit').click(function() {
    $('#groups').toggleClass('d-none');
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
          location.reload();
        }
      }
    });
  }

  $('#deleteAllPeriode').click(function(){
    if ($(this).is(':checked')) {
      $('.deleteEachPeriode').prop('checked', true);
      if ($('.deleteEachPeriode').is(':checked')) {
        $('.deleteAll').removeClass('d-none');
      }
    } else {
      $('.deleteEachPeriode').prop('checked', false);
      $('.deleteAll').addClass('d-none');
    }
  });

  $('.deleteAll').click(function(){
    let periodeId = [];
    $.each($('.deleteEachPeriode'), function(index, value){
      if ($(this).is(':checked')) {
        periodeId.push($(this).val());
      }
    });
    Swal.fire({
      title: 'Are you sure?',
      text: "You want to delete this data?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: 'Please Wait !',
          html: 'Deleting data...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
            Swal.showLoading();
          },
        });
        periodeId.forEach(function(item){
          $.ajax({
            url: apiUrl + '/periode-penggajian/' + item,
            type: 'DELETE',
            success: function(response){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: 'All data has been deleted',
                showConfirmButton: false,
                timer: 1500
              });
              location.reload();
            },
            error: function(error){
              Swal.fire({
                position: "center",
                icon: "error",
                title: error.responseJSON.message,
                showConfirmButton: false,
                timer: 1500
              });
            }
          });
        });
      }
    });
  });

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
    url: apiUrl + '/employees?include=mapping_employee_user.user,position_history.position.position_category,bank_account.bank,employment_status_history,employment_rank_function_history.employment_rank&get_all=true&active_status=1',
    type: 'GET',
    dataType: 'json',
    success: function(response){
      ResEmployees = response.data;
      let emailNull = 0;
      let nrpNull = 0;
      let rankNull = 0;
      let workStartDateNull = 0;
      let positionNull = 0;
      let bankNull = 0;
      let bankNumberNull = 0;
      // let educationNull = 0;
      if (ResEmployees.length > 0) {
        Swal.close();
        $.each(ResEmployees, function(index, value){
          if (value.mapping_employee_user == null) {
            $('#importantModal').modal('show');
            $('.email-employees').removeClass('d-none');
            $('.employees-email-list').append(`<div class="list-group-item">
              <div>
                <a href="`+baseUrl+`/data-pegawai/${value.identity_card_number}/edit?form-id=2" target="_blank">${value.fullname}</a>
              </div>
            </div>`);
            emailNull++;
          }
          if (value.work_start_date== null) {
            $('#importantModal').modal('show');
            $('.work-start-employees').removeClass('d-none');
            $('.employees-work-start-list').append(`<div class="list-group-item">
              <div>
                <a href="`+baseUrl+`/data-pegawai/${value.identity_card_number}/edit" target="_blank">${value.fullname}</a>
              </div>
            </div>`);
            workStartDateNull++;
          }
          if (value.employment_status_history == null) {
            $('#importantModal').modal('show');
            $('.identity-employees').removeClass('d-none');
            $('.employees-identity-list').append(`<div class="list-group-item">
              <div>
                <a href="`+baseUrl+`/status-pegawai/kelola-status/detail-status-pegawai/${value.identity_card_number}" target="_blank">${value.fullname}</a>
              </div>
            </div>`);
            nrpNull++;
          }
          if (value.employment_rank_function_history == null) {
            $('#importantModal').modal('show');
            $('.rank-employees').removeClass('d-none');
            $('.employees-rank-list').append(`<div class="list-group-item">
              <div>
                <a href="`+baseUrl+`/status-pegawai/kelola-status/detail-status-pegawai/${value.identity_card_number}" target="_blank">${value.fullname}</a>
              </div>
            </div>`);
            rankNull++;
          }
          if (value.position_history == null) {
            $('#importantModal').modal('show');
            $('.position-employees').removeClass('d-none');
            $('.employees-position-list').append(`<div class="list-group-item">
              <div>
                <a href="`+baseUrl+`/struktur-organisasi/kelola-posisi/kelola-data-pegawai" target="_blank">${value.fullname}</a>
              </div>
            </div>`);
            positionNull++;
          }
          if (value.bank_account == null) {
            $('#importantModal').modal('show');
            $('.bank-employees').removeClass('d-none');
            $('.employees-bank-list').append(`<div class="list-group-item">
              <div>
                <a href="`+baseUrl+`/data-pegawai/${value.identity_card_number}/edit?form-id=4" target="_blank">${value.fullname}</a>
              </div>
            </div>`);
            bankNull++;
          }
          if (value.bank_account ? value.bank_account.bank == null : value.bank_account) {
            $('#importantModal').modal('show');
            $('.bank-number-employees').removeClass('d-none');
            $('.employees-bank-number-list').append(`<div class="list-group-item">
              <div>
                <a href="`+baseUrl+`/data-pegawai/${value.identity_card_number}/edit?form-id=4" target="_blank">${value.fullname}</a>
              </div>
            </div>`);
            bankNumberNull++;
          }
        });
      } else if (ResEmployees.length == 0) {
        console.log('Data not found '+ ResEmployees);
        Swal.close();
        $('#importantModal').modal('hide');
        Swal.fire({
          position: "center",
          icon: "success",
          title: "All employee data is complete",
          text: "You can proceed to generate payroll",
          showConfirmButton: false,
          timer: 1500
        });
      }
      $('.total-email').html(emailNull);
      $('.total-nrp').html(nrpNull);
      $('.total-rank').html(rankNull);
      $('.total-work-date').html(workStartDateNull);
      $('.total-position').html(positionNull);
      $('.total-bank-account').html(bankNull);
      $('.total-bank-number').html(bankNumberNull);
    },
    error: function(error){
      console.log(error);
      Swal.close();
      $('#importantModal').modal('hide');
      Swal.fire({
        position: "center",
        icon: "error",
        title: "Failed to get employee data",
        showConfirmButton: false,
        timer: 1500
      });
    }
  });

  $('.btn-force-proceed').click(function(){
    $('#importantModal').modal('hide');
    Swal.fire({
      position: "center",
      icon: "warning",
      title: "Are you sure want to proceed?",
      text: "If you proceed, the payroll will be generated and employee does not have complete datas will be skipped",
      showConfirmButton: true,
      showCancelButton: true,
      confirmButtonText: "Yes, Proceed",
      cancelButtonText: "No, Cancel",
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
    }).then((result) => {
      if (result.isConfirmed) {
        $('#importantModal').modal('hide');
      } else {
        $('#importantModal').modal('show');
      }
    });
  });

  $('.btn-return-home').click(function(){
    Swal.fire({
      position: "center",
      icon: "success",
      title: "You will be redirected to the home page",
      showConfirmButton: false,
      timer: 1500
    });
    setInterval(function() {
      location.href = baseUrl + '/';
    }, 2000);
  });

  $('.duplicate-periode').click(function(){
    let prevId = $(this).data('prev_id');
    $('#prevId').val(prevId);
    $('#duplicateModal').modal('show');
  });

  $('#formDuplicate').submit(function(e){
    e.preventDefault();
    const form = $(this);
    const formDataDuplicate = new FormData();
    let schedule = $('#schedulePayroll').val();
    let scheduleVarchar = schedule.toString();
    formDataDuplicate.append('periode', $('#periodePayroll').val());
    formDataDuplicate.append('jadwal_pembayaran', scheduleVarchar);
    formDataDuplicate.append('keterangan', $('#descPayroll').val() ?? "");
    formDataDuplicate.append('is_regular', 1);
    formDataDuplicate.append('status', 0);
    formDataDuplicate.append('_method', 'POST');
    loading();
    $.ajax({
      url: apiUrl + '/periode-penggajian/' + $('#prevId').val() + '/duplicate',
      type: 'POST',
      data: formDataDuplicate,
      contentType: false,
      processData: false,
      success: function(response){
        $('#duplicateModal').modal('hide');
        Swal.close();
        toastr.success(response.message);
        location.href = baseUrl + '/penggajian/detail-payroll/' + response.data.id;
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
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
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
      <form>
        <div class="input-group">
          <input type="text" class="form-control" name="q" placeholder="{{ lang('Search') }}" autocomplete="off" value="{{ request('q') }}">
          {{-- <select class="form-select" name="filters[status]">
            <option value="0" {{ request('filters[status]') == 0 ? 'selected' : '' }}>{{ lang('Draft') }}</option>
            <option value="1" {{ request('filters[status]') == 1 ? 'selected' : '' }}>{{ lang('Submitted') }}</option>
            <option value="2" {{ request('filters[status]') == 2 ? 'selected' : '' }}>{{ lang('Processing') }}</option>
            <option value="3" {{ request('filters[status]') == 3 ? 'selected' : '' }}>{{ lang('Validation') }}</option>
            <option value="4" {{ request('filters[status]') == 4 ? 'selected' : '' }}>{{ lang('Preview') }}</option>
            <option value="5" {{ request('filters[status]') == 5 ? 'selected' : '' }}>{{ lang('Processing Tax') }}</option>
            <option value="6" {{ request('filters[status]') == 6 ? 'selected' : '' }}>{{ lang('Process Signed')}}</option>
            <option value="7" {{ request('filters[status]') == 7 ? 'selected' : '' }}>{{ lang('Finish') }}</option>
            <option value="8" {{ request('filters[status]') == 8 ? 'selected' : '' }}>{{ lang('Revision') }}</option>
          </select> --}}
          @permission('payroll.periode-penggajian.store')
            <a class="btn btn-primary"href="{{ route('payroll.create-payroll') }}"><i class="fa-solid fa-plus"></i></a>
          @endpermission
          @permission('payroll.periode-penggajian.destroy')
            <button class="btn btn-danger deleteAll d-none" type="button">{{ lang('Delete All') }}</button>
          @endpermission
        </div>
      </form>
    </div>
  </div>
  <div class="card-datatable">
    <div class="table-responsive">
      <table class="table table-sm table-hover table-striped table-bordered" id="table-payroll">
        <thead class="table-dark text-center">
          <tr>
            <th><input type="checkbox" id="deleteAllPeriode"></th>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('Periode') }}</th>
            <th>{{ lang('Success').' '.lang('Generate') }}</th>
            <th>{{ lang('Failed').' '.lang('Generate') }}</th>
            <th>{{ lang('Total').' '.lang('Generate') }}</th>
            <th>{{ lang('Description') }}</th>
            <th>{{ lang('Status') }}</th>
            <th>{{ lang('Created At') }}</th>
            <th>{{ lang('Updated At') }}</th>
            <th witdth="7%">{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
            <tr>
              <td class="text-center">
                  <input type="checkbox" class=" {{ $item->status != 0 ? '' : 'deleteEachPeriode' }}" value="{{ $item->id }}" {{ $item->status != 0 ? 'disabled' : '' }}>
              </td>
              <td class="text-center">{{ no($response,$loop) }}</td>
              <td class="text-center">{{ $item->periode }}</td>
              <td class="text-center">{{ count($item->penggajian) }}</td>
              <td class="text-center">{{ $item->log_generate ? count($item->log_generate[0]->failed_log_generates) : '-' }}</td>
              <td class="text-center">{{ $item->log_generate ? $item->log_generate[0]->total : '-' }}</td>
              <td>{!! $item->keterangan ?? '-' !!}</td>
              <td>{!! $item->status_display !!}</td>
              <td>{{ date('d F Y', strtotime($item->created_at)) }}</td>
              <td>{{ date('d F Y', strtotime($item->updated_at)) }}</td>
              <td class="p-0 text-center">
                @permission('payroll.periode-penggajian.store')
                  <button class="btn px-1 duplicate-periode" data-bs-toggle="tooltip" title="{{ lang('Duplicate') }}" data-prev_id="{{ $item->id }}"><i class="text-black fa-solid fa-clone"></i></button>
                @endpermission
                <a class="btn px-1" href="{{ route('payroll.detail-payroll', $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('detail periode') }}"><i class="text-info fa-solid fa-circle-info"></i></a>
                @permission('payroll.periode-penggajian.destroy')
                  <button class="btn px-1 remove" data-bs-toggle="tooltip" title="{{ lang('Delete Periode') }}" data-url="{{ api_url('/periode-penggajian/' . $item->id) }}" {{ in_array($item->status, [0, 1, 8]) ? '' : 'disabled' }}><i class="text-danger fa-solid fa-trash"></i></button>
                @endpermission
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="11" class="text-center">{{ lang('Data not found') }}</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

{{-- Modal Duplikasi --}}
<div class="modal fade" id="duplicateModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header align-items-baseline pt-2" style="margin-bottom: -10px;">
        <h5>{{lang('Duplicate Periode')}}</h5>
      </div>
      <form id="formDuplicate">
        @csrf
        <input type="text" id="prevId" hidden>
        <div class="modal-body" style="padding-top: 0px;">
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
          <div class="text-center">
            <button class="btn btn-sm btn-success" type="submit">{{lang('Save')}}</button>
            <button type="button" class="btn btn-sm btn-light shadow-none" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@include('content.payroll.modals.important-message')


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

