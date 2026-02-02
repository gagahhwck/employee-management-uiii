@extends('layouts/layoutMaster')

@section('title', lang('Manage Lecturers'))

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
    // definisikan filters di awal
    let filters = {
      statuspegawai: '',
      worklocationid: '',
      activestatus: ''
    };

    showLoading();
    // initialize datatable
    $('#lecturerTable').DataTable({
      processing: true,
      serverSide: false,
      searching: true,
      ordering: true,
      ajax: function(data, callback){
        let page = Math.floor(data.start / data.length) + 1;
        $.ajax({
            url: "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/0/1/'
            + (filters.statuspegawai || 0) + '/'
            + '0/' // statusjafunc
            + (filters.activestatus || 1) + '/0/0/0/0/0/'
            + (filters.worklocationid || 0),
            type: 'GET',
            datatype: 'json',
            data: {
              page: page,
              per_page: data.length,
            },
            success: function(res){
              console.log(res);
              hideLoading();
              callback({
                recordsTotal: res.Data.length,
                recordsFiltered: res.Data.length,
                data: res.Data
              });
            },
            error: function(err){
              hideLoading();
              console.log(err);
              toastr.error(err.responseJSON.message || 'Failed to fetch data');
              callback({
                recordsTotal: 0,
                recordsFiltered: 0,
                data: []
              });
            }
        });
      },
      columns: [
        { data: 'identify_number', title: "{{ lang('NRP') }}"},
        { data: '', title: "{{ lang('Employee') }}", render: function(data, type, row){
            return `
              <div>
                <span>${row.fullname}</span><br/>
                <small class="text-muted">${row.positionname}</small>
              </div>
            `;
        }},
        {
          data: 'employee_status', title: "{{ lang('Employee Status') }}" 
        },
        { data: 'age', title: "{{ lang('Age') }}"},
        { data: '', title: "{{ lang('Periode of Employment') }}", render: function(data, type, row){
            return `
              <div>
                <p>${row.lamakerja || '-'}</p>
              </div>
            `;
        }},
        { data: 'active_status', title: "{{ lang('Active Status') }}", render: function(data, type, row){
            return data == 1 ? '<span class="badge bg-success">{{ lang("Active") }}</span>' : '<span class="badge bg-danger">{{ lang("Non Active") }}</span>';
        }},
        { data: '', title: "{{ lang('Actions') }}", orderable: false, searchable: false, render: function(data, type, row){
            let detail = baseUrl + '/data-dosen/' + row['employee_identity_number'];
            return '<div class="d-inline-block">' +
                    '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">' +
                      '<i class="bx bx-dots-vertical-rounded"></i>' +
                    '</a>' +
                    '<ul class="dropdown-menu dropdown-menu-end m-0">' +
                      '<li><a href="' + detail + '" class="dropdown-item">Details</a></li>' +
                    '</ul>' +
                  '</div>';
        }},
      ]
    })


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

    // tombol apply filter
    $('#applyFilter').on('click', function () {
      console.log('Current filters:', filters);
      showLoading();
      $('#lecturerTable').DataTable().ajax.reload();
    });

    // tombol reset filter
    $('#resetFilter').on('click', function () {
      showLoading();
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
      $('#lecturerTable').DataTable().ajax.reload();
    });

    // select2
    $('#statuspegawai').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/1/1',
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
      <a href="{{ route('lecturer-data') }}">{{ lang('Manage Lecturers') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-header d-flex align-items-center pb-0">
    <h5 class="card-title">{{ lang('Management Lecturers') }}</h5>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-12">
        <div class="row g-3">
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
    <table class="table table-bordered" id="lecturerTable">
      <thead class="table-maritime"></thead>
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
