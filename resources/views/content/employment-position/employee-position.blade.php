@extends('layouts.layoutMaster')

@section('title', lang('Manage Employee Positions'))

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

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    let dt_basic;
    let months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    function loadPositions() {
      showLoading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/1765f47fdeda02f2e2a42b5476b4dd1c', // GetEmployeeStructuralPosition
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          const positions = response.data;
          console.log(positions);

          if (!dt_basic) {
            // inisialisasi DataTable pertama kali
            dt_basic = $('#empPosition').DataTable({
              autoWidth: true,
              data: positions,
              columns: [
                { data: 'positionid', visible: false, orderable: true, searchable: false},
                { title: 'No', data: null, orderable: false, searchable: false, defaultContent: '' },
                { title: `{{ lang('NRP')}}`, data: 'identifynumber'},
                { title: `{{ lang('Employee Name')}}`, data: 'fullname'},
                { title: `{{ lang('Position')}}`, data: 'positionname'},
                { title: `{{ lang('Structural')}}`, data: 'stucturalpositionname'},
                { title: `{{ lang('Delegation')}}`, data: 'delegatepositionname'},
                { title: `{{ lang('Start Date')}}`, data: 'positionstartdate', render: function(data) {
                  if (!data) return '';
                  let d = new Date(String(data).replace(' ', 'T'));
                  return d && !isNaN(d.getTime()) ? d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear() : data;
                }},
                { title: `{{ lang('Actions')}}`, data: null, render: function(data, type, row) {
                   let detail = baseUrl + '/struktur-organisasi/kelola-posisi/sotk-pegawai/' + row.userid;
                   let edit = baseUrl + '/struktur-organisasi/kelola-posisi/kelola-data-pegawai/' + row.userid;
                    return `
                      <a class="btn" href="${detail}"><i class="text-info fa-solid fa-circle-info"></i></a>
                      <a class="btn" href="${edit}"><i class="text-warning fa-solid fa-pen-to-square"></i></a>
                    `;
                  }
                }
              ],
              order: [[0, 'asc']],
              drawCallback: function() {
                var api = this.api();
                var start = api.page.info().start;
                api.column(1, { order: 'applied', page: 'current' }).nodes().each(function(cell, i) {
                  $(cell).html(start + i + 1);
                });
              },
              dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
              displayLength: 10,
              lengthMenu: [10, 25, 50, 75, 100],
              responsive: true,
            });
          } else {
            // reload data kalau datatable sudah ada
            dt_basic.clear().rows.add(positions).draw();
          }
        },
        error: function(xhr, status, error) {
          hideLoading();
          console.error('Error fetching employees:', error);
        }
      });
    }

    loadPositions();
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Manage Employee Positions') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Manage Employee Positions') }}
        </h5>
    </div>
    <div>
      <form>
        <div>
          <a class="btn btn-sm btn-success" href="{{ route('organizational-structure.create-employee-position') }}"><i class="fas fa-plus"></i> {{ lang('Add Individual Data') }}</a>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="card-datatable table-responsive pt-0">
      <table class="table table-bordered" id="empPosition">
        <thead class="table-maritime">
        </thead>
      </table>
    </div>
  </div>
</div>

<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
@endsection
