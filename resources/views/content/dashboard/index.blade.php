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
                  <input type="search" class="form-control" name="q" id="q" placeholder="Search ..." value="{{ request('q') }}">
                </div>
              </div>
              <div class="text-end">
                  <button class="btn btn-outline-primary btn-loading" type="submit" style="z-index: 0;">
                      <i class="fas fa-search"></i>
                  </button>
                  <a target="_blank" href="" class="btn btn-success" data-toggle="tooltip" title="Export Excel"><i class="fas fa-download"></i></a>
                  <a href="" class="btn btn-outline-info btn-loading" data-toggle="tooltip" title="Reset"><i class="fas fa-undo"></i></a>
              </div>
            </form>
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" >
                  <thead>
                      <tr>
                          <th>{{ lang('NRP') }}</th>
                          <th>
                              {{ lang('Name') }}
                          </th>
                          <th><a class="th-link text-body" href="#" data-sort="present_status_id">{{ lang('Status') }}</a></th>
                          <th><a class="th-link text-body" href="#" data-sort="check_in">{{ lang('Check In') }}</a></th>
                          <th><a class="th-link text-body" href="#" data-sort="check_out">{{ lang('Check Out') }}</a></th>
                          <th>{{ lang('Working Hours') }}</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse ($response->data as $present)
                          <tr>
                              <td><a href="{{ route('data-pegawai.show', $present->user->mapping_employee_user->employment_status_history->employee_identify_number) }}">{{ $present->user->mapping_employee_user?->employment_status_history?->employee_identify_number ?? '-' }}</a></td>
                              <td>{{ $present->user->name }}</td>
                              <td>{{ $present->present_status->name }}</td>
                              @if ($present->check_in)
                                  <td>{{ date('H:i:s', strtotime($present->check_in)) }}</td>
                              @else
                                  <td>-</td>
                              @endif
                              @if($present->check_out)
                                  <td>{{ date('H:i:s', strtotime($present->check_out)) }}</td>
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
  <div class="accordion-item card">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button collapsed hide-arrow" data-bs-toggle="collapse" data-bs-target="#reminder-employee" aria-expanded="false">
        {{ lang('salary increase reminder') }}
        <span class="badge bg-danger rounded-pill position-absolute" style="left: 195px; top:3px;">{{ count($sallaries->data) }}</span>
      </button>
    </h2>

    <div id="reminder-employee" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        <table class="table table-bordered table-striped">
          <thead>
          <tr>
            <th>#</th>
            <th>{{ lang('Employee') }}</th>
            <th>{{ lang('Salary') }}</th>
            <th>{{ lang('Due').' '.lang('Date'). ' SK' }}</th>
            <th>{{ lang('Approved').' '.lang('By') }}</th>
            <th>{{ lang('Approved').' '.lang('At') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($sallaries->data as $sallary)
          <tr>
            <td>{{ no($sallaries,$loop) }}</td>
            <td>
              <div class="d-inline-flex align-items-center">
                <div>
                    <span class="mb-0">
                        {{ $sallary->user->mapping_employee_user->employee->fullname }}
                    </span>
                    <div class="name mb-0 text-muted" style="font-size: 12px">{{ $sallary->user->mapping_employee_user->employee->position_history->position->detail_name }}</div>
                    <span class="badge bg-label-info">{{ $sallary->user->mapping_employee_user->employee->employment_rank_function_history->employment_rank->group }}</span>
                </div>
              </div>
            </td>
            <td>@rupiah($sallary->pendapatan->nominal)</td>
            <td>{{ date('d F Y', strtotime($sallary->tanggal_berlaku_sk_gaji)) }}</td>
            <td>{{ $sallary?->approve_by?->nick_name ?? '-' }}</td>
            <td>{{ date('d F Y', $sallary->approved_at) }}</td>
            <td>
              <button class="btn px-1 edit-data"
                data-bs-toggle="tooltip"
                data-id="{{ $sallary->id }}"
                data-employee="{{ $sallary->user->mapping_employee_user->employee->fullname }}"
                data-user_id="{{ $sallary->user_id }}"
                data-document="{{ minio_url($sallary->sk_gaji) }}"
                data-expired="{{ $sallary->tanggal_berlaku_sk_gaji }}"
                title="{{ lang('Edit Data') }}">
                  <i class="text-warning fa-solid fa-pen-to-square"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- <div class="accordion-item card">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionStyle1-2" aria-expanded="false">
        Header Option 2
      </button>
    </h2>
    <div id="accordionStyle1-2" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake dragée ice
        cream
        halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies. Jelly beans candy canes carrot
        cake.
        Fruitcake chocolate chupa chups.
      </div>
    </div>
  </div> --}}
</div>

<div class="modal fade" id="dataModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-data"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-basic-salary" action="{{ api_url('/setting-gaji') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="id" id="settingGajiId">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="user_id" id="employeeId"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Document') }} <span class="text-danger">*Maks 1Mb</span></label>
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
@endrole
@endsection
