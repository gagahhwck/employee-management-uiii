@extends('layouts/layoutMaster')

@section('title', lang('Manage Employees'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css')}}">
@endsection

@section('vendor-script')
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
<!-- Row Group JS -->
<script src="{{asset('assets/vendor/libs/datatables-rowgroup/datatables.rowgroup.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.js')}}"></script>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    let organizationStructure = {};
    let orgverid = 0;

    $.ajax({
      url : apiUrl + '/4c76e10c981326a6fa92231afd15d068/0/1',
      type: 'GET',
      success: function(response) {
        if(response.data.length > 0){
          organizationStructure = response.data[0];
          orgverid = organizationStructure.orgverid;
        }
      },
      error: function() {
        toastr.error('Failed to fetch data');
      }
    })

    $('#tipepegawai').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/8d8a35533d087bfce2ff5c2a77f0a7f4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#posisipegawai').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d/' + orgverid + '0/1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));
  });

  $(function () {
    var dt_basic_table = $('.datatables-basic'),
      dt_basic;

    if (dt_basic_table.length) {
      dt_basic = dt_basic_table.DataTable({
        autoWidth: true,
        ajax: {
          url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/0',
          type: 'GET',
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

      // Filter buttons
      $('#applyFilter').on('click', function () {
        dt_basic.ajax.reload();
      });
    }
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
  <div class="card-header d-flex align-items-center justify-content-between pb-0">
    <h5 class="card-title">{{ lang('Management Employees') }}</h5>
    <button class="btn-maritime">Add Data</button>
  </div>
  <div class="card-body">
    <form class="dt_adv_search" method="POST" id="filterForm">
      <div class="row">
        <div class="col-12">
          <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-4">
              <label for="tipepegawai" class="form-label">{{ lang('Employee Type') }}</label>
              <select id="tipepegawai" class="form-select"></select>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
              <label for="posisipegawai" class="form-label">{{ lang('Work Location') }}</label>
              <select id="posisipegawai" class="form-select"></select>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
              <div class="col-12 col-sm-6 col-lg-4">
              <label for="tipepegawai" class="form-label">{{ lang('Active Status') }}</label>
              <select id="activestatus" class="form-select">
                <option value="">Select</option>
                <option value="1">{{ lang('Active') }}</option>
                <option value="0">{{ lang('Non Active') }}</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
  <div class="card-datatable table-responsive pt-0">
    <table class="datatables-basic table table-bordered">
      <thead class="table-maritime">
        <tr>
          <th>NRP</th>
          <th>{{ lang('Employee') }}</th>
          <th>{{ lang('Periode of Employment') }}</th>
          <th>{{ lang('Age') }}</th>
          <th>{{ lang('Active Status') }}</th>
          <th>{{ lang('Actions') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
