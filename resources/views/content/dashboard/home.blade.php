@extends('layouts/layoutMaster')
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
      </li>
    @endpermission
    @permission('ema.admin-reminder-status')
      <li class="nav-item m-1">
        <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'reminder' ? 'active' : '' }}" data-tab="reminder" role="tab" data-bs-toggle="tab" data-bs-target="#reminder-status" aria-controls="reminder-status" aria-selected="false">{{ lang('Reminder Status') }}</button>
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
      <div class="tab-pane fade {{ request('tab') == 'reminder-status' ? 'show active' : '' }}" id="remider-status" role="tabpanel">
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
@endsection
