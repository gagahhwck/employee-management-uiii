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
  let dt_homebase;
  let dt_structural;
  let months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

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
    let url = apiUrl + '/54a1ed72613fe023c6d66921ee66844f/1/' + employeeIdentity; // GetEmployeePositionHistory
    return $.getJSON(url);
  }

  function fetchEmpStructHistory() {
    let url = apiUrl + '/6e781bd7d06b69fc53882b577b57c8bb/' + employeeIdentity + '/1/1'; // GetStructuralPositionHistory
    return $.getJSON(url);
  }

  function initEmployeePage(){
    showLoading();

    Promise.allSettled([
      fetchEmp(),
      fetchEmpPosHistory(),
      fetchEmpStructHistory()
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
      if (results[2].status === 'fulfilled') {
        renderStructuralHistory(results[2].value.data);
      } else {
        console.warn('Riwayat struktur gagal diambil:', results[2].reason);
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
    if (!dt_homebase) {
      dt_homebase = $('#positionHistory').DataTable({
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
            title: `{{ lang('Position') }}`,
            render: function (data) {
              return data ? data : '-';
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
            className: 'text-center',
            render: function (data) {
              return data == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non Active</span>';
            }
          },
          {
            data: null,
            title: `{{ lang('Action') }}`,
            orderable: false,
            render: function (data, type, row) {
              let json = JSON.stringify(row).replace(/'/g, "&#39;");
              return '<button type="button" class="btn btn-detail-position" data-json=\'' + json + '\'><i class="text-info fa-solid fa-circle-info"></i></button>';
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
      dt_homebase.clear().rows.add(p).draw();
    }
  }

  function renderStructuralHistory(s){
    if (s.length > 0) {
      $('#structuralPosition').removeClass('d-none');
      let structuralPosition = s[0]
      $.get(apiUrl + '/1765f47fdeda02f2e2a42b5476b4dd1c/0/' + structuralPosition.positionid + '/' + structuralPosition.employeeidentifynumber, function(res){
        const structuralPositionData = res.data;
        console.log(structuralPositionData);

        if (!dt_structural) {
          dt_structural = $('#structuralHistory').DataTable({
            autoWidth: true,
            data: structuralPositionData,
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
                data: 'stucturalpositionname',
                title: `{{ lang('Position') }}`,
                render: function (data) {
                  return data ? data : '-';
                }
              },
              {
                data: 'structuralworklocationname',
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

                    return day + ' ' + months[m - 1] + ' ' + y;
                  }
                  let start = fmt(row.structuralpositionstartdate);
                  let end = fmt(row.structuralpositionenddate);
                  if (start && end) return start + ' - ' + end;
                  if (start) return start;
                  return '';
                }
              },
              {
                data: null,
                title: `{{ lang('Active Status') }}`,
                className: 'text-center',
                render: function (data, type, row) {
                  var end = row.structuralpositionenddate;
                  // Treat null/empty/undefined/'null' as active (no end date)
                  if (end === null || end === undefined || end === '' || String(end).toLowerCase() === 'null') {
                    return '<span class="badge bg-success">Active</span>';
                  }
                  return '<span class="badge bg-danger">Non Active</span>';
                }
              },
              {
                data: null,
                title: `{{ lang('Action') }}`,
                orderable: false,
                render: function (data, type, row) {
                  let json = JSON.stringify(row).replace(/'/g, "&#39;");
                  return '<button type="button" class="btn btn-structural-position" data-structural_json=\'' + json + '\'><i class="text-info fa-solid fa-circle-info"></i></button>';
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
          dt_structural.clear().rows.add(s).draw();
        }
      });
    }
  }

  $(document).on('click', '.btn-detail-position', function(){
    showLoading();
    let HomebaseData = $(this).data('json');

    $('#employeeIdentifyNumber').val(HomebaseData.employeeidentifynumber ?? '-');
    $('#employeeName').val(HomebaseData.fullname ?? '-');
    $('#employeePosition').val(HomebaseData.positionname ?? '-');
    $('#employeeParentPosition').val(HomebaseData.positionparentname ?? '-');
    $('#employeeWorkLocation').val(HomebaseData.worklocationname ?? '-');
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + months[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(HomebaseData.positionstartdate));
    $.get(apiUrl + '/adeed74755a2e3adb6589e6c96e656d2/0/' + HomebaseData.positionid, function(res){
      hideLoading();
      if (res.data.length > 0){
        $('#employeePositionDoc').attr('src', res.data[0].document_url);
        $('.no-data-doc').addClass('d-none');
        $('#employeePositionDoc').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      } else {
        $('#employeePositionDoc').attr('src', '');
        $('.no-data-doc').removeClass('d-none');
        $('#employeePositionDoc').addClass('d-none');
        $('#detailPositionModal').modal('show');
      }
    });
  });

  $(document).on('click', '.btn-structural-position', function(){
    showLoading();
    let StructuralData = $(this).data('structural_json');
    $('#employeeIdentifyNumber').val(StructuralData.userid ?? '-');
    $('#employeeName').val(StructuralData.fullname ?? '-');
    $('#employeePosition').val(StructuralData.stucturalpositionname ?? '-');
    $('#employeeParentPosition').val(StructuralData.parentstructuralpositionname ?? '-');
    $('#employeeWorkLocation').val(StructuralData.structuralworklocationname ?? '-');
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + months[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(StructuralData.structuralpositionstartdate));
    $.get(apiUrl + '/adeed74755a2e3adb6589e6c96e656d2/0/' + StructuralData.positionid, function(res){
      hideLoading();
      if (res.data.length > 0){
        $('#employeePositionDoc').attr('src', res.data[0].document_url);
        $('.no-data-doc').addClass('d-none');
        $('#employeePositionDoc').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      } else {
        $('#employeePositionDoc').attr('src', '');
        $('.no-data-doc').removeClass('d-none');
        $('#employeePositionDoc').addClass('d-none');
        $('#detailPositionModal').modal('show');
      }
    });
    $('#detailPositionModal').modal('hide');
  });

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
        <li class="nav-item d-none" id="structuralPosition">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#structural-position">{{ lang('Structural') }}</button>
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
        <div class="tab-pane fade" id="structural-position" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="structuralHistory">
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
                    <input class="form-control" type="text" id="employeeIdentifyNumber" disabled>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Employee Name') }}</label>
                    <input class="form-control" type="text" id="employeeName" disabled>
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
                    <input class="form-control" type="text" id="employeePosition" disabled>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Parent Structure') }}</label>
                    <input class="form-control" type="text" id="employeeParentPosition" disabled>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Work Location') }}</label>
                    <input class="form-control" type="text" id="employeeWorkLocation" disabled>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Work Start Date') }}</label>
                    <input class="form-control" type="text" id="employeeStartDate" disabled>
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
                <iframe class="embed-responsive-item" id="employeePositionDoc" src="" style="height:400px;width:100%;border:none;overflow:hidden;"></iframe>
              </div>
              <span class="no-data-doc d-none">{{ lang('No Document Uploaded') }}</span><br>
              <a href="https://wa.me/6287771257208?text=saya%20mau%20menanyakan%20SK%20jabatan%20saya%20sebagai..." target="_blank" rel="noopener noreferrer">{{ lang('Contact HR for more Detail') }}</a>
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
