@extends('layouts.layoutMaster')
@section('title', lang('Manage Increase Salary'))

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
    ajax_remove('.remove', response => location.reload());

    let table = $('#componentDataTable').DataTable({
      processing: true,
      serverSide: true,
      searching: true,
      ordering: false,
      ajax: function(data, callback){
        let page = Math.floor(data.start / data.length) + 1;
        let keywords = data.search.value;
        $.ajax({
          url: "{{ config('api.payroll') }}" + '/setting-gaji',
          data: {
            page: page,
            per_page: data.length,
            include: 'user.mapping_employee_user.employee.position_history.position,pendapatan,update_by,create_by,approve_by',
            ...(keywords ? { q: keywords } : {})
          },
          type: 'GET',
          dataType: 'json',
          success: function(res){
            console.log(res);
            callback({
              draw: data.draw,
              recordsTotal: res.total,
              recordsFiltered: res.total,
              data: res.data
            });
          }
        })
      },
      columns: [
        {data: null, title:'No', render: function(data, type, row, meta){
          return meta.row + meta.settings._iDisplayStart + 1;
        }},
        {data:null, title:"{{ lang('Employee') }}", render: function(data, type, row){
          const employeeName = row.user ? row.user.mapping_employee_user ? row.user.mapping_employee_user.employee ? row.user.mapping_employee_user.employee.fullname : '-' : '-' : '-';
          const employeePosition = row.user ? row.user.mapping_employee_user ? row.user.mapping_employee_user.employee ? row.user.mapping_employee_user.employee.position_history ? row.user.mapping_employee_user.employee.position_history.position ? row.user.mapping_employee_user.employee.position_history.position.detail_name : '-' : '-' : '-' : '-' : '-';
          return `${employeeName} <br><small class="text-muted">${employeePosition}</small>`;
        }},
        {data:null, title:"{{ lang('Income Nominal') }}", render: function(data, type, row){
          return row.pendapatan ? rupiah(row.pendapatan.nominal) : '-';
        }},
        {data:null, title:"{{ lang('SK Data') }}", render: function(data, type, row){
          return row.sk_gaji ? `<a href="${minio_url(row.sk_gaji)}" data-fancybox><i class="fa-solid fa-file-contract"></i></a>` : '-';
        }},
        {data:null, title:"{{ lang('SK Date') }}", render: function(data, type, row){
          return row.tanggal_berlaku_sk_gaji ? toDateInputFormat(row.tanggal_berlaku_sk_gaji) : '-';
        }},
        {data:null, title:"{{ lang('Create By') }}", render: function(data, type, row){
          return row.create_by ? row.create_by.username : '-';
        }},
        {data:null, title:"{{ lang('Update By') }}", render: function(data, type, row){
          return row.update_by ? row.update_by.username : '-';
        }},
        {data:null, title:"{{ lang('Approve By') }}", render: function(data, type, row){
          return row.approve_by ? row.approve_by.username : '-';
        }},
        {data:null, title:"{{ lang('Created At') }}", render: function(data, type, row){
          return row.created_at ? toDateInputFormat(row.created_at) : '-';
        }},
        {data:null, title:"{{ lang('Updated At') }}", render: function(data, type, row){
          return row.updated_at ? toDateInputFormat(row.updated_at) : '-';
        }},
        {data:null, title:"{{ lang('Action') }}", orderable: false, searchable: false, render: function(data, type, row){
          let buttons = '';
            buttons += `<button class="btn px-1 edit-data"
              data-bs-toggle="tooltip"
              data-id="${row.id}"
              data-employee="${row.user ? row.user.mapping_employee_user ? row.user.mapping_employee_user.employee ? row.user.mapping_employee_user.employee.fullname : '' : '' : ''}"
              data-user_id="${row.user_id}"
              data-document="${row.sk_gaji ? minio_url(row.sk_gaji) : ''}"
              data-expired="${row.tanggal_berlaku_sk_gaji}"
              title="{{ lang('Edit Data') }}">
                <i class="text-warning fa-solid fa-pen-to-square"></i>
              </button>`;
            buttons += `<button class="btn px-1 remove" data-url="{{ config('api.payroll') }}/setting-gaji/${row.id}" data-bs-toggle="tooltip" title="{{ lang('Delete Data') }}"><i class="text-danger fa-solid fa-trash"></i></button>`;
          return buttons;
        }}
      ]
    })

    $('.add-data').click(function(){
      $('#dataModal').modal('show');
      $('#title-data').text(`{{ lang('Add Data') }}`);
      $('.btn-data').html(`{{ lang('Add') }}`);
      $('#employeeId').html('');
      $('#employeeId').attr('disabled', false);
      $('#skGaji').val('');
      let currentDate = new Date();
      let futureDate = new Date(currentDate.setFullYear(currentDate.getFullYear() + 2));
      $('#expiredDate').val(futureDate.toISOString().split('T')[0]);
      $('.btn-data').removeClass('btn-warning');
      $('.btn-data').addClass('btn-success');
    });

    $(document).on('click', '.edit-data', function(){
      $('#dataModal').modal('show');
      $('#title-data').text(`{{ lang('Edit Data') }}`);
      $('#settingGajiId').val($(this).data('id'));
      $('#employeeId').html(`<option value="${$(this).data('user_id')}">${$(this).data('employee')}</option>`);
      $('#employeeId').attr('disabled', true);
      if ($(this).data('document')){
        $('#previewDocument').removeClass('d-none');
        $('#previewDocument').attr('href', $(this).data('document'));
      } else {
        $('#previewDocument').addClass('d-none');
      }
      $('#expiredDate').val($(this).data('expired'));
      $('.btn-data').html(`{{ lang('Update') }}`);
      $('.btn-data').removeClass('btn-success');
      $('.btn-data').addClass('btn-warning');
    });

    $(document).on('click', '.remove', function(){
      let url = $(this).data('url');
      Swal.fire({
        title: "{{ lang('Are you sure?') }}",
        text: "{{ lang('You wont be able to revert this!') }}",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: "{{ lang('Yes, delete it!') }}",
        cancelButtonText: "{{ lang('Cancel') }}"
      }).then((result) => {
        if (result.isConfirmed) {
          loading();
          $.ajax({
            url: url,
            type: 'DELETE',
            success: function(response){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: response.message,
                showConfirmButton: false,
                timer: 1500,
              });
              table.ajax.reload();
            },
            error: function(res){
              Swal.close();
              toastr.error(JSON.parse(res.responseText).message);
            }
          })
        }
      });
    });

    $('#employeeId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#dataModal',
      url: "{{ config('api.ema') }}" + '/employees?include=mapping_employee_user.user&active_status=1',
      callback: (response) => response.data.map(function(item) {
        console.log(item);
        return {
            id: item.mapping_employee_user ? (item.mapping_employee_user.user ? item.mapping_employee_user.user.username : '') : '',
            text: item.fullname,
        }
      })
    }));

    $('#form-basic-salary').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formData = new FormData();
      formData.append('id', $('#settingGajiId').val() ?? '');
      formData.append('user_id', $('#employeeId').val());
      formData.append('tanggal_berlaku_sk_gaji', $('#expiredDate').val());
      if ($('#skGaji')[0].files.length > 0){
        formData.append('sk_gaji', ($("#skGaji")[0].files[0]));
      }
      loading();
      $.ajax({
        url: "{{ config('api.payroll') }}" + '/setting-gaji',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "success",
            title: response.message,
            showConfirmButton: false,
            timer: 1500,
          });
          $('#dataModal').modal('hide');
          table.ajax.reload();
        },
        error: function(res){
          Swal.close();
          if (JSON.parse(res.responseText).message == 'data not configured') {
            Swal.fire({
              position: "center",
              icon: "error",
              title: "Some Data not configured properly",
              text: "Please check period employee or inpassing data",
              showConfirmButton: true,
              confirmButtonText: "OK",
            });
          }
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
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Configuration') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Salary Increase Employees') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <div>
      <h5>{{ lang('Increase Salary Employees') }}</h5>
    </div>
    <div>
      @permission('payroll.setting-gaji.store')
        <button class="btn btn-sm btn-success add-data"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</button>
      @endpermission
    </div>
  </div>
  <div class="card-datatable table-responsive pt-0">
    <table class="table table-bordered" id="componentDataTable">
      <thead class="table-maritime"></thead>
    </table>
  </div>
</div>

<div class="modal fade" id="dataModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-data"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-basic-salary" action="{{ api_url('payroll', '/setting-gaji') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="id" id="settingGajiId">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="user_id" id="employeeId"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Document') }}</label>
            <div class="input-group">
              <input class="form-control" type="file" name="sk_gaji" id="skGaji" accept="application/pdf">
              <button class="btn btn-sm btn-primary d-none" id="previewDocument" type="button" data-fancybox><i class="fa-solid fa-file-contract"></i></button>
            </div>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Expired Date') }} <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="tanggal_berlaku_sk_gaji" id="expiredDate">
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer justify-content-center">
          <button class="btn btn-sm btn-data" type="submit"></button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- <div class="modal fade" id="componentImportModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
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
            <input class="form-control" type="file" name="" id="import">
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
