@extends('layouts.layoutMaster')
@section('title', lang('Personal Payroll'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-rowgroup/datatables.rowgroup.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.js')}}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    const employeeIdentityNumber = @json($identity_number);
    const employeeUser = @json(session('user')->email);
    let dt_basic;


    // function loading
    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // ======= request section =======
    $('#requestSlipButton').on('click', function() {
      $('#requestPayrollModal').modal('show');
    });

    $('#selectPeriod').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: $('#requestPayrollModal'),
      url: "{{ config('api.payroll') }}" + '/periode-penggajian?filters[status]=7&order=desc&sort=created_at',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.periode + (item.keterangan ? ' - ' + item.keterangan : `{{ lang('No Description') }}`),
        }
      })
    }));

    $('#requestPayrollForm').on('submit',function(e){
      e.preventDefault();
      Swal.fire({
        title: "Under Maintenance",
        text: "This feature is currently under maintenance.",
        icon: "info"
      });
    });

    // ======= end request section =======

    // ======= render section =======
    function renderEmployeeProfile(p) {
      let $output;
      if (p.photo_url) {
        $output = `<img src="${p.photo_url}" alt="Avatar" class="profile-pic">`;
      } else {
        let states = ['success','danger','warning','info','dark','primary','secondary'];
        let $state = states[Math.floor(Math.random() * states.length)];
        let initials = (p.fullname?.match(/\b\w/g) || [])
          .join('')
          .toUpperCase()
          .slice(0, 2);

        $output = `
          <span class="avatar-initial profile-pic bg-label-${$state} d-flex align-items-center justify-content-center"
                style="width:150px;height:150px;font-size:2rem;">
            ${initials}
          </span>`;
      }

      $('.profile-pic').parent().html($output);

      $('.fullname').text([p.fronttitle, p.name, p.backtitle].filter(Boolean).join(' '));
      $('.employee-number').text(p.employee_identity_number ?? '-');
      $('.employee-position').text(p.positionname ?? '-');
      $('.employee-delegation').text(
        p.position_delegation_history
          ? `${p.position_delegation_history.position_type.abbreviation} - ${p.position_delegation_history.position.detail_name}`
          : '-'
      );
      $('.employee-status-name').text(p.employee_status ?? '-');
      $('.employment-period').text(p.lamakerja ?? '-');
      $('.employee-age').text(p.age ? p.age + ` {{ lang('Years') }}` : '-');
      $('.employee-education').text(
        p.education_history
          ? `${p.education_history.school.name} - ${p.education_history.education_program.program_name.toUpperCase()}`
          : '-'
      );
      if (p.employment_type_id == 1) {
        $('#academic-position').show();
        $('.employee-academic-position').text(p.employee_status ?? '-');
      } else {
        $('#academic-position').hide();
      }
    }

    function renderStatusEmployee(s) {
      $('.employee-status').text(s.employmentcategoryname ?? '-');
    }

    function renderRankEmployee(r) {
      $('.employee-inpassing').text(r.employmentrankname ?? '-');
    }

    function renderPayrollsTable(data) {
      dt_basic = $('.datatables-basic').DataTable({
          autoWidth: true,
          data: data,
          columns: [
            {
              data: null,
              render: (data, type, row, meta) => meta.row + 1,
              className: 'text-center'
            },
            {
              data: 'created_at',
              render: (data) => {
                if (!data) return '-';
                const date = new Date(data);
                return date.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
              }
            },
            {
              data: null,
              render: (data) => {
                return data.periode_penggajian?.keterangan || '-';
              }
            },
            {
              data: null,
              orderable: false,
              searchable: false,
              className: 'text-center',
              render: (data) => {
                const endpoint = "{{ env('AWS_ENDPOINT') }}";
                const bucket   = "{{ env('AWS_BUCKET') }}";
                const fileUrl  = data.url_pdf_signed ? `${endpoint}/${bucket}/${data.url_pdf_signed}` : `${endpoint}/${bucket}/${data.url_pdf}`;
                return `
                  <a href="${fileUrl}" data-fancybox class="btn" title="{{ lang('View Slip') }}">
                    <i class="text-info fas fa-info-circle"></i>
                  </a>
                `;
              }
            }
          ],
          order: [[1, 'desc']],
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
    }

    // ======= end render section =======

    // ======= start fetch data employee API =======
    function fetchEmp() {
      let url = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentityNumber; // GetEmployee
      return $.getJSON(url);
    }

    function fetchEmpStatusHistory()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentityNumber + '/0/1'; // GetEmploymentStatusHistory
      return $.getJSON(url);
    }

    function fetchEmpRankFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentityNumber + '/0/1'; // GetEmploymentRankFunctionHistory
      return $.getJSON(url);
    }

    function fetchPayrolls()
    {
      let url = "{{ config('api.payroll') }}" + '/penggajian?include=periode_penggajian&filters[user_id]='+ employeeUser +'&filters[status]=8&get_all=true'; // GetPayrolls
      return $.getJSON(url);
    }

    // ======= end fetch data employee API =======

    // ======= initial page =======
    function initEmployeePage() {
      showLoading();

      Promise.allSettled([
        fetchEmp(),
        fetchEmpStatusHistory(),
        fetchEmpRankFunctionHistory(),
        fetchPayrolls()
      ])
      .then(results => {
        // Employee Profile
        if (results[0].status === 'fulfilled') {
          renderEmployeeProfile(results[0].value.Data[0]);
        }

        // Employee Status History
        if (results[1].status === 'fulfilled') {
          renderStatusEmployee(results[1].value.data[0]);
        }

        // Employee Rank History
        if (results[2].status === 'fulfilled') {
          renderRankEmployee(results[2].value.data[0]);
        }

        // Employee Payrolls
        if (results[3].status === 'fulfilled') {
          renderPayrollsTable(results[3].value.data);
        }
      })
      .finally(() => {
        hideLoading();
      });
    }

    // ======= end initial page =======


    // load data page
    $(document).ready(function() {
      initEmployeePage();
    });

  })
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Financial Employees') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Personal Data Salary') }}</li>
  </ol>
