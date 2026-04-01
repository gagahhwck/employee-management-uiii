@extends('layouts/layoutMaster')

@section('title', lang('Manage Employees'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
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
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    // definisikan filters di awal
    let filters = {
      tipepegawai: '',
      statuspegawai: '',
      worklocationid: '',
      activestatus: ''
    };

    $('#tipepegawai').on('change', function () {
      filters.tipepegawai = $(this).val();
      console.log('tipepegawai changed →', filters.tipepegawai);
    });

    $('#statuspegawai').on('change', function () {
      filters.statuspegawai = $(this).val();
      console.log('statuspegawai changed →', filters.statuspegawai);
    });

    $('#posisipegawai').on('change', function () {
      filters.worklocationid = $(this).val();
      console.log('worklocationid changed →', filters.worklocationid);
    });

    $('#activestatus').on('change', function () {
      filters.activestatus = $(this).val();
      console.log('activestatus changed →', filters.activestatus);
    });

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    let dt_basic;

    // 🔹 function load data dari API
    function loadEmployees() {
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
          if (!dt_basic) {
            // inisialisasi DataTable pertama kali
            dt_basic = $('.datatables-basic').DataTable({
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
                { data: 'employee_identity_number' } // Action
              ],
              columnDefs: [
                {
                  // Avatar + name + position
                  targets: 2,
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
                  targets: 5,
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
                },
                {
                  // Actions
                  targets: 6,
                  width: '80px',
                  orderable: false,
                  searchable: false,
                  render: function (data, type, full) {
                    let url    = baseUrl + '/data-pegawai/' + full['employee_identity_number'] + '/edit';
                    let cv     = baseUrl + '/data-pegawai/cv-pegawai/' + full['employee_identity_number'];
                    let detail = baseUrl + '/data-pegawai/' + full['employee_identity_number'];

                    return (
                      '<div class="d-inline-block">' +
                        '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">' +
                          '<i class="bx bx-dots-vertical-rounded"></i>' +
                        '</a>' +
                        '<ul class="dropdown-menu dropdown-menu-end m-0">' +
                          '@if(hasPermission("ema.admin-employee-show"))'+
                          '<li><a href="' + detail + '" class="dropdown-item">Details</a></li>' + 
                          '@endif' +
                          '@if (hasPermission("ema.admin-employee-cv"))' +
                          '<li><a href="' + cv + '" class="dropdown-item">CV</a></li>' +                            
                          '@endif' +
                          '@if (hasPermission("ema.admin-employee-edit"))'+                            
                          '<li><a href="' + url + '" class="dropdown-item">Edit</a></li>' +
                          '@endif' +
                        '</ul>' +
                      '</div>'
                    );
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

    // pertama kali load
    loadEmployees();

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

      console.log('🔄 Filters di-reset:', filters);

      // reload data
      loadEmployees();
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
      url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/{{ $orgverid->orgverid }}/0/0/1',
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
    <a href="{{ route('data-pegawai.create') }}" class="btn-maritime">{{ lang('Add Data') }}</a>
  </div>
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
  </div>
  <div class="card-datatable table-responsive pt-0">
    <table class="datatables-basic table table-bordered">
      <thead class="table-maritime">
        <tr>
          <th style="display:none"></th>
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

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>

@endsection
