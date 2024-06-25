@extends('layouts/layoutMaster')

@section('title', lang('Request History'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<style>
.pdf-body {
      background-image: url('/assets/img/loading.gif');
      background-repeat: no-repeat;
      background-position: center;
  }
</style>
@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    table_datatable('#table-employees', 0 ,'desc', 20);

    $('.new-request').click(function(){
      $('#employee-list').html('');
      $('.employee-unit').val('');
      $('.employee-nrp').val('');
      $('.employee-position').val('');
      $('.employee-email').val('');
      $('.employee-contact').val('');
      $('.employee-name').val('');
      $('#body-request').html('');
      $('.warning-text').addClass('d-none');
      $('.btn-send').addClass('disabled');
    });

    $('#employee-list').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#requestModal',
      url: apiUrl + '/employees?include=mapping_employee_user.user.ptkp,employment_rank_function_history.employment_rank,position_history.position.work_location,contacts&get_all=true&active_status=1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.identify_number,
          text: item.fullname,
          unitEmployee: item.position_history ? item.position_history.position.work_location.detail_name : '',
          positionEmployee: item.position_history ? item.position_history.position.detail_name : '',

        }
      })
    }));

    $('#employee-list').change(function(){
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      var selectedidentity = $(this).select2("data")[0].identify_number;
      var selectedUnit = $(this).select2("data")[0].unitEmployee;
      var selectedName = $(this).select2("data")[0].text;
      $('.employee-unit').val(selectedUnit);
      $('.employee-nrp').val(selectedidentity);
      $('.employee-name').val(selectedName);
      $('.employee-position').val($(this).select2("data")[0].positionEmployee);
      $.ajax({
        url: apiUrl + '/8386c04d4c9a631ead065bf69e16227f/'+ selectedidentity,
        type: 'GET',
        success: function(response){
          Swal.close();
          emailEmployee = response.Data.filter((item)=> item.id_contacttype == 2);
          contactEmployee = response.Data.filter((item)=> item.id_contacttype == 11);
          $('.employee-email').val(emailEmployee[0] ? emailEmployee[0].account_value : `{{ lang('No Email Found') }}`);
          $('.employee-contact').val(contactEmployee[0] ? contactEmployee[0].account_value : `{{ lang('No Contact Found') }}`);
          if (emailEmployee && selectedUnit && selectedidentity) {
            $('.warning-text').addClass('d-none');
            $('.btn-send').removeClass('disabled');
            $('#body-request').html('buatkan email pegawai atas nama '+ selectedName + ' , NRP: ' + selectedidentity + ' ,Email: '+ $('.employee-email').val() + ', no: ' + $('.employee-contact').val());
          } else {
            $('.warning-text').removeClass('d-none');
            $('.btn-send').addClass('disabled');
            $('#body-request').html('');
          }
        }
      });
    });

    $('#form-request').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const formRequest = new FormData();
      const formAccount = new FormData();
      formAccount.append('username', $('.employee-nrp').val());
      formAccount.append('email', $('.employee-email').val());
      formAccount.append('name', $('.employee-name').val());
      formAccount.append('roles[]', 'staff');
      formAccount.append('status', 0);
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/users',
        type: 'POST',
        data: formAccount,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          Swal.fire({
            title: 'Success',
            text: response.message,
            icon: 'success',
            confirmButtonText: 'OK',
          }).then((result) => {
            if (result.isConfirmed) {
              location.reload();
            }
          })
          // formRequest.append('project_name', 'Email Baru OKH');
          // formRequest.append('project_cat_code', '/RQST/IT.UIII/MAIL/CU/VII/');
          // formRequest.append('desc', $('#body-request').val());
          // formRequest.append('date', new Date().toLocaleDateString('en-GB', {day: '2-digit',month: '2-digit',year: 'numeric'}).replace(/\//g, '-'))
          // formRequest.append('time', new Date().toLocaleTimeString('en-GB'));
          // $.ajax({
          //   url: apiUrl + '/ticket',
          //   type: 'POST',
          //   data: formRequest,
          //   contentType: false,
          //   processData: false,
          //   success: function(response){
          //     Swal.close();
          //     Swal.fire({
          //       title: 'Success',
          //       text: 'Request Success',
          //       icon: 'success',
          //       confirmButtonText: 'OK',
          //     }).then((result) => {
          //       if (result.isConfirmed) {
          //         location.reload();
          //       }
          //     })
          //   },
          //   error: function(res){
          //     Swal.close();
          //     Swal.fire({
          //       title: 'Error',
          //       text: JSON.parse(res.responseText).message,
          //       icon: 'error',
          //       confirmButtonText: 'OK',
          //     })
          //     $.each((JSON.parse(res.responseText).errors), function(i, e) {
          //         toastr.error(e);
          //         if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
          //             $(form).find("[name='" + i + "']").addClass('is-invalid');
          //             $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
          //             if ($(form).find("[name='" + i + "']").is(':radio')) {
          //                 $(form).find("[name='" + i + "']").parent().parent()
          //                     .siblings(
          //                         '.invalid-feedback').html(e);
          //             }
          //             if ($(form).find("[name='" + i + "']").is(':checkbox')) {
          //                 $(form).find("[name='" + i + "']").parent().parent()
          //                     .siblings(
          //                         '.invalid-feedback').html(e);
          //             }
          //             if (focus) {
          //                 $(form).find("[name='" + i + "']").focus();
          //                 focus = false;
          //             }
          //         }
          //     });
          //   }
          // })
        },
        error: function(res){
          Swal.close();
          Swal.fire({
            title: 'Error',
            text: JSON.parse(res.responseText).message,
            icon: 'error',
            confirmButtonText: 'OK',
          })
          $.each((JSON.parse(res.responseText).errors), function(i, e) {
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

    })
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('employee-data.data-pegawai') }}">{{ lang('Manage Employees') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Manage Request History') }}
        </h5>
    </div>
    <div>
      <form>
        <div class="input-group">
          <button type="button" class="btn btn-sm btn-secondary new-request" data-bs-toggle="modal" data-bs-target="#requestModal">
            <i class="fas fa-user-circle"></i> {{ lang('Request New') }}
          </button>
        </div>
      </form>
    </div>
  </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-striped" id="table-employees">
          <thead class="table-dark">
            <tr>
              <th>{{ lang('NRP') }}</th>
              <th>{{ lang('Fullname') }}</th>
              <th>{{ lang('Active Status') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            {{-- @foreach ($response as $item)
            @php
                $work_start_date = Carbon\Carbon::parse($item->work_start_date)->diff(Carbon\Carbon::now());
            @endphp
            <tr>
              <td>{{ $item->identify_number }}</td>
              <td>{{ $item->name }}</td>
              <td>{{ $item->employee_status }}</td>
              <td>{{ $work_start_date->y }} Tahun {{ $work_start_date->m }} Bulan {{ $work_start_date->d }} Hari</td>
              <td>{{ Carbon\Carbon::parse($item->birthdate)->diff(Carbon\Carbon::now())->y }}</td>
              <td class="text-center">{!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>
                <a href="{{ route('data-pegawai.show', $item->employee_identity_number) }}" data-bs-toggle="tooltip" title="detail">
                  <i class="text-info fas fa-circle-info mx-2"></i>
                </a>
                <a href="{{ route('data-pegawai.edit', $item->employee_identity_number) }}" data-bs-toggle="tooltip" title="Edit">
                  <i class="text-warning fas fa-pen"></i>
                </a>
                <a href="{{ api_url('/') }}"></a>
              </td>
            </tr>
            @endforeach --}}
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- modal import --}}
<div class="modal fade" id="requestModal" data-bs-backdrop="static">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Request SSO') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="form-request">
              @csrf
              <input type="hidden" name="name" class="employee-name">
              <div class="mb-3">
                  <label class="form-label">{{ lang('Employee') }} <span class="text-danger">*</span></label>
                  <select class="form-select" id="employee-list"></select>
                  <span class="invalid-feedback"></span>
              </div>
              <div class="d-flex justify-content-between">
                <div class="mb-3 me-1">
                  <label class="form-label">{{ lang('NRP') }} </label>
                  <input class="form-control employee-nrp" name="username" type="text">
                </div>
                <div class="mb-3 me-1">
                  <label class="form-label">{{ lang('Email') }} </label>
                  <input class="form-control employee-email" name="email" type="text">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Contact') }} </label>
                  <input class="form-control employee-contact" type="text">
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Unit').' & '.lang('Position') }} </label>
                <div class="input-group">
                  <input class="form-control employee-unit" type="text">
                  <input class="form-control employee-position" type="text">
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Description') }} </label>
                <textarea class="form-control" name="" id="body-request" cols="20" rows="10"></textarea>
              </div>
              <small class="text-danger d-none warning-text">{{ '*'.lang('Make sure all data is filled') }}</small>
              <div class="text-end">
                  <button class="btn btn-sm btn-secondary btn-send disabled" type="submit">{{ lang('Send') }}</button>
                  <button type="button" class="btn btn-sm btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
              </div>
          </form>
        </div>
      </div>
  </div>
</div>


@endsection
