@extends('layouts/layoutMaster')
@section('title', lang('Manage Employee Salary'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    table_datatable('#table-employee-payroll');
    ajax_remove('.remove', response => location.reload());

    $('.add-salary').click(function(){
      $('#employeeModal').modal('show');
      $('#title-salary').text(`{{ lang('Add Employee Salary') }}`);
      $('.btn-salary').text(`{{ lang('Add') }}`);
      $('.btn-salary').addClass('btn-success');
      $('#employeeSalaryId').val('');
      $('#employeeLists').html('');
      $('#employeeSalary').val('');
      $('#employeeAllowance').val('');
    });

    $('.edit-salary').click(function(){
      $('#employeeModal').modal('show');
      $('#title-salary').text(`{{ lang('Edit Employee Salary') }}`);
      $('.btn-salary').text(`{{ lang('Update') }}`);
      $('.btn-salary').addClass('btn-warning');
      $('#employeeSalaryId').val($(this).data('id'));
      $('#employeeLists').html(`<option value="${$(this).data('user_id')}" selected>${$(this).data('user_name')}</option>`);
      $('#employeeSalary').val($(this).data('salary'));
      $('#employeeAllowance').val($(this).data('allowance'));
    });

    $('.import-salary').click(function(){
      $('#employeeImportModal').modal('show');
      $('#title-import').text(`{{ lang('Import Employee Salary') }}`);
      $('.btn-import').text(`{{ lang('Import') }}`);
      $('.btn-import').addClass('btn-success');
    });

    $('.add-component').click(function(){
      $('.component-items').append(`
        <div class="row">
          <div class="col-md-5">
            <div class="mb-2">
              <label class="form-label"></label>{{ lang('Allowance') }}</label>
              <select class="form-control" id="allowanceComponent"></select>
              <span class="invalid-feedback"></span>
            </div>
          </div>
          <div class="col-md-5">
            <div class="mb-2">
              <label class="form-label"></label>{{ lang('Nominal') }}</label>
              <input class="form-control" type="number" readonly>
              <span class="invalid-feedback"></span>
            </div>
          </div>
          <div class="col-md-2" style="margin-top: 2mm;">
            <button class="btn btn-danger remove-component" style="margin-top: 15px;" type="button" data-bs-toggle="tooltip" title="{{ lang('Remove Component') }}"><i class="fa-solid fa-x"></i></button>
          </div>
        </div>
      `);
      $('.remove-component').click(function(){
        $(this).parent().parent().remove();
      });

      $('#allowanceComponent').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: '#employeeModal',
        url: apiUrl + '/komponen-gaji',
        callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.nama,
          }
        })
      }));
    });

    $('.btn-close').click(function(){
      location.reload();
    });

    $('#employeeLists').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: $('#employeeModal'),
      url: apiUrl + '/employees?include=mapping_employee_user.user,employment_rank_function_history',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.mapping_employee_user.user_id,
              text: item.fullname,
              functionalRankId: item.employment_rank_function_history ? item.employment_rank_function_history.employment_function_id : null,
              identityNumber: item.identify_number,
              workStartDate: item.work_start_date ? item.work_start_date : null
          }
      })
    }));

    $('#employeeLists').change(function(){
      const selectedFunctionalId = $('#employeeLists').select2('data')[0].functionalRankId;
      const selectedIdentityNumber = $('#employeeLists').select2('data')[0].identityNumber;
      const selectedWorkStartDate = $('#employeeLists').select2('data')[0].workStartDate;
      $.ajax({
        url: apiUrl + '/06142ac7337f51ef376672a4ffc45338/0/' + selectedFunctionalId + '/1',
        type: 'GET',
        success: function(response){
          if (response.data[0]) {
            $('#employmentRankHistory').val(response.data[0].rankgroup);
          } else {
            Swal.fire({
              title: "No Rank History Found!",
              text: "You won't be able to revert this!",
              icon: "warning",
              showCancelButton: true,
              allowOutsideClick: false,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Add Rank History"
            }).then((result) => {
              if (result.isConfirmed) {
                location.href = baseUrl + '/status-pegawai/kelola-status/detail-status-pegawai/'+ selectedIdentityNumber;
              }
            });
            $('#employmentRankHistory').attr('placeholder', 'No Rank History Found');
          }
        }
      })
      const workStartDate = moment(selectedWorkStartDate);
      const currentDate = moment();
      const duration = moment.duration(currentDate.diff(workStartDate));
      const yearsOfWork = duration.years();
      $.ajax({
        url: apiUrl + '/pendapatan?filters[employment_rank_id]='+selectedFunctionalId+'&filters[lama_kerja]='+yearsOfWork,
        type: 'GET',
        success: function(response){
          console.log(response);
        }
      })
      // if (selectedFunctionalId == 1) {
      //   console.log('test1');
      // } else if (selectedFunctionalId == 2) {
      //   console.log('test2');
      // } else if (selectedFunctionalId == 3) {
      //   console.log('test3');
      // } else if (selectedFunctionalId == 4) {
      //   console.log('test4');
      // } else if (selectedFunctionalId == 5) {
      //   console.log('test5');
      // } else if (selectedFunctionalId == 6) {
      //   console.log('test6');
      // } else if (selectedFunctionalId == 7) {
      //   console.log('test7');
      // } else if (selectedFunctionalId == 8) {
      //   console.log('test8');
      // } else if (selectedFunctionalId == 9) {
      //   console.log('test9');
      // }
    });

    $('#formSalary').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const formEmployeeSalary = new FormData();
      formEmployeeSalary.append('id', $('#employeeSalaryId').val() ?? "");
      formEmployeeSalary.append('user_id', $('#employeeLists').val());
      formEmployeeSalary.append('gaji_pokok', $('#employeeSalary').val());
      formEmployeeSalary.append('tunjangan_jabatan', $('#employeeAllowance').val());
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
        url: apiUrl + '/setting-gaji',
        type: 'POST',
        data: formEmployeeSalary,
        processData: false,
        contentType: false,
        success: function(response){
          Swal.close();
          if ($('#employeeSalaryId').val()){
            Swal.fire({
              position: "center",
              icon: "success",
              title: response.message,
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          } else {
            Swal.fire({
              title: "Add More Employee?",
              icon: "info",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Yes"
            }).then((result) => {
              if (result.isConfirmed) {
                $('#employeeModal').modal('show');
                $('#employeeLists').html('');
                $('#employeeSalary').val('');
                $('#employeeAllowance').val('');
              } else {
                $('#employeeModal').modal('hide');
                location.reload();
              }
            });
          }
        },
        error: function(response){
          Swal.close();
          $.each((JSON.parse(response.responseText).data), function(i, e) {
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
    <li class="breadcrumb-item active">{{ lang('Setting Employee Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <div>
      <h5>{{ lang('Manage Employees Salary') }}</h5>
    </div>
    <div>
      <button class="btn btn-sm btn-success add-salary"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</button>
    <button class="btn btn-sm btn-outline-success import-salary"><i class="fa-solid fa-file-import"></i> {{ lang('export') }}</button>
    </div>
  </div>
  <div class="card-body">
    <table class="table table-bordered" id="table-employee-payroll">
      <thead class="table-dark">
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('NRP') }}</th>
          <th>{{ lang('Fullname') }}</th>
          <th>{{ lang('Salary') }}</th>
          <th>{{ lang('Allowance') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($response as $item)
        <tr>
          <td class="text-center">{{ no($response,$loop) }}</td>
          <td>{{ $item->user->username ?? '-' }}</td>
          <td>{{ $item->user->name ?? '-' }}</td>
          <td>{{ $item->gaji_pokok }}</td>
          <td>{{ $item->tunjangan_jabatan }}</td>
          <td>
            <button class="btn px-1 edit-salary"
            data-id="{{ $item->id }}"
            data-user_id="{{ $item->user_id }}"
            data-user_name="{{ $item->user->name }}"
            data-salary="{{ round($item->gaji_pokok, 0) }}"
            data-allowance="{{ round($item->tunjangan_jabatan, 0) }}"
            data-bs-toggle="tooltip"
            title="{{ lang('Edit salary') }}">
              <i class="text-warning fa-solid fa-pen-to-square"></i>
            </button>
            <button class="btn remove" data-url="{{ api_url('/setting-gaji/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete employee in periode') }}"><i class="text-danger fa-solid fa-trash"></i></button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- <div class="modal fade" id="employeeModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-salary"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formSalary">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="id" id="employeeSalaryId">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employee') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id" id="employeeLists"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Income') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id" id="incomeLists"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Salary') }}</label>
            <input class="form-control" name="gaji_pokok" type="number" id="employeeSalary">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Allowance') }}</label>
            <input class="form-control" name="tunjangan_jabatan" type="number" id="employeeAllowance">
            <span class="invalid-feedback"></span>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-salary" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div> --}}

<div class="modal fade" id="employeeModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-salary"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formSalary">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="id" id="employeeSalaryId">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employee') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id" id="employeeLists"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employee Rank') }}</label>
            <input class="form-control" type="text" id="employmentRankHistory" disabled>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Basic Salary') }}</label>
            <input class="form-control" name="gaji_pokok" type="number" id="employeeSalary" readonly>
            <span class="invalid-feedback"></span>
          </div>
          <div class="d-flex justify-content-end">
            <button class="btn btn-sm px-0 add-component" type="button" data-bs-toggle="tooltip" title="{{ lang('Add Component') }}"><i class="text-success fas fa-plus"></i></button>
          </div>
          <div class="component-items"></div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Total Allowance') }}</label>
            <input class="form-control" name="tunjangan_jabatan" type="number" id="employeeAllowance" readonly>
            <span class="invalid-feedback"></span>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-salary" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- <div class="modal fade" id="employeeImportModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-import"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formImportSalary">
        @csrf
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Import File') }}</label>
            <input class="form-control" type="file" name="" id="importSalary">
            <span class="invalid-feedback"></span>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-import" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div> --}}
@endsection
