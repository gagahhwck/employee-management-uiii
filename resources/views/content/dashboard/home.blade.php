@extends('layouts.layoutMaster')
@section('title', lang('Home'))

@section('vendor-style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    let sotkData = @json($orgverid);
    let dt_employees = null;
    let dt_attendance = null;
    let summaryLoaded = false;
    let overviewLoaded = false;
    let employeesLoaded = false;
    let calendarLoaded = false;
    let attendanceLoaded = false;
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
      $('#loadingOverlay').fadeIn(200)
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    const isAdmin = {{ hasRole('EMA Admin') ? 'true' : 'false' }};
    const urlParams = new URLSearchParams(window.location.search);
    const initialTab = urlParams.get('tab');

    if (initialTab === 'employees') {
        loadEmployees();
    } else if (initialTab === 'calendar') {
        loadCalendar();
    } else if (initialTab === 'attendance') {
        loadAttendance();
    } else if (initialTab === 'overview') {
        loadOverview();
    } else {
        loadSummary();
    }

    $(".btn-tab").on("click", function() {
        tab = $(this).data('tab');
        let url = new URL(window.location.href);
        url.searchParams.set('tab', tab);
        window.history.pushState({}, '', url);

        if (tab === 'employees') {
            loadEmployees();
        } else if (tab === 'calendar') {
            loadCalendar();
        } else if (tab === 'attendance') {
            loadAttendance();
        } else if (tab === 'summary') {
            loadSummary();
        } else if (tab === 'overview') {
            loadOverview();
        }
    });

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    function loadCalendar() {
      if (calendarLoaded) return;
      $('.app-calendar').fullCalendar({
          height: 800,
          header: {
              left: 'prev, next',
              center: 'title',
              right: 'month, agendaWeek, agendaDay'
          },
          defaultDate: "{{ date('Y-m-d') }}",
          editable: false,
          eventLimit: false,
          loading: function(isLoading, view) {
            if (isLoading) {
                showLoading();
            } else {
                hideLoading();
            }
          },
          events: function(start, end, timezone, callback) {
              $.ajax({
                  url: "{{ config('api.sipres') }}" + '/holidays?get_all=true',
                  method: 'GET',
                  dataType: 'json',
                  success: function(response) {
                      if (Array.isArray(response.data)) {
                          let events = [];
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
              let eventDate = new Date(calEvent.start).toISOString().split('T')[0];
              let content =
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
      calendarLoaded = true;
    }

    function loadEmployees(reload = false) {
      if (employeesLoaded && !reload) return;
      showLoading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/0/'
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

          if (!dt_employees) {
            dt_employees = $('.datatables-employees').DataTable({
              autoWidth: true,
              data: employees,
              columns: [
                {
                  data: 'positionid',
                  visible: false,
                  orderable: true,
                  searchable: false
                },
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
                  targets: 2,
                  responsivePriority: 4,
                  render: function (data, type, full) {
                    let $user_img = full['photo_url'],
                        $name     = full['name'],
                        $post     = full['positionname'] || 'No Position Assigned';

                    let $output;
                    if ($user_img) {
                      $output = '<img src="' + $user_img + '" alt="Avatar" class="rounded-circle">';
                    } else {
                      let states = ['success','danger','warning','info','dark','primary','secondary'];
                      let $state = states[Math.floor(Math.random() * states.length)];
                      let initials = ($name.match(/\b\w/g) || []).join('').toUpperCase().slice(0,2);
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
                  targets: 5,
                  render: function (data, type) {
                    if (type === 'display') {
                      let $status = {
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
              order: [[0, 'desc']],
              dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
              displayLength: 10,
              lengthMenu: [10, 25, 50, 75, 100],
              responsive: {
                details: {
                  display: $.fn.dataTable.Responsive.display.modal({
                    header: function (row) {
                      let data = row.data();
                      return 'Details of ' + data['fullname'];
                    }
                  }),
                  type: 'column',
                  renderer: function (api, rowIdx, columns) {
                    let data = $.map(columns, function (col) {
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
          }else {
            dt_employees.clear().rows.add(employees).draw();
          }

          employeesLoaded = true;
        },
        error: function(xhr, status, error) {
          hideLoading();
          console.error('Error fetching employees:', error);
        }
      });
    }

    function loadAttendance() {
      if (attendanceLoaded) return;
      showLoading();
      $.ajax({
        url: "{{ config('api.sipres') }}" + '/presents?include=user.mapping_employee_user.employee,user.mapping_employee_user.employee.employment_status_history,present_status&get_all=true',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          const attendances = response.data;

          if (response.present_by_status && Array.isArray(response.present_by_status)) {
            const summary = response.present_by_status;
            const $summaryContainer = $('#attendance-summary');
            $summaryContainer.empty();

            summary.forEach(item => {
              const { name, count, icon } = item;

              $summaryContainer.append(`
                <div class="col-md-3 mb-3">
                  <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center">
                        <div class="ms-3">
                          <h6 class="mb-0 fw-bold">${name}</h6>
                          <p class="mb-0 text-muted">${count}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              `);
            });
          }

          if (!dt_attendance) {
            dt_attendance = $('.datatables-attendance').DataTable({
              autoWidth: true,
              data: attendances,
              columns:
              [
                {
                  data: 'user.mapping_employee_user.employee.fullname',
                  render: function (data, type, full) {
                    // Ambil fullname kalau ada
                    if (data) return data;

                    // Kalau gak ada, ambil user_id dari root data
                    if (full.user_id) return full.user_id + ' (Not Registered SSO)';

                    // Kalau dua-duanya gak ada
                    return 'Not Registered SSO';
                  }
                },
                {
                  data: 'present_status.id',
                  render: function (data, type, full) {
                    const name = full.present_status?.name || '-';

                    if (type === 'display') {
                      return name;
                    }

                    if (type === 'sort') {
                      // Prioritaskan yang "Masuk"
                      if (name.toLowerCase() === 'masuk') return 1;
                      if (name === '-') return 99; // null di paling akhir
                      return 10; // selain "Masuk"
                    }

                    return data;
                  }
                },
                {
                  data: 'check_in',
                  render: function (data, type, full) {
                    if (!data) return '-';
                    const clean = data.split('.')[0];

                    if (type === 'display') {
                      return clean;
                    }

                    if (type === 'sort') {
                      // Ubah jam ke detik total agar bisa diurutkan
                      const [h, m, s] = clean.split(':').map(Number);
                      return h * 3600 + m * 60 + s;
                    }

                    return data;
                  }
                },
                {
                  data: 'check_out',
                  render: function (data, type, full) {
                    if (type === 'display' && data) {
                      return data.split('.')[0];
                    }
                    return data || '-';
                  }
                },
                {
                  data: 'working_hours_frmtd',
                  render: function (data) {
                    return data || '-';
                  }
                }
              ],
              columnDefs: [
                {
                  // Avatar + name + position, avatar clickable
                  targets: 1,
                  responsivePriority: 4,
                  render: function (data, type, full) {
                    let $user_img = full['photo_url'],
                      $name     = full['name'],
                      $post     = full['positionname'] || 'No Position Assigned';

                    let $output;
                    if ($user_img) {
                      $output = '<a href="' + $user_img + '" data-fancybox="avatar" tabindex="-1">'
                          + '<img src="' + $user_img + '" alt="Avatar" class="rounded-circle" style="cursor:pointer;">'
                          + '</a>';
                    } else {
                      let states = ['success','danger','warning','info','dark','primary','secondary'];
                      let $state = states[Math.floor(Math.random() * states.length)];
                      let initials = ($name.match(/\b\w/g) || []).join('').toUpperCase().slice(0,2);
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
              ],
              order: [
                [1, 'asc'],
                [2, 'asc']
              ],
              dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
              displayLength: 20,
              lengthMenu: [
                [20, 30, 40, 50, 100, -1],
                [20, 30, 40, 50, 100, "All"]
              ],
              responsive: {
                details: {
                  display: $.fn.dataTable.Responsive.display.modal({
                    header: function (row) {
                      let data = row.data();
                      return 'Details of ' + data['fullname'];
                    }
                  }),
                  type: 'column',
                  renderer: function (api, rowIdx, columns) {
                    let data = $.map(columns, function (col) {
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
            dt_attendance.clear().rows.add(attendances).draw();
          }

          attendanceLoaded = true;
        },
        error: function(xhr, status, error) {
          hideLoading();
          console.error('Error fetching employees:', error);
        }
      });
    }

    function loadSummary() {
      if (summaryLoaded) return;
      showLoading();

      const summaryBody = $("#uiii-summary .card-body");
      summaryBody.html("");
      const today = new Date();
      const todayDate = today.toISOString().slice(0, 7);
      const monthIndex = today.getMonth();
      const year = today.getFullYear();
      const lastMonth = monthIndex === 0 ? 11 : monthIndex - 1;
      const employeeUrl = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b';
      const attendeeUrl = "{{ config('api.sipres') }}" + '/presents?include=user.mapping_employee_user.employee.employment_status_history,user.mapping_employee_user.employee.position_history.position,present_status&get_all=true';
      const performanceUrl = "{{ config('api.lkh') }}" + '/performance-reports/top-five';
      const topOntimeAttendanceUrl = "{{ config('api.sipres') }}" + `/top-ontime`;
      const topLateAttendanceUrl = "{{ config('api.sipres') }}" + `/top-late`;
      const workingHoursUrl = "{{ config('api.sipres') }}" + `/top-working-hours`;

      Promise.all([
        $.getJSON(employeeUrl),
        $.getJSON(attendeeUrl),
        $.getJSON(performanceUrl),
        $.getJSON(topOntimeAttendanceUrl),
        $.getJSON(topLateAttendanceUrl),
        $.getJSON(workingHoursUrl) 
      ])
      .then(([employees, attendeeData, performanceData, topOnTime, topLate, workingHours]) => {
        const employeeData = employees.Data || [];
        const attendeeList = attendeeData.data || [];
        const performanceRecords = performanceData.data || [];
        const topOnTimeData = topOnTime.data || [];
        const topLateData = topLate.data || [];
        const workingHoursData = workingHours.data || [];


        // --- top 5 pegawai berdasarkan jumlah laporan (sudah diproses dari backend)
        const topFivePerformance = performanceRecords.map(item => ({
          id: item.id,
          nrp: item?.create_by?.mapping_employee_user?.employee_identity_number || 'No NRP',
          name: item?.create_by?.mapping_employee_user?.employee?.fullname || item.created_by || 'Unknown',
          position: item?.create_by?.mapping_employee_user?.employee?.position_history?.position?.detail_name || 'No Position',
          total: parseInt(item.total_activities) || 0,
        }));

        // kehadiran pegawai paling awal untuk 5 besar (hanya yang check_in valid dan sebelum jam 08:00:00)
        const earlyComers = attendeeList.filter(p => p.check_in).map(p => {
            const cleanCheckIn = p.check_in.split('.')[0];
            const checkInTime = new Date(`${p.date}T${cleanCheckIn}`);
            return {
              user_id: p.user?.username || p.user_id,
              name: p.user?.mapping_employee_user?.employee?.fullname || p.user?.name || p.user_id,
              position: p.user?.mapping_employee_user?.employee?.position_history?.position?.detail_name || 'No Position',
              check_in: cleanCheckIn,
              date: p.date,
              checkInTime
            };
          })
          .filter(p => {
            const limit = new Date(`${p.date}T08:00:00`);
            return p.checkInTime < limit;
          })
          .sort((a, b) => a.checkInTime - b.checkInTime)
          .slice(0, 5);

        // kehadiran pegawai paling awal untuk 5 besar
        let topAttendanceHtml = '';

        if (earlyComers.length > 0) {
          topAttendanceHtml = earlyComers
            .map((p, i) => `
              <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                <div>
                  <p class="fw-bold mb-0">${i + 1}. ${p.name} - ${p.position}</p>
                  <small class="text-muted">${p.check_in} (${p.date})</small>
                </div>
              </div>
            `)
            .join('');
        } else {
          topAttendanceHtml = '<p class="text-muted mb-0">{{ lang("No early attendance found.") }}</p>';
        }

        // kehadiran pegawai paling telat untuk 5 besar
        const lateComers = attendeeList
          .filter(p => p.check_in && (String(p.present_status_id) === '11' || String(p.present_status?.id) === '11'))
          .map(p => {
            const cleanCheckIn = p.check_in.split('.')[0];
            const checkInTime = new Date(`${p.date}T${cleanCheckIn}`);
            return {
              name: p.user?.mapping_employee_user?.employee?.fullname || p.user?.name || p.user_id || 'Unknown',
              position: p.user?.mapping_employee_user?.employee?.position_history?.position?.detail_name || 'No Position',
              check_in: cleanCheckIn,
              date: p.date,
              checkInTime
            };
          })
          .sort((a, b) => b.checkInTime - a.checkInTime) // paling telat di atas
          .slice(0, 5);

        let topLateHtml = '';
        if (lateComers.length > 0) {
          topLateHtml = lateComers
            .map((p, i) => `
              <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                <div>
                  <p class="fw-bold mb-0 text-danger">${i + 1}. ${p.name} - ${p.position}</p>
                  <small class="text-muted">${p.check_in} (${p.date})</small>
                </div>
              </div>
            `)
            .join('');
        } else {
          topLateHtml = '<p class="text-muted mb-0">{{ lang("No late employees today.") }}</p>';
        }

        let topActiveHtml = '';
        if (topFivePerformance.length > 0) {
          topActiveHtml = topFivePerformance.map((item, index) => `
              <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                <div>
                  <p class="fw-bold mb-0">${index + 1}. ${item.name} - ${item.position}</p>
                  <small class="text-muted">${item.total} {{ lang('Activities') }}</small>
                </div>
              </div>
            `)
            .join('');
        } else {
          topActiveHtml = '<p class="text-muted mb-0">{{ lang("No active employees found.") }}</p>';
        }

        const now = new Date();
        const currentMonth = now.getMonth();
        const currentYear = now.getFullYear();

        // Fungsi bantu: validasi tanggal kerja
        function isValidWorkDate(dateStr) {
          if (!dateStr) return false;
          const d = new Date(dateStr);
          if (isNaN(d)) return false;

          // Buang tanggal default/null seperti 1970 atau 0000
          const year = d.getFullYear();
          return year > 1970;
        }

        // --- Pegawai baru bulan ini
        const newThisMonth = employeeData.filter(e => {
          if (!isValidWorkDate(e.work_start_date)) return false;
          const start = new Date(e.work_start_date);
          return start.getMonth() === currentMonth && start.getFullYear() === currentYear;
        });

        // --- Buat list pegawai baru bulan ini
        let newList = newThisMonth.length
          ? `<ul class="list-unstyled mb-0">${newThisMonth
              .map(e => `<li>• ${e.name} – ${e.positionname || 'No Position'}</li>`)
              .join('')}</ul>`
          : '<p class="text-muted mb-0">{{ lang("No new employees this month.") }}</p>';

        //  top 5 pegawai on time bulan lalu
        let topOnTimeHtml = '';
        if (topOnTimeData.length > 0) {
          topOnTimeHtml = topOnTimeData
            .map((p, i) => {
              const initials = (p.name.match(/\b\w/g) || []).join('').toUpperCase().slice(0,2);
              return `
              <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                <div class="d-flex align-items-center">
                  <div class="me-2">
                    ${p.avatar ? `<img src="${storage_url(p.avatar)}" alt="${p.name}" class="rounded-circle" style="width:36px; height:36px; object-fit:cover;">` : `<span class="avatar-initial rounded-circle bg-label-primary" style="width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center; font-size:.85rem;">${initials}</span>`}
                  </div>
                  <div>
                    <p class="fw-bold mb-0">${p.name} - ${p.position}</p>
                    <small class="text-muted">${p.count}/${p.working_days} {{ lang('Working Days') }} - ${p.percentage}%</small>
                  </div>
                </div>
              </div>
            `;
            })
            .join('');
        } else {
          topOnTimeHtml = '<p class="text-muted mb-0">{{ lang("No on-time attendance data for last month.") }}</p>';
        }

        // top 5 pegawai terlambat bulan lalu
        let topLateCountHtml = '';
        if (topLateData.length > 0) {
          topLateCountHtml = topLateData
            .map((p, i) => {
              const initials = (p.name.match(/\b\w/g) || []).join('').toUpperCase().slice(0,2);
              return `
              <div class="d-flex align-items-center border-bottom py-1">
                <div class="me-2">
                  ${p.avatar ? `<img src="${storage_url(p.avatar)}" alt="${p.name}" class="rounded-circle" style="width:36px; height:36px; object-fit:cover;">` : `<span class="avatar-initial rounded-circle bg-label-primary" style="width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center; font-size:.85rem;">${initials}</span>`}
                </div>
                <div>
                  <p class="fw-bold mb-0">${p.name} - ${p.position}</p>
                  <small class="text-muted">${p.count}/${p.working_days} {{ lang('Working Days') }} - ${p.percentage}%</small>
                </div>
              </div>
            `;
            })
            .join('');
        } else {
          topLateCountHtml = '<p class="text-muted mb-0">{{ lang("No late attendance data for last month.") }}</p>';
        }

        console.log(topOnTime, topLateData);
        

        // top 5 pegawai dengan jam kerja terbanyak bulan lalu
        let topWorkingHoursHtml = '';
        if (workingHoursData.length > 0) {
          topWorkingHoursHtml = workingHoursData
            .map((p, i) => {
              const initials = (p.name.match(/\b\w/g) || []).join('').toUpperCase().slice(0,2);
              return `
              <div class="d-flex align-items-center border-bottom py-1">
                <div class="me-2">
                  <span>${i + 1}</span>
                </div>
                <div class="me-2">
                    ${p.avatar ? `<img src="${storage_url(p.avatar)}" alt="${p.name}" class="rounded-circle" style="width:36px; height:36px; object-fit:cover;">` : `<span class="avatar-initial rounded-circle bg-label-primary" style="width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center; font-size:.85rem;">${initials}</span>`}
                </div>
                <div>
                  <p class="fw-bold mb-0">${p.name} - ${p.position}</p>
                  <small class="text-muted">${p.total_work_time_formatted}</small>
                </div>
              </div>
            `;
            })
            .join('');
        } else {
          topWorkingHoursHtml = '<p class="text-muted mb-0">{{ lang("No working hours data for last month.") }}</p>';
        }

        // --- render HTML summary lebih dulu (agar canvas-nya ada)
        summaryBody.html(`
          <div class="row">
            </div>
            <div class="col-md-12 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('New Employees This Month') }} (${now.toLocaleString('default', { month: 'long' })} ${currentYear})</h6>
                </div>
                <div class="card-body">
                  ${newList}
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-6 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('Top 5 Most Punctual Employees Today') }}</h6>
                </div>
                <div class="card-body">
                  ${topAttendanceHtml}
                </div>
              </div>
            </div>
            <div class="col-6 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('Top 5 Most Late Employees Today') }}</h6>
                </div>
                <div class="card-body">
                  ${topLateHtml}
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('Employees Most On-Time Last Month') }} (${topOnTime.working_days} {{ lang('Working Days') }})</h6>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                  ${topOnTimeHtml}
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('Employees Most Frequently Late Last Month') }} (${topLate.working_days} {{ lang('Working Days') }})</h6>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                  ${topLateCountHtml}
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('Top 5 Working Hours Employees Last Month') }}</h6>
                </div>
                <div class="card-body">
                  ${topWorkingHoursHtml}
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('Top 5 Daily Report Contributors Last Month') }}</h6>
                </div>
                <div class="card-body">
                  ${topActiveHtml}
                </div>
              </div>
            </div>
          </div>
        `);

        hideLoading();
        summaryLoaded = true;
      })
      .catch(err => {
        hideLoading();
        console.error(err);
        summaryBody.html('<div class="alert alert-danger">Failed to load summary data.</div>');
      });
    }

    function loadOverview() {
      if (overviewLoaded) return;
      showLoading();

      const overviewBody = $('#overview .card-body');
      overviewBody.html("");
      const employeeUrl = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b';
      const positionUrl = "{{ config('api.ema') }}" + '/54a1ed72613fe023c6d66921ee66844f/0/0/0/1';
      const statusUrl = "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1';
      const statusHistoryUrl = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/0/0/1';
      const eligiblePromotionUrl = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/0/0/1';
      const eligiblePeriodicSalaryUrl = "{{ config('api.payroll') }}" + '/setting-gaji-will-expired?include=user.mapping_employee_user.employee.position_history.position,pendapatan';

      Promise.all([
        $.getJSON(employeeUrl),
        $.getJSON(positionUrl),
        $.getJSON(statusUrl),
        $.getJSON(statusHistoryUrl),
        $.getJSON(eligiblePromotionUrl),
        $.getJSON(eligiblePeriodicSalaryUrl)
      ])
      .then(([employees, positionHistory, statusData, statusHistoryData, eligiblePromotionData, eligiblePeriodicSalaryData]) => {
        const employeeData = employees.Data || [];
        const positionData = positionHistory.data || [];
        const eligiblePromotionList = eligiblePromotionData.data || [];
        const eligiblePeriodicSalaryList = eligiblePeriodicSalaryData.data || [];

        console.log(eligiblePromotionList);
        console.log(eligiblePeriodicSalaryList);

        // employee status summary
        const totalEmployee = employeeData.length;
        const totalStaff     = employeeData.filter(e => e.employment_type_id == "2" && e.active_status === "1").length;
        const totalLecturer  = employeeData.filter(e => e.employment_type_id == "1" && e.active_status === "1").length;
        const activeCount    = totalStaff + totalLecturer;
        const resignCount    = employeeData.filter(e => e.active_status === "0").length;

        const now = new Date();
        const currentMonth = now.getMonth();
        const currentYear = now.getFullYear();

        // Fungsi bantu: validasi tanggal kerja
        function isValidWorkDate(dateStr) {
          if (!dateStr) return false;
          const d = new Date(dateStr);
          if (isNaN(d)) return false;

          // Buang tanggal default/null seperti 1970 atau 0000
          const year = d.getFullYear();
          return year > 1970;
        }

        // --- ringkasan posisi / unit kerja
        const positionSummary = {};
        positionData.forEach(pos => {
          const count = employeeData.filter(e => e.worklocationid == pos.worklocationid && e.active_status === "1").length;
          positionSummary[pos.worklocationname] = count;
        });

        // -- pegawai eligible promosi: utamakan yang butuh aksi
        let eligiblePromotionHtml = '';
        const DAY_IN_MS = 1000 * 60 * 60 * 24;
        const NEAR_DUE_DAYS = 30;

        const filteredPromotion = eligiblePromotionList
          .filter(e => e.rankpromotion === 'Belum Eligible' && e.startdate && e.startdate.trim() !== '')
          .map(e => {
            const startDateOnly = e.startdate.split(' ')[0];
            const start = new Date(startDateOnly + 'T00:00:00');
            if (isNaN(start.getTime())) return null;

            const promotionDate = new Date(start);
            promotionDate.setFullYear(start.getFullYear() + 4);

            const dueInDays = Math.ceil((promotionDate.getTime() - now.getTime()) / DAY_IN_MS);
            const isOverdue = dueInDays < 0;
            const isNearDue = !isOverdue && dueInDays <= NEAR_DUE_DAYS;

            return {
              ...e,
              promotionDate,
              dueInDays,
              isOverdue,
              isNearDue
            };
          })
          .filter(e => e !== null && (e.isOverdue || e.isNearDue))
          .sort((a, b) => {
            if (a.isOverdue !== b.isOverdue) return a.isOverdue ? -1 : 1;
            return a.dueInDays - b.dueInDays;
          });

        if (filteredPromotion.length > 0) {
            eligiblePromotionHtml = '<ol class="list-group list-group-numbered mb-0 pt-2">' +
              filteredPromotion.map(e => {
                const itemClass = e.isOverdue ? 'list-group-item border border-danger bg-danger-subtle px-2 py-2 mb-2 rounded' : 'list-group-item border-0 px-0 py-2';
                const nameClass = e.isOverdue || e.isNearDue ? 'fw-bold text-danger' : 'fw-semibold';
                const marker = e.isOverdue ? '!! ' : (e.isNearDue ? '★ ' : '');
                const urgencyLabel = e.isOverdue ? `<div><small class="fw-bold text-danger">{{ lang('OVERDUE - Immediate action required') }}</small></div>` : `<div><small class="fw-bold text-warning">{{ lang('Due soon') }} (${e.dueInDays} {{ lang('days left') }})</small></div>`;

                return `
                  <li class="${itemClass}">
                    <span class="${nameClass}">${marker}${e.fullname}
                        - <a href="${baseUrl}/status-pegawai/kelola-status/detail-status-pegawai/${e.employeeidentitynumber}" target="_blank">{{ lang('View Details') }}</a>
                    </span>
                    ${urgencyLabel}
                    <div>
                      <small class="${e.isOverdue || e.isNearDue ? 'fw-bold text-dark' : 'text-muted'}">
                        {{ lang('Due date of promotion') }}
                        ${e.promotionDate.toLocaleDateString('id-ID', {
                          day: 'numeric',
                          month: 'long',
                          year: 'numeric'
                        })}
                      </small>
                    </div>
                  </li>
                `;
              }).join('') +
            '</ol>';
        } else {
          eligiblePromotionHtml = `<p class="text-muted mb-0">{{ lang('No urgent promotion actions right now') }}</p>`;
        }

        // --- pegawai eligible kenaikan gaji periodik: utamakan yang butuh aksi
        let eligiblePeriodicSalaryHtml = '';
        if (eligiblePeriodicSalaryList.length > 0) {
          eligiblePeriodicSalaryHtml = '<ol class="list-group list-group-numbered mb-0 pt-2">' +
            eligiblePeriodicSalaryList.map(e => {
              // jika tanggal_berlaku_sk_gaji sudah melebihi tempo hari ini, tandai sebagai urgent kuning, jika mendekati tempo (misal 30 hari lagi) tandai sebagai urgent merah
              const today = new Date();
              const effectiveDateOnly = e.tanggal_berlaku_sk_gaji ? e.tanggal_berlaku_sk_gaji.split(' ')[0] : null;
              const effectiveDate = effectiveDateOnly ? new Date(effectiveDateOnly + 'T00:00:00') : null;
              const isValidDate = effectiveDate && !isNaN(effectiveDate.getTime());
              const timeDiff = isValidDate ? effectiveDate.getTime() - today.getTime() : null;
              const isOverdue = timeDiff !== null && timeDiff < 0;
              const isNearDue = timeDiff !== null && timeDiff >= 0 && timeDiff <= NEAR_DUE_DAYS * DAY_IN_MS;
              const isUrgent = isOverdue || isNearDue;
              const itemClass = isOverdue ? 'list-group-item border border-danger bg-danger-subtle px-2 py-2 mb-2 rounded' :
                                isNearDue ? 'list-group-item border border-warning bg-warning-subtle px-2 py-2 mb-2 rounded' :
                                'list-group-item border-0 px-0 py-2';

              return `
                <li class="${itemClass}">
                    <span class="${isUrgent ? 'fw-bold' : 'fw-semibold'} ${isOverdue ? 'text-danger' : isNearDue ? 'text-warning' : ''}">
                        ${isOverdue ? '!! ' : isNearDue ? '★ ' : ''}${e.user.mapping_employee_user?.employee?.fullname || 'Unknown Employee'}
                        - ${isOverdue ? `<button type="button" id="edit-periodic" data-user_id="${e.user_id}" class="btn btn-sm btn-warning">{{ lang('Required Action') }}</button>` : ``}
                    </span>
                    ${isOverdue ? `<div><small class="fw-bold text-danger">{{ lang('OVERDUE - Immediate action required') }}</small></div>` :
                      isNearDue ? `<div><small class="fw-bold text-warning">{{ lang('Due soon') }} (${Math.ceil(timeDiff / DAY_IN_MS)} {{ lang('days left') }})</small></div>` : ''}
                    <div>
                      <small class="${isOverdue || isNearDue ? 'fw-bold text-dark' : 'text-muted'}">
                        {{ lang('Due date of periodic increase') }}
                        ${isValidDate ? (
                          // format day and month in Indonesian, but show year as effectiveDate year + 2
                          (() => {
                            const dm = effectiveDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'long' });
                            const yearPlusTwo = effectiveDate.getFullYear() + 2;
                            return `${dm} ${yearPlusTwo}`;
                          })()
                        ) : '{{ lang("No valid effective date") }}'}
                      </small>
                    </div>
                  </li>
              `;
            }).join('') + '</ol>';
        } else {
          eligiblePeriodicSalaryHtml = `<p class="text-muted mb-0">{{ lang('No urgent periodic salary increase actions right now') }}</p>`;
        }

        // --- render HTML
        overviewBody.html(`
          <div class="row mb-3">
            <div class="col-md-3 col-sm-6 mb-3">
              <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                  <h6 class="text-muted mb-1">{{ lang('Active Employees') }}</h6>
                  <h3 class="fw-bold text-success">${activeCount}</h3>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
              <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                  <h6 class="text-muted mb-1">{{ lang('Lecturers') }}</h6>
                  <h3 class="fw-bold text-primary">${totalLecturer}</h3>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
              <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                  <h6 class="text-muted mb-1">{{ lang('Staff') }}</h6>
                  <h3 class="fw-bold text-info">${totalStaff}</h3>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
              <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                  <h6 class="text-muted mb-1">{{ lang('Discharge Employees') }}</h6>
                  <h3 class="fw-bold text-danger">${resignCount}</h3>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-6 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('Employees Eligible for Promotion') }}</h6>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                  ${eligiblePromotionHtml}
                </div>
              </div>
            </div>
            <div class="col-6 mb-3">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header" style="background-color: #004c68;">
                  <h6 class="mb-0 fw-bold text-white">{{ lang('Employees Eligible for Increase Periodic Salary') }}</h6>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                  ${eligiblePeriodicSalaryHtml}
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-6 mb-3">
              <div class="card shadow-sm border-0 mb-3">
                <div class="card-header">
                  <h6 class="mb-0 fw-bold">{{ lang('Employee Distribution by Position') }}</h6>
                </div>
                <div class="card-body">
                  <canvas id="unitPieChart" style="max-height: 500px; width: 100%;"></canvas>
                </div>
              </div>
            </div>
            <div class="col-6 mb-3">
               <div class="card shadow-sm border-0 mb-3">
                <div class="card-header">
                  <h6 class="mb-0 fw-bold">{{ lang('Employee Status Distribution') }}</h6>
                </div>
                <div class="card-body">
                  <canvas id="statusPieChart" style="max-height: 500px; width: 100%;"></canvas>
                </div>
              </div>
            </div>
          </div>
        `);

        // --- baru render chart setelah HTML di atas terpasang
        const filtered = Object.entries(positionSummary).filter(([key, value]) => value > 0);
        const labels = filtered.map(([key]) => key);
        const data = filtered.map(([_, value]) => value);
        const colors = labels.map(() => {
          const h = Math.floor(Math.random() * 360);
          const s = Math.floor(Math.random() * 30) + 70;
          const l = Math.floor(Math.random() * 20) + 40;
          return `hsl(${h}, ${s}%, ${l}%)`;
        });

        $(document).on('click', '#edit-periodic', function() {
          const userId = $(this).data('user_id');
          showLoading();
          $.ajax({
            url: "{{ config('api.payroll') }}" + `/setting-gaji/${userId}?include=user.mapping_employee_user.employee`,
            method: 'GET',
            success: function(response){
              hideLoading();
              const data = response.data[0];
              $('#settingGajiId').val(data.id);
              $('#employee_name').val(data.user.mapping_employee_user.employee.fullname);
              $('#userId').val(data.user_id);
              $('#expiredPeriodicModal').modal('show');
              
            },
            error: function(response){
              console.error(response);
              toastr.error('Failed to fetch periodic salary details. Please try again later.');
            }
          })
        });


        new Chart(document.getElementById('unitPieChart'), {
          type: 'pie',
          data: {
            labels: labels,
            datasets: [{
              data: data,
              backgroundColor: colors,
              borderColor: '#fff',
              borderWidth: 2
            }]
          },
          options: {
            responsive: true,
            aspectRatio: 1.2, // biar pie-nya agak besar
            plugins: {
              legend: {
                display: false // legend dimatikan
              },
              tooltip: {
                callbacks: {
                  label: function (context) {
                    return `${context.label}: ${context.formattedValue}`;
                  }
                }
              }
            },
            layout: { padding: 20 },
            onClick: function (evt, elements) {
              if (elements.length > 0) {
                const chart = elements[0];
                const clickedLabel = this.data.labels[chart.index];

                const employeesByUnit = employeeData.filter(
                  e => e.worklocationname === clickedLabel
                );

                let list = employeesByUnit.map(e => {
                  const fullname = e.fullname || e.name || '(No Name)';
                  const position = e.positionname || '-';
                  return `• <b>${fullname}</b> — ${position}`;
                }).join('\n');

                if (!list) list = 'No employees found in this unit.';

                Swal.fire({
                  title: clickedLabel,
                  html: `<pre style="text-align:left;white-space:pre-wrap;">${list}</pre>`,
                  icon: 'info',
                  confirmButtonText: 'Close'
                });
              }
            }
          }
        });

        // --- Status Pie Chart
        const statusTypes = statusData?.data || [];
        const statusHistoryList = statusHistoryData?.data || [];

        // Build a map: employmentstatusid -> { label, employees[] }
        const statusGroupMap = {};
        statusTypes.forEach(s => {
          statusGroupMap[s.id] = {
            label: s.desc,
            employees: []
          };
        });

        // Populate employees per status from statusHistoryData
        statusHistoryList.forEach(h => {
          const sid = String(h.employmentstatusid);
          if (statusGroupMap[sid]) {
            const name = h.fullname || (h.employeeid ? 'ID: ' + h.employeeid : 'Unknown');
            const category = h.employmentcategoryname || '-';
            statusGroupMap[sid].employees.push({ name, category });
          }
        });

        const statusFiltered = Object.entries(statusGroupMap)
          .map(([id, group]) => ({ id, label: group.label, count: group.employees.length, employees: group.employees }))
          .filter(g => g.count > 0);

        const statusLabels = statusFiltered.map(g => `${g.label} (${g.count})`);
        const statusCounts = statusFiltered.map(g => g.count);
        const statusColors = statusFiltered.map(() => {
          const h = Math.floor(Math.random() * 360);
          const s = Math.floor(Math.random() * 30) + 70;
          const l = Math.floor(Math.random() * 20) + 40;
          return `hsl(${h}, ${s}%, ${l}%)`;
        });

        new Chart(document.getElementById('statusPieChart'), {
          type: 'pie',
          data: {
            labels: statusLabels,
            datasets: [{
              data: statusCounts,
              backgroundColor: statusColors,
              borderColor: '#fff',
              borderWidth: 2
            }]
          },
          options: {
            responsive: true,
            aspectRatio: 1.2,
            plugins: {
              legend: {
                display: false,
              },
              tooltip: {
                callbacks: {
                  label: function (context) {
                    return `${context.label}: ${context.formattedValue}`;
                  }
                }
              }
            },
            layout: { padding: 20 },
            onClick: function (evt, elements) {
              if (elements.length > 0) {
                const idx = elements[0].index;
                const group = statusFiltered[idx];

                let list = group.employees.map(e =>
                  `• <b>${e.name}</b>${e.category !== '-' ? ' — ' + e.category : ''}`
                ).join('\n');

                if (!list) list = 'No employees found.';

                Swal.fire({
                  title: `${group.label} (${group.count})`,
                  html: `<pre style="text-align:left;white-space:pre-wrap;">${list}</pre>`,
                  icon: 'info',
                  confirmButtonText: 'Close'
                });
              }
            }
          }
        });

        hideLoading();
        overviewLoaded = true;
      }).catch(err => {
        hideLoading();
        console.error('Error loading overview data:', err);
        overviewBody.html('<p class="text-danger">Failed to load overview data</p>');
      })
    }

    // tombol apply filter
    $('#applyFilter').on('click', function () {
      console.log('Current filters:', filters);
      loadEmployees(true);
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
      loadEmployees(true);
    });

    // select2
    $('#tipepegawai').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/8d8a35533d087bfce2ff5c2a77f0a7f4',
      callback: (response) => response.data.map(item => ({
        id: item.id,
        text: item.name
      }))
    }));

    $('#posisipegawai').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/' + (sotkData ? sotkData.orgverid : '/') + '0/0/1',
      callback: (response) => response.data.map(item => ({
        id: item.worklocationid,
        text: item.name
      }))
    }));

    $('#tipepegawai').change(function(){
      $('#statuspegawai').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/' + $(this).val() + '/1',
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
      formData.append('id', $('#settingGajiId').val());
      formData.append('user_id', $('#userId').val());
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
          $('#expiredPeriodicModal').modal('hide');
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
  });
</script>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body">
      <span class="fs-3"> {{ lang('Welcome Back').', '. ucwords(strtolower(session('user')->mapping_employee_user->employee->fullname)) ?? '' }}</span>
      <p style="text-align:justify ">{{ lang('Application to manage main data for Education Staff and Lecturer employees at the Indonesian International Islamic University. This application includes personal data, employee work location, employment status, personal documents, filling in daily performance reports, and submitting leave and official travel documents. To use this application, we will immediately enter the method.') }}</p>
    </div>
</div>

<div class="nav-align-top">
  <ul class="nav nav-pills mb-3" role="tablist">
    <li class="nav-item m-1">
      <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'summary' || request('tab') == '' ? 'active' : '' }}" data-tab="summary" role="tab" data-bs-toggle="tab" data-bs-target="#uiii-summary" aria-controls="uiii-summary" aria-selected="false">{{ lang('Summary') }}</button>
    </li>
    @if (hasRole('EMA Admin'))
      <li class="nav-item m-1">
        <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'overview' ? 'active' : '' }}" data-tab="overview" role="tab" data-bs-toggle="tab" data-bs-target="#overview" aria-controls="overview" aria-selected="false">{{ lang('Workforce Overview') }}</button>
      </li>
      <li class="nav-item m-1">
        <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'attendance' ? 'active' : '' }}" data-tab="attendance" role="tab" data-bs-toggle="tab" data-bs-target="#attendance" aria-controls="attendance" aria-selected="false">{{ lang('Attendance') }}</button>
      </li>
    @endif
    <li class="nav-item m-1">
      <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'calendar' ? 'active' : '' }}" data-tab="calendar" role="tab" data-bs-toggle="tab" data-bs-target="#uiii-calendar" aria-controls="uiii-calendar" aria-selected="false">UIII {{ lang('Calendar') }}</button>
    </li>
    <li class="nav-item m-1">
      <button type="button" class="btn btn-tab btn-dark-primary {{ request('tab') == 'employees' ? 'active' : '' }}" data-tab="employees" role="tab" data-bs-toggle="tab" data-bs-target="#employees" aria-controls="employees" aria-selected="false">{{ lang('Employees') }}</button>
    </li>
  </ul>
  <div class="tab-content p-0 rounded shadow-none" style="border-radius: 10px !important;">
    <div class="tab-pane fade {{ request('tab') == 'summary' || request('tab') == '' ? 'show active' : '' }}" id="uiii-summary" role="tabpanel">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">{{ lang('Summary') }}</h5>
        </div>
        <div class="card-body">
        </div>
      </div>
    </div>
    <div class="tab-pane fade {{ request('tab') == 'overview' ? 'show active' : '' }}" id="overview" role="tabpanel">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">{{ lang('Workforce Overview') }}</h5>
        </div>
        <div class="card-body">
        </div>
      </div>
    </div>
    <div class="tab-pane fade {{ request('tab') == 'calendar' ? 'show active' : '' }}" id="uiii-calendar" role="tabpanel">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title">UIII {{ lang('Calendar') }}</h5>
        </div>
        <div class="card-body">
          <div class="app-calendar"></div>
        </div>
      </div>
    </div>
    <div class="tab-pane fade {{ request('tab') == 'attendance' ? 'show active' : '' }}" id="attendance" role="tabpanel">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title">{{ lang('attendance') }}</h5>
        </div>
        <div class="card-body">
          <div class="row" id="attendance-summary"></div>
          <div class="card-datatable table-responsive pt-0">
            <table class="datatables-attendance table table-bordered">
              <thead class="table-maritime">
                <tr>
                  <th>{{ lang('Employee') }}</th>
                  <th>{{ lang('Status') }}</th>
                  <th>{{ lang('Check In') }}</th>
                  <th>{{ lang('Check Out') }}</th>
                  <th>{{ lang('Working Hours') }}</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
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
          <table class="datatables-employees table table-bordered">
            <thead class="table-maritime">
              <tr>
                <th class="display:none"></th>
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

<div class="modal fade" id="expiredPeriodicModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{{ lang('Update Salary Increment') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-basic-salary" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="id" id="settingGajiId">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Employees') }}</label>
            <input type="text" class="form-control" id="employee_name" readonly>
            <input type="hidden" name="user_id" id="userId">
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
        <div class="modal-footer text-end">
          <button class="btn btn-sm btn-warning" type="submit">{{ lang('Update') }}</button>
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
