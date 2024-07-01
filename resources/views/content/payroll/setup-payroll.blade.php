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
@include('content.payroll.scripts')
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
    url: apiUrl + '/employees?include=mapping_employee_user.user',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.identity_card_number,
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
            $('#employeeLists').append(`<option value="${element.identity_card_number}" selected>${element.fullname}</option>`);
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
      formDataPeriode.append('periode', $('#periodePayroll').val());
      var schedule = $('#schedulePayroll').val();
      var scheduleVarchar = schedule.toString();
      formDataPeriode.append('jadwal_pembayaran', scheduleVarchar);
      formDataPeriode.append('keterangan', $('#descPayroll').val() ?? "");
      formDataPeriode.append('is_rutin', 1);
      formDataPeriode.append('_method', 'POST');
      $('#loadingModal').modal('show');
      $('#periodeModal').modal('hide');
      $.ajax({
        url: apiUrl + '/periode-penggajian',
        type: 'POST',
        data: formDataPeriode,
        contentType: false,
        processData: false,
        success: function(response){
          let resPeriodId = response.data.id;
          getEmployeeSalary(0, resPeriodId, '');
          // location.reload();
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

  $('#deleteAllPeriode').click(function(){
    if ($(this).is(':checked')) {
      $('.deleteEachPeriode').prop('checked', true);
      $('.deleteAll').removeClass('d-none');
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
    success: function(response){
      ResEmployees = response.data;
      let emailNull = 0;
      let nrpNull = 0;
      let rankNull = 0;
      let workStartDateNull = 0;
      let positionNull = 0;
      let bankNull = 0;
      let bankNumberNull = 0;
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
              <a href="`+baseUrl+`/kelola-posisi/kelola-data-pegawai" target="_blank">${value.fullname}</a>
            </div>
          </div>`);
          positionNull++;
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
      });
      $('.total-email').html(emailNull);
      $('.total-nrp').html(nrpNull);
      $('.total-rank').html(rankNull);
      $('.total-work-date').html(workStartDateNull);
      $('.total-position').html(positionNull);
      $('.total-bank-account').html(bankNull);
      $('.total-bank-number').html(bankNumberNull);
      if (emailNull == 0 && nrpNull == 0 && rankNull == 0 && workStartDateNull == 0 && positionNull == 0 && bankNull == 0 && bankNumberNull == 0) {
        Swal.close();
        Swal.fire({
          position: "center",
          icon: "success",
          title: "All employee data is complete",
          showConfirmButton: false,
          timer: 1500
        });
      } else {
        Swal.close();
        $('#importantModal').modal('show');
      }
    },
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
      <button class="btn btn-sm btn-danger deleteAll d-none">{{ lang('Delete All') }}</button>
    </div>
  </div>
  <div class="card-datatable">
    <div class="table-responsive">
      <table class="table table-sm table-hover table-striped" id="table-payroll">
        <thead class="table-dark text-center">
          <tr>
            <th><input type="checkbox" id="deleteAllPeriode"></th>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('Periode') }}</th>
            <th>{{ lang('Employees generate') }}</th>
            <th width=50%>{{ lang('Description') }}</th>
            <th width=20%>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
            <tr>
              <td class="text-center"><input type="checkbox" class="deleteEachPeriode" value="{{ $item->id }}"></td>
              <td class="text-center">{{ no($response,$loop) }}</td>
              <td class="text-center">{{ $item->periode }}</td>
              <td class="text-center">{{ count($item->penggajian) }}</td>
              <td>{!! $item->keterangan ?? '-' !!}</td>
              <td class="p-0 text-center">
                <a class="btn" href="{{ route('payroll.detail-payroll', $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('detail periode') }}"><i class="text-info fa-solid fa-circle-info"></i></a>
                <button class="btn px-1 edit-periode"
                data-bs-target="#periodeModal"
                data-bs-toggle="modal"
                data-bs-toggle="tooltip"
                data-periode_id="{{ $item->id }}"
                title="{{ lang('Edit Periode') }}"><i class="text-warning fa-solid fa-pen-to-square"></i></button>
                <button class="btn remove" data-bs-toggle="tooltip" title="{{ lang('Delete Periode') }}" data-url="{{ api_url('/periode-penggajian/' . $item->id) }}"><i class="text-danger fa-solid fa-trash"></i></button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center">{{ lang('Data not found') }}</td>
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

<div class="modal fade" id="periodeModal">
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
            <input class="form-control" type="date" name="periode" id="schedulePayroll" placeholder="{{ lang('Periode') }}">
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="descPayroll"></textarea>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id" id="employeeLists" multiple></select>
          </div>
          <button class="btn btn-sm btn-primary" id="allEmployees" type="button">{{ lang('All Employees') }}</button>
          <div class="text-center">
            <button class="btn btn-sm btn-periode" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="importantModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCenterTitle">{{ lang('Payroll Checklist') }}</h5>
      </div>
      <div class="modal-body">
        <p>{{ lang('We Recomended to make sure this data is fullfill') }}</p>
        <div class="accordion" id="accordionStyle1">
          {{-- email employees --}}
          <div class="accordion-item card d-none email-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingEmail">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-regular fa-envelope"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-email"></span>
                </div>
                {{ lang('Checking employee email not yet set need action!') }}
              </button>
            </h2>
            <div id="accordingEmail" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-email-list"></div>
              </div>
            </div>
          </div>
          {{-- identity employees --}}
          <div class="accordion-item card d-none identity-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingIdentity">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-regular fa-address-card"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-nrp"></span>
                </div>
                {{ lang('Checking employee not yet have NRP need action!') }}
              </button>
            </h2>
            <div id="accordingIdentity" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-identity-list"></div>
              </div>
            </div>
          </div>
          {{-- rank employees --}}
          <div class="accordion-item card d-none rank-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingRank">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-ranking-star"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-rank"></span>
                </div>
                {{ lang('Checking employee not set rank need to action!') }}
              </button>
            </h2>
            <div id="accordingRank" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-rank-list"></div>
              </div>
            </div>
          </div>
          {{-- work start date employees --}}
          <div class="accordion-item card d-none work-start-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingWorkDate">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-calendar-days"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-work-date"></span>
                </div>
                {{ lang('Employee not set work start date need to action!') }}
              </button>
            </h2>
            <div id="accordingWorkDate" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-work-start-list"></div>
              </div>
            </div>
          </div>
          {{-- position employees --}}
          <div class="accordion-item card d-none position-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingPosition">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-users-between-lines"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-position"></span>
                </div>
                {{ lang('Employee not set position need to action!') }}
              </button>
            </h2>
            <div id="accordingPosition" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-position-list"></div>
              </div>
            </div>
          </div>
          {{-- bank employees --}}
          <div class="accordion-item card d-none bank-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingBank">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-building-columns"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-bank-account"></span>
                </div>
                {{ lang('Employee not set Bank Account please add first!') }}
              </button>
            </h2>
            <div id="accordingBank" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-bank-list"></div>
              </div>
            </div>
          </div>
          {{-- bank number employees --}}
          <div class="accordion-item card d-none bank-number-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingBankNumber">
                <div class="dropdown-toggle hide-arrow pe-3">
                  <i class="fa-solid fa-money-check-dollar"></i>
                  <span class="badge bg-danger rounded-pill badge-notifications notification-count hide total-bank-number"></span>
                </div>
                {{ lang('Employee Bank Number not set yet please add first!') }}
              </button>
            </h2>
            <div id="accordingBankNumber" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-bank-number-list"></div>
              </div>
            </div>
          </div>
          {{-- ptkp employees --}}
          <div class="accordion-item card d-none ptkp-employees">
            <h2 class="accordion-header">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordingFamily">
                <i class="fa-solid fa-people-roof"></i>
                {{ lang('PTKP employee not set yet please add first!') }}
              </button>
            </h2>
            <div id="accordingFamily" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
              <div class="accordion-body">
                <div class="employees-family-list"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-sm btn-danger btn-force-proceed" data-bs-dismiss="modal">{{ lang('Proceed Anyway') }}</button>
        <button type="button" class="btn btn-sm btn-secondary btn-return-home">{{ lang('Return to Home') }}</button>
      </div>
    </div>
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

