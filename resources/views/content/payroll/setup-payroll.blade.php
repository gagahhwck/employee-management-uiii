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
  ajax_remove('.remove', response => location.reload());

  $('.add-periode').click(function(){
    $('#title-periode').html(`{{ lang('Add Periode') }}`);
    $('#periodePayroll').val('');
    $('#schedulePayroll').val('');
    $('#descPayroll').val('');
    $('#employeeLists').html(``);
    $('.btn-periode').html(`{{ lang('Save') }}`);
    $('.btn-periode').addClass('btn-primary');
  });

  $('.edit-periode').click(function(){
    $('#title-periode').html(`{{ lang('edit Periode') }}`);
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
    const form = $(this);
    const formDataPeriode = new FormData();
    const formDataEmployees = new FormData();
    formDataPeriode.append('periode', $('#periodePayroll').val());
    var schedule = $('#schedulePayroll').val();
    var scheduleVarchar = schedule.toString();
    formDataPeriode.append('jadwal_pembayaran', scheduleVarchar);
    formDataPeriode.append('keterangan', $('#descPayroll').val() ?? "");
    formDataPeriode.append('is_rutin', 1);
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
      type: 'POST',
      data: formDataPeriode,
      contentType: false,
      processData: false,
      success: function(response){
        let resPeriodId = response.data.id;
        $.each($('#employeeLists').val(), function(index, value) {
          $.ajax({
            url: apiUrl + '/employees/'+value+'?include=mapping_employee_user,position_history.position,bank_account,employment_status_history',
            type: 'GET',
            success: function(response){
              formDataEmployees.append('periode_penggajian_id', resPeriodId);
              formDataEmployees.append('user_id', response.data.mapping_employee_user ? response.data.mapping_employee_user.user_id : '');
              formDataEmployees.append('nama', response.data.fullname);
              formDataEmployees.append('nrp', response.data.employment_status_history ? response.data.employment_status_history.employee_identify_number : '');
              formDataEmployees.append('golongan', '');
              formDataEmployees.append('jabatan', response.data.position_history ? response.data.position_history.position.detail_name : '');
              formDataEmployees.append('no_rekening', response.data.bank_account ? response.data.bank_account.account_number : '');
              formDataEmployees.append('bank', '');
              formDataEmployees.append('ptkp', '');
              formDataEmployees.append('status', '0');
              let settingGaji = {};
              if (response.data.mapping_employee_user != null) {
                $.ajax({
                url: apiUrl + '/setting-gaji/'+response.data.mapping_employee_user.user_id,
                type: 'GET',
                success: function(response){
                  console.log(response);
                  settingGaji = response.data;
                }
              })
              }
              // console.log(settingGaji);
              $.ajax({
                url: apiUrl + '/penggajian',
                type: 'POST',
                data: formDataEmployees,
                contentType: false,
                processData: false,
                success: function(response){
                  let penggajianId = response.data.id;
                  // GET KOMPONEN GAJI
                  $.ajax({
                    url: apiUrl + '/komponen-gaji?include=tipe_gaji',
                    type: 'GET',
                    success: function(response){
                      let gajiPokokId = '';
                      console.log(response.data);
                      response.data.forEach(function(item) {
                        const formDataEmployeeGaji = new FormData();
                        // GAJI
                        formDataEmployeeGaji.append('penggajian_id', penggajianId);
                        formDataEmployeeGaji.append('nama', item.nama);
                        formDataEmployeeGaji.append('tipe_gaji_id', item.tipe_gaji_id);

                        if (item.nama == 'Gaji Pokok') {
                          formDataEmployeeGaji.append('nominal', settingGaji.gaji_pokok ?? 0);
                          formDataEmployeeGaji.append('persentase_gaji', 100);
                        } else if (item.nama == 'Tunjangan Jabatan') {
                          formDataEmployeeGaji.append('nominal', settingGaji.tunjangan_jabatan ?? 0);
                          formDataEmployeeGaji.append('persentase_gaji', 100);
                        } else if (item.nama == 'Tunjangan Kinerja') {
                          formDataEmployeeGaji.append('nominal', settingGaji.tunjangan_kinerja ?? 0);
                          formDataEmployeeGaji.append('persentase_gaji', 100);
                        } else if (item.nama == 'Tunjangan Beras') {
                          formDataEmployeeGaji.append('nominal', settingGaji.tunjangan_beras ?? 0);
                          formDataEmployeeGaji.append('persentase_gaji', 100);
                        } else if (item.nama == 'Tunjangan Suami/Istri') {
                          formDataEmployeeGaji.append('persentase_gaji', 10);
                          formDataEmployeeGaji.append('persentase_gaji_id', gajiPokokId);
                          formDataEmployeeGaji.append('nominal', 0);
                        } else if (item.nama == 'Tunjangan Anak') {
                          formDataEmployeeGaji.append('persentase_gaji', 2);
                          formDataEmployeeGaji.append('persentase_gaji_id', gajiPokokId);
                          formDataEmployeeGaji.append('nominal', 0);
                        }
                        $.ajax({
                          url: apiUrl + '/gaji',
                          type: 'POST',
                          data: formDataEmployeeGaji,
                          contentType: false,
                          processData: false,
                          success: function(response){
                            if (response.data.nama == 'Gaji Pokok') {
                              gajiPokokId = response.data.id;
                            }
                          }
                        })
                      });
                    }
                  })
                },
                error: function(error){
                  console.log(error);
                }
              });
            }
          })
        });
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
      <thead class="table-dark text-center">
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('Periode') }}</th>
          <th width=50%>{{ lang('Description') }}</th>
          <th width=20%>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($response as $item)
        <tr>
          <td class="text-center">{{ no($response,$loop) }}</td>
          <td class="text-center">{{ $item->periode }}</td>
          <td>{!! $item->keterangan ?? '-' !!}</td>
          <td class="p-0">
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
            <input class="form-control" type="date" name="periode" id="schedulePayroll" placeholder="{{ lang('Periode') }}">
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="descPayroll"></textarea>
          </div>
          {{-- <div class="mb-2">
            <div class="form-check" data-bs-target="tooltip" title="ini wajib diisi untuk membedakan apakah beriode ini penggajian atau thr atau bonus">
              <input class="form-check-input" type="checkbox" value="" id="isRoutine">
              <label class="form-check-label" for="isRoutine">
                {{ lang('is Routine') }}
              </label>
            </div>
          </div> --}}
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

@endsection

