// datatable (jquery)
$(function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      autoWidth: true,
      ajax: {
        url: "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b',
        type: 'GET',
        data: function (d) {
          d.identitynumber = null;
          d.tipepegawai = $('#tipepegawai').val();
          d.statuspegawai = $('#statuspegawai').val();
          d.statusjafunc = $('#statusjafunc').val();
          d.statusaktif = $('#activestatus').val();
        },
        dataSrc: function (json) {
          return json.Data;
        }
      },
      columns: [
        {
          data: 'identify_number',
          render: function (data, type, full, meta) {
            return data ? data : 'No NRP';
          }
        },
        { data: 'name' },             // 1: Employee (fullname + positionname → render)
        { data: 'lamakerja' },            // 2: Periode of Employment
        { data: 'age' },                  // 3: Age
        { data: 'active_status' },        // 4: Active Status (badge)
        { data: 'employee_identity_number' } // 5: Action
      ],
      columnDefs: [
        {
          // Avatar image/badge, Name and post
          targets: 1,
          responsivePriority: 4,
          render: function (data, type, full, meta) {
            var $user_img = full['photo_url'],
            $name = full['name'],
            $post = full['positionname'];
            if ($post == null) {
              $post = 'No Position Assigned';
            }
            if ($user_img) {
              // For Avatar image
              var $output =
                '<img src="' + $user_img + '" alt="Avatar" class="rounded-circle">';
            } else {
              // For Avatar badge
              var stateNum = Math.floor(Math.random() * 6);
              var states = ['success', 'danger', 'warning', 'info', 'dark', 'primary', 'secondary'];
              var $state = states[stateNum],
              $name = full['fullname'],
              $initials = $name.match(/\b\w/g) || [];
              $initials = (($initials.shift() || '') + ($initials.pop() || '')).toUpperCase();
              $output = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + $initials + '</span>';
            }
            // Creates full output for row
            var $row_output =
              '<div class="d-flex justify-content-start align-items-center user-name">' +
              '<div class="avatar-wrapper">' +
              '<div class="avatar me-2">' +
              $output +
              '</div>' +
              '</div>' +
              '<div class="d-flex flex-column">' +
              '<span class="emp_name text-truncate">' +
              $name +
              '</span>' +
              '<small class="emp_post text-truncate text-muted">' +
              $post +
              '</small>' +
              '</div>' +
              '</div>';
            return $row_output;
          }
        },
        {
          // active status
          targets: 4,
          render: function (data, type, full, meta) {
            if (type === 'display') {
              // untuk tampilan
              var $status = {
                0: { title: '<i class="fa-solid fa-xmark"></i>', class: 'bg-danger' },
                1: { title: '<i class="fa-solid fa-check"></i>', class: 'bg-success' },
              };
              return '<span class="badge rounded-pill ' +
                $status[data].class +
                '">' +
                $status[data].title +
                '</span>';
            }
            // untuk sort & filter → pakai nilai asli (0 / 1)
            return data;
          }
        },
        {
          // Actions
          targets: 5,
          title: 'Actions',
          orderable: false,
          searchable: false,
          render: function (data, type, full, meta) {
            let url = baseUrl + '/data-pegawai/' + full['employee_identity_number'] + '/edit';
            let cv = baseUrl + '/data-pegawai/cv-pegawai/' + full['employee_identity_number'];
            let detail = baseUrl + '/data-pegawai/' + full['employee_identity_number'];
            return (
              '<div class="d-inline-block">' +
                '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></a>' +
                '<ul class="dropdown-menu dropdown-menu-end m-0">' +
                  '<li><a href="' + detail + '" class="dropdown-item">Details</a></li>' +
                  '<li><a href="' + cv + '" class="dropdown-item">CV</a></li>' +
                  '<li><a href="' + url + '" class="dropdown-item">Edit</a></li>'+
                '</ul>' +
              '</div>'
            );
          }
        },
      ],
      order: [[1, 'asc']],
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100],
      buttons: [
        {
          text: '<i class="bx bx-plus me-sm-2"></i> <span class="d-none d-sm-inline-block">Add Data</span>',
          className: 'create-new btn btn-maritime',
          action: function (e, dt, node, config) {
            window.location.href = baseUrl + '/data-pegawai/create';
          }
        },
        {
          text: '<i class="bx bx-filter-alt me-sm-2"></i> <span class="d-none d-sm-inline-block">Filter</span>',
          className: 'btn btn-label-secondary',
          action: function () {
            // toggle box filter
            $('#filterBox').slideToggle();
          }
        }
      ],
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
            var data = $.map(columns, function (col, i) {
              return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
                ? '<tr data-dt-row="' +
                    col.rowIndex +
                    '" data-dt-column="' +
                    col.columnIndex +
                    '">' +
                    '<td>' +
                    col.title +
                    ':' +
                    '</td> ' +
                    '<td>' +
                    col.data +
                    '</td>' +
                    '</tr>'
                : '';
            }).join('');

            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      }
    });
    $('div.head-label').html(`<h5 class="card-title mb-0">Manage Employees</h5>`);

    // Filter buttons
    $('#applyFilter').on('click', function () {
      dt_basic.ajax.reload();
    });

    $('#resetFilter').on('click', function () {
      $('#tipepegawai, #statuspegawai, #statusjafunc, #activestatus').val('');
      dt_basic.ajax.reload();
    });
  }
});
