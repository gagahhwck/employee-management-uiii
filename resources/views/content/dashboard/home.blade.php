@extends('layouts.layoutMaster')
@section('title', lang('Home'))

@section('vendor-style')

@endsection

@section('vendor-script')
@endsection

@section('page-style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('page-script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script>
  $(document).ready(function(){
    $(".btn-tab").on("click", function() {
        var tab = $(this).data('tab');
        var url = new URL(window.location.href);
        url.searchParams.set('tab', tab);
        window.history.pushState({}, '', url);
    });

    if (@json($employment_status).data.length > 0) {
        $('.employment-status-reminder').removeClass('d-none');
        $('.employment-status-reminder').text(@json($employment_status).data.length);
    } else {
        $('.employment-status-reminder').addClass('d-none');
    }

    if (@json($kgbs).data.length > 0) {
        $('.salary-reminder').removeClass('d-none');
        $('.salary-reminder').text(@json($kgbs).data.length);
    } else {
        $('.salary-reminder').addClass('d-none');
    }

    $('.app-calendar').fullCalendar({
        height: 800,
        header: {
            left: 'prev, next',
            center: 'title',
            right: 'month, agendaWeek, agendaDay'
        },
        defaultDate: "{{ date('Y-m-d') }}",
        editable: false,
        eventLimit: false, // allow "more" link when too many events
        loading: function(isLoading, view) {
            if (isLoading) { // isLoading gives boolean value
                Swal.fire({
                    title: 'Please Wait !',
                    html: 'Processing Data',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });
            } else {
                Swal.close();
            }
        },
        events: function(start, end, timezone, callback) {
            $.ajax({
                url: apiUrl + '/holidays?get_all=true',
                method: 'GET',
                success: function(response) {
                    if (Array.isArray(response.data)) {
                        var events = [];

                        response.data.forEach(function(holiday) {
                            events.push({
                                id: holiday.id + '-bg',
                                start: holiday.date,
                                backgroundColor: '#fc0000',
                                borderColor: '#fc0000',
                                rendering: 'background'
                            });
                            events.push({
                                id: holiday.id,
                                title: holiday.description,
                                start: holiday.date,
                                textColor: '#fff',
                                backgroundColor: 'transparent',
                                borderColor: 'transparent'
                            });
                        });

                        callback(events);
                    } else {
                        console.error('Data format is incorrect', response.data);
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Data format is incorrect!',
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong!',
                    });
                }
            });
        },

        eventClick: function(calEvent, jsEvent, view) {
            $('#eventModalLabel').text(calEvent.title);
            var eventDate = new Date(calEvent.start).toISOString().split('T')[0];
            var content = '<div class="form-group row"><div class="col-md-3"><label class="form-control-label">Title:</label></div><div class="col-md-9"><label class="form-control-label">' +
                calEvent.title + '</label></div></div>' +
                '<div class="form-group row"><div class="col-md-3"><label class="form-control-label">Date:</label></div><div class="col-md-9"><label class="form-control-label">' +
                eventDate + '</label></div></div>';
            $('#modal-event-content').html(content);
            $('#eventModal').modal('show');
        }
    });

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
    })

    ajax_remove('.remove', response => location.reload());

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
<div class="card mb-3">
    <div class="card-body">
      <span class="fs-3">Welcome Back, {{ ucwords(strtolower(session('user')->mapping_employee_user->employee->fullname)) ?? '' }}</span>
      <p style="text-align:justify ">Application to manage main data for Education Staff and Lecturer employees at the Indonesian International Islamic University. This application includes personal data, employee work location, employment status, personal documents, filling in daily performance reports, and submitting leave and official travel documents. To use this application, we will immediately enter the method.</p>
    </div>
</div>