</nav>

<div class="card">
  <div class="card-body">
    <div class="row mb-5">
      <div class="col-md-2 text-center">
        <img src="" alt="" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0 fullname"></p>
        <p class="mb-0 employee-number"></p>
        <p class="mb-0 employee-position"></p>
        <p class="mb-0 employee-delegation"></p>
        <div class="row mb-2">
          <div class="col">
            <div class="d-inline-block employee-status-name"></div>
          </div>
        </div>
        <p class="employment-period"></p>
      </div>
      <div class="col-md-4 text-end">
        <button class="btn" type="button" id="requestSlipButton" data-bs-toggle="tooltip" title="{{ lang('Request Slip') }}">
          <i class="text-primary fas fa-receipt fa-xl"></i>
        </button>
      </div>
    </div>
    <hr>
    <div class="d-flex justify-content-between px-5 py">
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
        <i class="fa-solid fa-cake-candles fa-2xl"></i>
        <p class="fs-normal my-2 employee-age"></p>
      </div>
      <div class="text-center" id="academic-position" data-bs-toggle="tooltip" title="{{ lang('Academic Position') }}">
        <i class="fa-solid fa-handshake fa-2xl"></i>
        <p class="fs-normal my-2 employee-academic-position"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Status') }}">
        <i class="fa-solid fa-users fa-2xl"></i>
        <p class="fs-normal my-2 employee-status"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Inpassing') }}">
        <i class="fa-solid fa-ranking-star fa-2xl"></i>
        <p class="fs-normal my-2 employee-inpassing"></p>
      </div>
    </div>
    <hr class="border-bottom border-1">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-payroll">{{ lang('Salary History') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="nav-payroll" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table table-bordered">
              <thead class="table-maritime">
                <tr>
                  <th>{{ lang('No') }}</th>
                  <th>{{ lang('Date').' '.lang('Payroll') }}</th>
                  <th>{{ lang('Description') }}</th>
                  <th>{{ lang('Action') }}</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
    </div>
  </div>
</div>

<div class="modal fade" id="requestPayrollModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header flex-column align-items-start">
        <h5 class="card-title mb-1">{{ lang('Request Slip') }}</h5>
        <p class="card-text mb-0">{{ lang('If your salary slip is lost or not received, please request here by selecting the desired period') }}</p>
        <button type="button" class="btn-close position-absolute end-0 top-0 mt-2 me-2" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="requestPayrollForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Select Period') }}</label>
            <select name="period" id="selectPeriod" class="form-select"></select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-primary">{{ lang('Request Slip') }}</button>
        </div>
      </form>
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
