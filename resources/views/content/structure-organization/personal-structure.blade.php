@extends('layouts.layoutMaster')
@section('title', lang('Employee Position Data'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/orgChart/orgchart.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/orgChart/orgchart.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/orgChart/jquery-orgchart.js') }}"></script>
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
  const response = @json($employeeindentitynumber);
  const employeeIdentity = response.employment_status_history.employee_identify_number;
  let dt_basic;

  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  function fetchEmp() {
    let url = apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity; // GetEmployee
    return $.getJSON(url);
  }

  function fetchEmpPosHistory() {
    let url = apiUrl + '/54a1ed72613fe023c6d66921ee66844f/1/' + employeeIdentity; // GetEmployee
    return $.getJSON(url);
  }

  function initEmployeePage(){
    showLoading();

    Promise.allSettled([
      fetchEmp(),
      fetchEmpPosHistory()
    ]).then(results => {
      if (results[0].status === 'fulfilled') {
        renderEmployee(results[0].value.Data[0]);
      } else {
        console.warn('Employee gagal diambil:', results[0].reason);
      }
      if (results[1].status === 'fulfilled') {
        renderPositionHistory(results[1].value.data);
      } else {
        console.warn('Riwayat posisi gagal diambil:', results[1].reason);
      }
    }).finally(() => {
      hideLoading();
    });
  }

  function renderEmployee(e){
    let $output;
    if (e.photo_url) {
      $output = `<img src="${e.photo_url}" alt="Avatar" class="profile-pic">`;
    } else {
      let states = ['success','danger','warning','info','dark','primary','secondary'];
      let $state = states[Math.floor(Math.random() * states.length)];
      let initials = (e.fullname?.match(/\b\w/g) || [])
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
    $('.fullname').text([e.fronttitle, e.name, e.backtitle].filter(Boolean).join(' '));
    $('.employee-number').text(e.identify_number ?? '-');
    $('.employee-position').text(e.positionname ?? '-');
    $('.employee-delegation').text(
        e.position_delegation_history
          ? `${e.position_delegation_history.position_type.abbreviation} - ${e.position_delegation_history.position.detail_name}`
          : '-'
      );
      $('.employee-status-name').text(e.employee_status ?? '-');
      $('.employment-period').text(e.lamakerja ?? '-');
  }

  function renderPositionHistory(p){
    if (!dt_basic) {
      // inisialisasi DataTable pertama kali
      dt_basic = $('#positionHistory').DataTable({
        autoWidth: true,
        data: p,
        columns: [
          {
            data: null,
            title: 'No',
            orderable: false,
            render: function (data, type, row, meta) {
              return meta.row + 1;
            }
          },
          {
            data: 'positionname',
            title: `{{ lang('Title') }}`,
            render: function (data) {
              return data ? data : '-';
            }
          },
          {
            data: 'positiontypename',
            title: `{{ lang('Position Type') }}`,
            render: function (data) {
              return data ? data : 'definitive';
            }
          },
          {
            data: 'worklocationname',
            title: `{{ lang('Work Location') }}`,
            render: function (data) {
              return data ? data : '-';
            }
          },
          {
            data: null,
            title: `{{ lang('Work Start Date') }}`,
            render: function (data, type, row) {
              function fmt(d) {
                if (!d) return '';
                let s = (d + '').split(' ')[0];
                let parts = s.split('-');
                if (parts.length < 3) return '';
                let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
                let months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                return day + ' ' + months[m - 1] + ' ' + y;
              }
              let start = fmt(row.positionstartdate);
              let end = fmt(row.positionenddate);
              if (start && end) return start + ' - ' + end;
              if (start) return start;
              return '';
            }
          },
          {
            data: 'positionhistoryactivestatus',
            title: `{{ lang('Active Status') }}`,
            render: function (data) {
              return data == 1 ? 'Active' : 'Non Active';
            }
          },
          {
            data: null,
            title: `{{ lang('Action') }}`,
            orderable: false,
            render: function (data, type, row) {
              let json = JSON.stringify(row).replace(/'/g, "&#39;");
              return '<button type="button" class="btn btn-sm btn-primary btn-detail-position" data-json=\'' + json + '\'>{{ lang('Action') }}</button>';
            }
          }
        ],
        order: [[3, 'desc']],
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
      dt_basic.clear().rows.add(p).draw();
    }
  }

  $(document).ready(function() {
    initEmployeePage();
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row">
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
    </div>
    <div class="card">
      <div class="card-header border-bottom pb-0">
        <h5>{{ lang('Chart Organization Structure') }}</h5>
      </div>
      <div class="card-body">
        <a class="btn btn-sm btn-primary mt-3" href="#">{{ lang('View Chart') }}</a>
      </div>
    </div>
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#employee-position">{{ lang('Position') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="employee-position" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="positionHistory">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="detailPositionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Position Detail') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="card mb-3">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('Employee Data') }}</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('NRP') }}</label>
                    <input class="form-control" type="text" id="nrp" disabled>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Employee Name') }}</label>
                    <input class="form-control" type="text" id="name" disabled>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card mb-3">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('Position Data') }}</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Position') }}</label>
                    <input class="form-control" type="text" id="position" disabled>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Parent Structure') }}</label>
                    <input class="form-control" type="text" id="parent" disabled>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Work Location') }}</label>
                    <input class="form-control" type="text" id="work-location" disabled>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Work Start Date') }}</label>
                    <input class="form-control" type="text" id="start-date" disabled>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('SK Data') }}</h5>
            </div>
            <div class="card-body text-center">
              <div class="embed-responsive embed-responsive-16by9">
                <iframe class="embed-responsive-item sk-content" src="" style="height:400px;width:100%;border:none;overflow:hidden;"></iframe>
              </div>
              <span class="no-data-doc d-none">{{ lang('No Data Available') }}</span>
            </div>
          </div>
        </div>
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
