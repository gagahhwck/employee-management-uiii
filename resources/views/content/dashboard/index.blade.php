@extends('layouts/layoutMaster')
@section('title', lang('Home'))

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

@section('page-script')
<script>
  $('document').ready(function(){
    $('.edit-data').click(function(){
      $('#increaseDocumentModal').modal('show');
    });

    $('#evidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#increaseDocumentModal',
      url: apiUrl + '/6e0a2791ef2515a50a5e2d76c2ad84c6/35/6',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.type_id,
              text: item.type_name,
          }
      })
    }));

    $('.edit-data').click(function(){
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

    $('#employeeId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#dataModal',
      url: apiUrl + '/employees?include=mapping_employee_user.user&active_status=1',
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
        url: apiUrl + '/setting-gaji',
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
          location.reload();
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
    });
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item active">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
  </ol>
</nav>
@role('Admin OKH')
<div class="accordion mt-3 accordion-header-primary" id="accordionStyle1">
  <div class="card accordion-item active">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#attendance-according" aria-expanded="true">
        {{ lang('Attendance') }}
      </button>
    </h2>
    <div id="attendance-according" class="accordion-collapse collapse show" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        <div class="row justify-content-center">
          @foreach ($response->present_by_status as $item)
          <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6 mb-4">
            <div class="card">
              <div class="card-body text-center">
                <span class="d-block mb-1 text-nowrap">{{ $item->name }}</span>
                <h2 class="mb-0">{{ $item->count }}</h2>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <div class="card">
          <div class="card-header">
            <h5 class="m-0 pt-1 font-weight-bold float-left">{{ lang('Attendance') }}</h5>
          </div>
          <div class="card-body">
            <form class="mb-4">
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">{{ lang('Date') }}</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" name="date" id="date" value="{{ request('date', date('Y-m-d')) }}">
                </div>
              </div>
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">{{ lang('Search') }}</label>
                <div class="col-sm-10">
                  <div class="input-group">
                    <input type="search" class="form-control" name="q" id="q" placeholder="Search ..." value="{{ request('q') }}">
                    <button class="btn btn-outline-primary btn-loading" type="submit" style="z-index: 0;">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                </div>
              </div>
            </form>
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" >
                  <thead>
                      <tr>
                          <th>{{ lang('Employee') }}</th>
                          <th><a class="th-link text-body" href="#" data-sort="present_status_id">{{ lang('Status') }}</a></th>
                          <th><a class="th-link text-body" href="#" data-sort="check_in">{{ lang('Check In') }}</a></th>
                          <th><a class="th-link text-body" href="#" data-sort="check_out">{{ lang('Check Out') }}</a></th>
                          <th>{{ lang('Working Hours') }}</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse ($response->data as $present)
                        <tr>
                          <td>
                              <div class="d-inline-flex">
                                  <a href="{{ $present->photo_url ? minio_url($present->photo_url) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="avatar me-3">
                                      <img alt="Image placeholder" src="{{ $present->photo_url ? minio_url($present->photo_url) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" class="rounded-circle" style="object-fit:cover; object-position: top">
                                  </a>
                                  <div>
                                      <a class="mb-0" href="{{ $present->user ? route('presents.user', $present->user->username) : '' }}" title="Click to Detail" data-bs-toggle="tooltip">
                                          {{ $present->user->name }}
                                      </a>
                                      <div class="name mb-0 text-muted" style="font-size: 10pt">{{ $present->user->mapping_employee_user?->employment_status_history?->employee_identify_number ?? '-' }}</div>
                                  </div>
                              </div>
                          </td>
                          <td>{{ $present->present_status->name ?? "" }}</td>
                          @if ($present->check_in)
                              <td>
                                <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ str_replace('[', '', str_replace(']','', $present->point_check_in)) }}">
                                  {{ date('H:i:s', strtotime($present->check_in)) }}
                                </a>
                              </td>
                          @else
                              <td>-</td>
                          @endif
                          @if($present->check_out)
                              <td>
                                <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ str_replace('[', '', str_replace(']','', $present->point_check_out)) }}">
                                  {{ date('H:i:s', strtotime($present->check_out)) }}
                                </a>
                              </td>
                              <td>{{ $present->working_hours_frmtd }}</td>
                          @else
                              <td>-</td>
                              <td>-</td>
                          @endif
                        </tr>
                      @empty
                          <tr>
                              <td colspan="6" class="text-center">{{ lang('No Data Available') }}</td>
                          </tr>
                      @endforelse
                  </tbody>
              </table>
          </div>
          @include('_partials.pagination', ['paginator' => $response])
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endrole
@endsection