<div class="nav-align-top">
  <ul class="nav nav-pills mb-3" role="tablist">
    <li class="nav-item m-1">
      <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'calendar' || request('tab') == '' ? 'active' : '' }}" data-tab="calendar" role="tab" data-bs-toggle="tab" data-bs-target="#uiii-calendar" aria-controls="uiii-calendar" aria-selected="false">UIII {{ lang('Calendar') }}</button>
    </li>
    @permission('ema.admin-employee-attendance')
      <li class="nav-item m-1">
        <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'attendance' ? 'active' : '' }}" data-tab="attendance" role="tab" data-bs-toggle="tab" data-bs-target="#attendance" aria-controls="attendance" aria-selected="false">{{ lang('Attendance') }}</button>
        <span class="badge bg-danger rounded-pill badge-notifications salary-reminder d-none">0</span>
      </li>
    @endpermission
    @permission('ema.admin-reminder-status')
      <li class="nav-item m-1">
        <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'reminder' ? 'active' : '' }}" data-tab="reminder" role="tab" data-bs-toggle="tab" data-bs-target="#reminder" aria-controls="reminder" aria-selected="false">{{ lang('Reminder') }}</button>
        <span class="badge bg-danger rounded-pill badge-notifications employment-status-reminder d-none">0</span>
      </li>
    @endpermission
  </ul>
  <div class="tab-content p-0 rounded shadow-none" style="border-radius: 10px !important;">
    <div class="tab-pane fade {{ request('tab') == 'calendar' || request('tab') == '' ? 'show active' : '' }}" id="uiii-calendar" role="tabpanel">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title">UIII {{ lang('Calendar') }}</h5>
        </div>
        <div class="card-body">
          <div class="app-calendar"></div>
        </div>
      </div>
    </div>
    @permission('ema.admin-employee-attendance')
    <div class="tab-pane fade {{ request('tab') == 'attendance' ? 'show active' : '' }}" id="attendance" role="tabpanel">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title">{{ lang('attendance') }}</h5>
        </div>
        <div class="card-body">
          @include('content.attendance.card')
        </div>
      </div>
    </div>
    @endpermission
    @permission('ema.admin-reminder-status')
    <div class="tab-pane fade {{ request('tab') == 'reminder' ? 'show active' : '' }}" id="reminder" role="tabpanel">
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title">{{ lang('Regular Salary Increases') }}</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead class="table-dark">
                <tr>
                  <th>{{ lang('Employee') }}</th>
                  <th>{{ lang('Income Nominal') }}</th>
                  <th>{{ lang('SK Data') }}</th>
                  <th>{{ lang('SK Date') }}</th>
                  <th>{{ lang('Created At') }}</th>
                  <th>{{ lang('Updated At') }}</th>
                  <th>{{ lang('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($kgbs->data as $result)
                <tr>
                  <td class="align-middle">{{ $item->user?->mapping_employee_user?->employee?->name ?? '' }}</td>
                  <td>@rupiah($item->pendapatan->nominal)</td>
                  <td>{!! $item->sk_gaji ? '<a href="'.minio_url($item->sk_gaji).'" data-fancybox><i class="fa-solid fa-file-contract"></i></a>' : '-' !!}</td>
                  <td>{{ $item->tanggal_berlaku_sk_gaji ? tgl(date('Y-m-d', strtotime($item->tanggal_berlaku_sk_gaji))) : '-' }}</td>
                  <td>{{ $item->create_by->nick_name ?? '-' }}</td>
                  <td>{{ $item->update_by->nick_name ?? '-' }}</td>
                  <td>
                    @permission('setting-gaji-edit')
                    <button class="btn px-1 edit-data"
                    data-bs-toggle="tooltip"
                    data-id="{{ $item->id }}"
                    data-employee="{{ $item->user->name }}"
                    data-user_id="{{ $item->user_id }}"
                    data-document="{{ minio_url($item->sk_gaji) }}"
                    data-expired="{{ $item->tanggal_berlaku_sk_gaji }}"
                    title="{{ lang('Edit Data') }}">
                      <i class="text-warning fa-solid fa-pen-to-square"></i>
                    </button>
                    @endpermission
                    @permission('setting-gaji-delete')
                    <button class="btn px-1 remove" data-url="{{ api_url('/setting-gaji/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete Data') }}"><i class="text-danger fa-solid fa-trash"></i></button>
                    @endpermission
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
      <div class="card">
        <div class="card-header">
          <h5 class="card-title">{{ lang('Status Data') }}</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered" id="table-employee-status">
              <thead class="table-dark">
                <tr>
                  <th>{{ lang('No') }}</th>
                  <th>{{ lang('NRP') }}</th>
                  <th>{{ lang('Name') }}</th>
                  <th>{{ lang('Employee Classification') }}</th>
                  <th>{{ lang('Start Date') }}</th>
                  <th>{{ lang('End Date') }}</th>
                  <th>{{ lang('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($employment_status->data as $item)
                <tr>
                  <td>{{ no($employment_status, $loop) }}</td>
                  <td>{{ $item->employee_identify_number }}</td>
                  <td>{{ $item->employee->fullname ?? '' }}</td>
                  <td>{{ $item->employment_status?->detail_name ?? '' }}</td>
                  <td>{{ date('d M Y', strtotime($item->start_date)) }}</td>
                  <td>{{ date('d M Y', strtotime($item->end_date)) }}</td>
                  <td>
                    <a class="btn" href="{{ route('employment-status.detail-status', $item->employee_identity_number) }}">
                      <i class="text-info fa-solid fa-circle-info"></i>
                    </a>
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
    </div>
    @endpermission
  </div>
</div>

<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="eventModalLabel">Event Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="modal-event-content"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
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
@endsection
