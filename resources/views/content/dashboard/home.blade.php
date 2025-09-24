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
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('page-script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
<script>
  $(document).ready(function(){
    let tab = '';
    let filters = {
      tipepegawai: '',
      statuspegawai: '',
      worklocationid: '',
      activestatus: ''
    };

    $('#tipepegawai').on('change', function () {
      filters.tipepegawai = $(this).val();
    });

    $('#statuspegawai').on('change', function () {
      filters.statuspegawai = $(this).val();
    });

    $('#posisipegawai').on('change', function () {
      filters.worklocationid = $(this).val();
    });

    $('#activestatus').on('change', function () {
      filters.activestatus = $(this).val();
    });

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    const urlParams = new URLSearchParams(window.location.search);
    const initialTab = urlParams.get('tab'); // ✅ define dulu

    if (initialTab === 'employees') {
        loadEmployees();
    } else if (initialTab === 'calendar' || initialTab === null) {
        loadCalendar();
    }

    // handler klik tab
    $(".btn-tab").on("click", function() {
        tab = $(this).data('tab');
        var url = new URL(window.location.href);
        url.searchParams.set('tab', tab);
        window.history.pushState({}, '', url);

        if (tab === 'employees') {
            loadEmployees();
        } else if (tab === 'calendar') {
            loadCalendar();
        }
    });

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    function loadCalendar() {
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
              if (isLoading) {
                  showLoading();
              } else {
                  hideLoading();
              }
            },
            events: function(start, end, timezone, callback) {
                $.ajax({
                    url: apiUrl + '/holidays?get_all=true',
                    method: 'GET',
                    dataType: 'json',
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
                var content =
                    '<div class="form-group row">' +
                    '<div class="col-md-3"><label class="form-control-label">Title:</label></div>' +
                    '<div class="col-md-9"><label class="form-control-label">' + calEvent.title + '</label></div>' +
                    '</div>' +
                    '<div class="form-group row">' +
                    '<div class="col-md-3"><label class="form-control-label">Date:</label></div>' +
                    '<div class="col-md-9"><label class="form-control-label">' + eventDate + '</label></div>' +
                    '</div>';
                $('#modal-event-content').html(content);
                $('#eventModal').modal('show');
            }
        });
    }


    let dt_basic; // simpan instance datatable

    // 🔹 function load data Employees
    function loadEmployees() {
      showLoading();
      $.ajax({
        url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/0/'
          + (filters.tipepegawai || 0) + '/'
          + (filters.statuspegawai || 0) + '/'
          + '0/' // statusjafunc
          + (filters.activestatus || 1) + '/0/0/0/0/0/'
          + (filters.worklocationid || 0),
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          const employees = response.Data;

          if (!dt_basic) {
            // inisialisasi DataTable pertama kali
            dt_basic = $('.datatables-basic').DataTable({
              autoWidth: true,
              data: employees,
              columns: [
                {
                  data: 'identify_number',
                  render: function (data) {
                    return data ? data : 'No NRP';
                  }
                },
                { data: 'name' },             // fullname + positionname
                { data: 'lamakerja' },        // Periode of Employment
                { data: 'age' },              // Age
                { data: 'active_status' },    // Active Status
              ],
              columnDefs: [
                {
                  // Avatar + name + position
                  targets: 1,
                  responsivePriority: 4,
                  render: function (data, type, full) {
                    var $user_img = full['photo_url'],
                        $name     = full['name'],
                        $post     = full['positionname'] || 'No Position Assigned';

                    let $output;
                    if ($user_img) {
                      $output = '<img src="' + $user_img + '" alt="Avatar" class="rounded-circle">';
                    } else {
                      var states = ['success','danger','warning','info','dark','primary','secondary'];
                      var $state = states[Math.floor(Math.random() * states.length)];
                      var initials = ($name.match(/\b\w/g) || []).join('').toUpperCase().slice(0,2);
                      $output = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + initials + '</span>';
                    }

                    return (
                      '<div class="d-flex justify-content-start align-items-center user-name">' +
                        '<div class="avatar-wrapper">' +
                          '<div class="avatar me-2">' + $output + '</div>' +
                        '</div>' +
                        '<div class="d-flex flex-column">' +
                          '<span class="emp_name text-truncate">' + $name + '</span>' +
                          '<small class="emp_post text-truncate text-muted">' + $post + '</small>' +
                        '</div>' +
                      '</div>'
                    );
                  }
                },
                {
                  targets: 4,
                  render: function (data, type) {
                    if (type === 'display') {
                      var $status = {
                        0: { title: '<i class="fa-solid fa-xmark"></i>', class: 'bg-danger' },
                        1: { title: '<i class="fa-solid fa-check"></i>', class: 'bg-success' }
                      };
                      return '<span class="badge rounded-pill ' +
                        $status[data].class + '">' + $status[data].title + '</span>';
                    }
                    // untuk sort/filter → kembalikan angka asli
                    return data;
                  }
                }
              ],
              order: [[1, 'asc']],
              dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
              displayLength: 10,
              lengthMenu: [10, 25, 50, 75, 100],
              responsive: {
                details: {
                  display: $.fn.dataTable.Responsive.display.modal({
                    header: function (row) {
                      var data = row.data();
                      return 'Details of ' + data['fullname'];
                    }
                  }),
                  type: 'column',
                  renderer: function (api, rowIdx, columns) {
                    var data = $.map(columns, function (col) {
                      return col.title !== '' ?
                        '<tr data-dt-row="' + col.rowIndex + '" data-dt-column="' + col.columnIndex + '">' +
                          '<td>' + col.title + ':</td>' +
                          '<td>' + col.data + '</td>' +
                        '</tr>' : '';
                    }).join('');
                    return data ? $('<table class="table"/><tbody />').append(data) : false;
                  }
                }
              }
            });
          } else {
            // reload data kalau datatable sudah ada
            dt_basic.clear().rows.add(employees).draw();
          }
        },
        error: function(xhr, status, error) {
          hideLoading();
          console.error('Error fetching employees:', error);
        }
      });
    }

    // tombol apply filter
    $('#applyFilter').on('click', function () {
      console.log('Current filters:', filters);
      loadEmployees();
    });

    // tombol reset filter
    $('#resetFilter').on('click', function () {
      // reset select2 & select biasa
      $('#tipepegawai').val('').trigger('change');
      $('#statuspegawai').val('').trigger('change');
      $('#posisipegawai').val('').trigger('change');
      $('#activestatus').val('').trigger('change');

      // reset object filters
      filters = {
        tipepegawai: '',
        statuspegawai: '',
        worklocationid: '',
        activestatus: ''
      };

      // reload data
      loadEmployees();
    });

    // select2
    $('#tipepegawai').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/8d8a35533d087bfce2ff5c2a77f0a7f4',
      callback: (response) => response.data.map(item => ({
        id: item.id,
        text: item.name
      }))
    }));

    $('#posisipegawai').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d/{{ $orgverid->orgverid }}/0/0/1',
      callback: (response) => response.data.map(item => ({
        id: item.worklocationid,
        text: item.name
      }))
    }));

    $('#tipepegawai').change(function(){
      $('#statuspegawai').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/b26a98ce2dcf27a19d94ffc201d1b328/0/' + $(this).val() + '/1',
        callback: (response) => response.data.map(item => ({
          id: item.id,
          text: item.name
        }))
      }));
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
    @permission('sipres.present.list')
      <li class="nav-item m-1">
        <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'attendance' ? 'active' : '' }}" data-tab="attendance" role="tab" data-bs-toggle="tab" data-bs-target="#attendance" aria-controls="attendance" aria-selected="false">{{ lang('Attendance') }}</button>
      </li>
    @endpermission
    <li class="nav-item m-1">
      <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'employees' ? 'active' : '' }}" data-tab="employees" role="tab" data-bs-toggle="tab" data-bs-target="#employees" aria-controls="employees" aria-selected="false">{{ lang('Employees') }}</button>
    </li>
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
    @permission('sipres.present.list')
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
    @permission('payroll.setting-gaji.will-expired')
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
    <div class="tab-pane fade {{ request('tab') == 'employees' ? 'show active' : '' }}" id="employees" role="tabpanel">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-12">
              <div class="row g-3">
                <div class="col-12 col-sm-6 col-lg-4">
                  <label for="tipepegawai" class="form-label">{{ lang('Employee Type') }}</label>
                  <select id="tipepegawai" name="tipepegawai" class="form-select"></select>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                  <label for="statuspegawai" class="form-label">{{ lang('Employee Status') }}</label>
                  <select id="statuspegawai" name="statuspegawai" class="form-select"></select>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                  <label for="posisipegawai" class="form-label">{{ lang('Work Location') }}</label>
                  <select id="posisipegawai" name="posisipegawai" class="form-select"></select>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                  <label for="activestatus" class="form-label">{{ lang('Active Status') }}</label>
                  <select id="activestatus" name="activestatus" class="form-select">
                    <option value="">{{ lang('Select') }}</option>
                    <option value="1">{{ lang('Active') }}</option>
                    <option value="0">{{ lang('Non Active') }}</option>
                  </select>
                </div>
              <div class="col-12 text-end">
                <button type="button" id="applyFilter" class="btn btn-maritime">{{ lang('Apply Filter') }}</button>
                <button type="button" id="resetFilter" class="btn btn-secondary">{{ lang('Reset Filter') }}</button>
              </div>
            </div>
          </div>
        </div>
        <div class="card-datatable table-responsive pt-0">
          <table class="datatables-basic table table-bordered">
            <thead class="table-maritime">
              <tr>
                <th>{{ lang('NRP') }}</th>
                <th>{{ lang('Employee') }}</th>
                <th>{{ lang('Periode of Employment') }}</th>
                <th>{{ lang('Age') }}</th>
                <th>{{ lang('Active Status') }}</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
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

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
@endsection
