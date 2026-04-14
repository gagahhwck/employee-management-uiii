@extends('layouts.layoutMaster')
@section('title', lang('Employee Position Data'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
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
  const employeeIdentity = '{{ $employeeindentitynumber }}';
  // const employeeIdentity = '19930515160010';
  console.log(employeeIdentity);
  
  let dt_homebase;
  let dt_structural;
  let dt_functional_academic;
  let dt_functional_position;
  let dt_delegation;
  let bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  function fetchEmp() {
    let url = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity; // GetEmployee
    return $.getJSON(url);
  }

  function fetchEmpPosHistory() {
    let url = "{{ config('api.ema') }}" + '/54a1ed72613fe023c6d66921ee66844f/1/' + employeeIdentity; // GetEmployeePositionHistory type 1
    return $.getJSON(url);
  }

  function fetchEmpStructHistory() {
    let url = "{{ config('api.ema') }}" + '/6e781bd7d06b69fc53882b577b57c8bb/' + employeeIdentity + '/1'; // GetStructuralPositionHistory
    return $.getJSON(url);
  }

  function fetchEmpFunctionalHistory() {
    let url = "{{ config('api.ema') }}" + '/employee-functional-history?include=functionalCategory,functionalType,functional&filters[academic_status]=0&&employeeidentitynumber=' + employeeIdentity; // getEmployeeFunctionalHistory
    return $.getJSON(url);
  }

  function fetchEmpAcademicFuncHistory() {
    let url = "{{ config('api.ema') }}" + '/employee-functional-history?include=functionalCategory&filters[academic_status]=1&&employeeidentitynumber=' + employeeIdentity; // getEmployeeFunctionalHistory
    return $.getJSON(url);
  }

  function fetchEmpDelegationHistory() {
    let url = "{{ config('api.ema') }}" + '/2200e114e171737b3588a912a77db23d/0/' + employeeIdentity; // GetPositionDelegationHistory
    return $.getJSON(url);
  }

  function initEmployeePage(){
    showLoading();

    Promise.allSettled([
      fetchEmp(),
      fetchEmpPosHistory(),
      fetchEmpStructHistory(),
      fetchEmpFunctionalHistory(),
      fetchEmpAcademicFuncHistory(),
      fetchEmpDelegationHistory()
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
      if (results[3].status === 'fulfilled') {
        renderFunctionalHistory(results[3].value.data);
      } else {
        console.warn('Riwayat fungsional gagal diambil:', results[3].reason);
      }
      if (results[4].status === 'fulfilled') {
        renderAcademicFunctionalHistory(results[4].value.data);
      } else {
        console.warn('Riwayat akademik gagal diambil:', results[4].reason);
      }
      if (results[5].status === 'fulfilled') {
        renderDelegationHistory(results[5].value.data);
      } else {
        console.warn('Riwayat delegasi gagal diambil:', results[5].reason);
      }
    }).finally(() => {
      hideLoading();
    });
  }

  // Inisialisasi DataTable dengan konfigurasi dinamis
  function initDataTable(selector, data) {
    // Mapping urutan per tabel
    const defaultOrderMap = {
      '#positionHistory': [[0, 'asc']],
      '#structuralHistory': [[0, 'asc']],
      '#functionalAcademicHistory': [[0, 'asc']],
      '#functionalPositionHistory': [[0, 'asc']],
    };

    // Mapping kolom per tabel
    const columnMap = {
      '#positionHistory': [
        { data: null, title: 'No', orderable: true, render: (d, t, r, m) => m.row + 1 },
        { data: 'positionname', title: '{{ lang("Position") }}', render: d => d || '-' },
        { data: 'positiontypeabbreviation', title: '{{ lang("Position Type") }}', render: d => d || `{{ lang('Definitive') }}` },
        { data: 'positioncode', title: '{{ lang("Position Code") }}', render: d => d || '-' },
        { data: 'positionparentname', title: '{{ lang("Parent Position") }}', render: d => d || '-' },
        { data: 'worklocationname', title: '{{ lang("Work Location") }}', render: d => d || '-' },
        {
          data: null,
          title: '{{ lang("Work Start Date") }}',
          render: (d, t, r) => {
            const fmt = d => {
              if (!d) return '';
              const [y, m, day] = (d + '').split('-');
              return `${parseInt(day)} ${bulan[parseInt(m) - 1]} ${y}`;
            };
            let start = fmt(r.positionstartdate);
            let end = fmt(r.positionenddate);
            return start && end ? `${start} - ${end}` : start || '';
          }
        },
        {
          data: 'positionhistoryactivestatus',
          title: '{{ lang("Active Status") }}',
          className: 'text-center',
          render: d =>
            d == 1
              ? '<span class="badge bg-success">Active</span>'
              : '<span class="badge bg-danger">Non Active</span>'
        },
        {
          data: null,
          title: '{{ lang("Action") }}',
          orderable: false,
          render: (d, t, r) => {
            const json = JSON.stringify(r).replace(/'/g, '&#39;');
            const historyActiveStatus = r.positionhistoryactivestatus;
            const editBtn = historyActiveStatus == 1 ? `<button type="button" class="btn btn-edit-homebase-position" data-json='${json}'><i class="text-warning fa-solid fa-pen-to-square"></i></button>` : '';
            return `<button type="button" class="btn btn-homebase-position" data-json='${json}'><i class="text-info fa-solid fa-circle-info"></i></button>${editBtn}`;
          }
        }
      ],

      '#structuralHistory': [
        { data: null, title: 'No', orderable: true, render: (d, t, r, m) => m.row + 1 },
        { data: 'positionname', title: '{{ lang("Position") }}', render: d => d || '-' },
        { data: 'worklocationname', title: '{{ lang("Work Location") }}', render: d => d || '-' },
        {
          data: null,
          title: '{{ lang("Work Start Date") }}',
          render: (d, t, r) => {
            const fmt = d => {
              if (!d) return '';
              const [y, m, day] = (d + '').split('-');
              return `${parseInt(day)} ${bulan[parseInt(m) - 1]} ${y}`;
            };
            let start = fmt(r.startdate);
            let end = fmt(r.enddate);
            return start && end ? `${start} - ${end}` : start || '';
          }
        },
        {
          data: 'positionhistoryactivestatus',
          title: '{{ lang("Active Status") }}',
          className: 'text-center',
          render: d =>
            d == 1
              ? '<span class="badge bg-success">Active</span>'
              : '<span class="badge bg-danger">Non Active</span>'
        },
        {
          data: null,
          title: '{{ lang("Action") }}',
          orderable: false,
          render: (d, t, r) => {
            const json = JSON.stringify(r).replace(/'/g, '&#39;');
            const structuralHistoryActiveStatus = r.positionhistoryactivestatus;
            const editBtn = structuralHistoryActiveStatus == 1 ? `<button type="button" class="btn btn-edit-structural-position" data-structural-json='${json}'><i class="text-warning fa-solid fa-pen-to-square"></i></button>` : '';
            return `<button type="button" class="btn btn-structural-position" data-structural-json='${json}'><i class="text-info fa-solid fa-circle-info"></i></button>${editBtn}`;
          }
        }
      ],

      '#functionalAcademicHistory' : [
        { data: null, title: 'No', orderable: true, render: (d, t, r, m) => m.row + 1 },
        {
          data: 'functional_category.name',
          title: '{{ lang("Category") }}',
          render: function (data, type, row) {
            return row.functional_category ? row.functional_category.name : '-';
          }
        },
        {
          data: null,
          title: '{{ lang("Start Date") }}',
          render: (d, t, r) => {
            if (!r.start_date) return '-';
            const [y, m, day] = (r.start_date + '').split('-');
            return `${parseInt(day)} ${bulan[parseInt(m) - 1]} ${y}`;
          }
        },
        {
          data: null,
          title: '{{ lang("End Date") }}',
          render: (d, t, r) => {
            if (!r.end_date) return '-';
            const [y, m, day] = (r.end_date + '').split('-');
            return `${parseInt(day)} ${bulan[parseInt(m) - 1]} ${y}`;
          }
        },
        {
          data: null,
          title: '{{ lang("Active Status") }}',
          className: 'text-center',
          render: (d, t, r) => {
            const status = r.active_status;
            return (status === 1 || status === '1')
              ? '<span class="badge bg-success">active</span>'
              : '<span class="badge bg-danger">Non Active</span>';
          }
        },
        {
          data: null,
          title: '{{ lang("Action") }}',
          orderable: false,
          render: (d, t, r) => {
            const json = JSON.stringify(r).replace(/'/g, '&#39;');
            return `<button type="button" class="btn btn-academic-detail" data-academic_json='${json}'><i class="text-info fa-solid fa-circle-info"></i></button>`;
          }
        }
      ],

      '#functionalPositionHistory' : [
        { data: null, title: 'No', orderable: true, render: (d, t, r, m) => m.row + 1 },
        {
          data: 'functional_type.name',
          title: '{{ lang("Type") }}',
          render: function (data, type, row) {
            return row.functional_type ? row.functional_type.name : '-';
          }
        },
        {
          data: 'functional_category.name',
          title: '{{ lang("Category") }}',
          render: function (data, type, row) {
            return row.functional_category ? row.functional_category.name : '-';
          }
        },
        {
          data: 'functional.name',
          title: '{{ lang("Functional") }}',
          render: function (data, type, row) {
            return row.functional ? row.functional.name : '-';
          }
        },
        {
          data: null,
          title: '{{ lang("Start Date") }}',
          render: (d, t, r) => {
            if (!r.start_date) return '-';
            const [y, m, day] = (r.start_date + '').split('-');
            return `${parseInt(day)} ${bulan[parseInt(m) - 1]} ${y}`;
          }
        },
        {
          data: null,
          title: '{{ lang("End Date") }}',
          render: (d, t, r) => {
            if (!r.end_date) return '-';
            const [y, m, day] = (r.end_date + '').split('-');
            return `${parseInt(day)} ${bulan[parseInt(m) - 1]} ${y}`;
          }
        },
        {
          data: null,
          title: '{{ lang("Active Status") }}',
          className: 'text-center',
          render: (d, t, r) => {
            const status = r.active_status;
            return (status === 1 || status === '1')
              ? '<span class="badge bg-success">active</span>'
              : '<span class="badge bg-danger">Non Active</span>';
          }
        },
        {
          data: null,
          title: '{{ lang("Action") }}',
          orderable: false,
          render: (d, t, r) => {
            const json = JSON.stringify(r).replace(/'/g, '&#39;');
            return `<button type="button" class="btn btn-functional" data-functional_json='${json}'><i class="text-info fa-solid fa-circle-info"></i></button>`;
          }
        }
      ],

      '#delegationPositionHistory' : [
        { data: null, title: 'No', orderable: true, render: (d, t, r, m) => m.row + 1 },
        { data: 'positiontypename', title: '{{ lang("Delegation Type") }}', render: d => d || '-' },
        { data: 'positionname', title: '{{ lang("Position") }}', render: d => d || '-' },
        { data: 'worklocationname', title: '{{ lang("Work Location") }}', render: d => d || '-' },
        {
          data: null,
          title: '{{ lang("Start Date") }}',
          render: (d, t, r) => {
            const fmt = d => {
              if (!d) return '';
              const [y, m, day] = (d + '').split('-');
              return `${parseInt(day)} ${bulan[parseInt(m) - 1]} ${y}`;
            };
            let start = fmt(r.startdate);
            let end = fmt(r.enddate);
            return start && end ? `${start} - ${end}` : start || '';
          }
        },
        {
          data: null,
          title: '{{ lang("Active Status") }}',
          className: 'text-center',
          render: (d, t, r) => {
            const status = r.activestatus;
            return (status === 1 || status === '1')
              ? '<span class="badge bg-success">active</span>'
              : '<span class="badge bg-danger">Non Active</span>';
          }
        },
        {
          data: null,
          title: '{{ lang("Action") }}',
          orderable: false,
          render: (d, t, r) => {
            const json = JSON.stringify(r).replace(/'/g, '&#39;');
            const delegationActiveStatus = r.activestatus;
            const editBtn = delegationActiveStatus == 1 ? `<button type="button" class="btn btn-edit-delegation-position" data-delegation-json='${json}'><i class="text-warning fa-solid fa-pen-to-square"></i></button>` : '';
            return `<button type="button" class="btn btn-delegation-position" data-delegation-json='${json}'><i class="text-info fa-solid fa-circle-info"></i></button>${editBtn}`;
          }
        }
      ]
    };

    const order = defaultOrderMap[selector] || [[0, 'asc']];
    const columns = columnMap[selector] || [];

    // Inisialisasi DataTable
    if (!$.fn.DataTable.isDataTable(selector)) {
      return $(selector).DataTable({
        autoWidth: true,
        data: data,
        columns: columns,
        order: order,
        dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        displayLength: 10,
        lengthMenu: [10, 25, 50, 75, 100],
        responsive: {
          details: {
            display: $.fn.dataTable.Responsive.display.modal({
              header: function (row) {
                const data = row.data();
                return 'Details of ' + (data['fullname'] ?? '');
              }
            }),
            type: 'column',
            renderer: function (api, rowIdx, columns) {
              const data = $.map(columns, function (col) {
                return col.title !== ''
                  ? `<tr data-dt-row="${col.rowIndex}" data-dt-column="${col.columnIndex}">
                      <td>${col.title}:</td>
                      <td>${col.data}</td>
                    </tr>`
                  : '';
              }).join('');
              return data ? $('<table class="table"/><tbody />').append(data) : false;
            }
          }
        }
      });
    } else {
      const dt = $(selector).DataTable();
      dt.clear().rows.add(data).draw();
      return dt;
    }
  }

  // info pegawai
  function renderEmployee(e){
    let $output;
    if (!e) {
      console.warn('Employee data is undefined');
      toastr.warning('Employee data is unavailable, please check all data in employee data');
      return;
    }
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
    $('.employee-position').text(e.positionname ?? `{{ lang('No Position') }}`);
    if (e.stucturalpositionid) {$('.employee-structural-position').text(`*${e.stucturalpositionname || '-'}`).addClass('fw-bold');
    } else {
      $('.employee-structural-position').text(`{{ lang('No Structural Position') }}`).removeClass('fw-bold');
    }
    $('#work-location-structure-link').attr('href', '{{ route("organizational-structure.employee-chart") }}');
    $('.employee-status-name').text(e.employee_status ?? '-');
    if (e.work_start_date) {
        const start = new Date(e.work_start_date);
        const now = new Date();
        let years = now.getFullYear() - start.getFullYear();
        let months = now.getMonth() - start.getMonth();
        let days = now.getDate() - start.getDate();
        if (days < 0) {
          months--;
          days += new Date(now.getFullYear(), now.getMonth(), 0).getDate();
        }
        if (months < 0) {
          years--;
          months += 12;
        }
        const period = '{{ session("locale") }}' === 'id'
          ? `${years} TAHUN ${months} BULAN ${days} HARI`
          : `${years} YEAR ${months} MONTH ${days} DAY`;
        $('.employment-period').text('{{ lang("PERIOD OF EMPLOYMENT") }} ' + period);
      } else {
        $('.employment-period').text('-');
      }
  }

  function renderPositionHistory(p){
    let dt_homebase = initDataTable('#positionHistory', p);
  }

  function renderStructuralHistory(s){
    let dt_structural = initDataTable('#structuralHistory', s);
  }

  function renderAcademicFunctionalHistory(fa){
    let dt_functional_academic = initDataTable('#functionalAcademicHistory', fa);
  }

  function renderFunctionalHistory(f){
    let dt_functional_position = initDataTable('#functionalPositionHistory', f);
  }

  function renderDelegationHistory(d){
    let dt_delegation = initDataTable('#delegationPositionHistory', d);
    const active = d.find(item => item.activestatus == 1);
    if (active) {
      $('.employee-delegation').text((active.positiontypeabbreviation ?? '') + ' - ' + (active.positionname ?? ''));
    } else {
      $('.employee-delegation').text('{{ lang("No Delegation Position") }}');
    }
  }

  $(document).on('click', '.btn-homebase-position', function(){
    showLoading();
    let HomebaseData = $(this).data('json');
    $('#detailPositionModalLabel').text('{{ lang("Employee Position Detail") }}');
    $('#employeeIdentifyNumber').val(HomebaseData.employeeidentifynumber ?? '-');
    $('#employeeName').val(HomebaseData.fullname ?? '-');
    $('#employeePosition').val(HomebaseData.positionname ?? '-');
    $('#employeeParentPosition').val(HomebaseData.positionparentname ?? '-');
    $('#employeeWorkLocation').val(HomebaseData.worklocationname ?? '-');
    $('#employeeCodePosition').val(HomebaseData.positioncode ?? '').attr('readonly', true);
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + bulan[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(HomebaseData.positionstartdate));
    $.get("{{ config('api.ema') }}" + '/adeed74755a2e3adb6589e6c96e656d2/0/' + HomebaseData.positionid, function(res){ // GetPositionHistoryDocument
      hideLoading();
      $('.position-documents').empty();
      if (res.data && res.data.length > 0) {
        let homebaseDocs = res.data;
        homebaseDocs.forEach(homebaseDoc => {
          $('#homebaseDocId').val(homebaseDoc.docid || '');
          $('#homebaseDocuments').append(`
            <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
              <div class="card-body">
                <h6 class="card-title mb-2">
                  <a href="${homebaseDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                    ${homebaseDoc.docsubtypename || 'Evidence Document'}
                  </a>
                </h6>
              </div>
            </div>
          `);
        });
        $('#btn-update-position-data').addClass('d-none');
        $('#detailPositionModal').modal('show');
      } else {
        $('.position-documents').empty();
        $('.position-documents').addClass('text-center');
        $('.position-documents').append(`
          <span>{{ lang('No Document Uploaded') }}</span><br>
          <a href="https://wa.me/6287771257208?text=saya%20mau%20menanyakan%20SK%20jabatan%20saya%20sebagai%20${HomebaseData.positionname}" target="_blank" rel="noopener noreferrer">{{ lang('Contact HR for more Detail') }}</a>
        `);
        $('#btn-update-position-data').addClass('d-none');
        $('#detailPositionModal').modal('show');
      }
    });
  });

  $(document).on('click', '.btn-edit-homebase-position', function(){
    showLoading();
    let HomebaseData = $(this).data('json');
    console.log(HomebaseData);
    
    $('#detailPositionModalLabel').text('{{ lang("Employee Position Edit") }}');
    $('#homebasePositionId').val(HomebaseData.positionid);
    $('#workLocationId').val(HomebaseData.worklocationid);
    $('#employeeIdentifyNumber').val(HomebaseData.employeeidentifynumber ?? '-');
    $('#employeeName').val(HomebaseData.fullname ?? '-');
    $('#parentPositionId').val(HomebaseData.positionparentid);
    $('#employeePosition').val(HomebaseData.positionname ?? '-');
    $('#employeeParentPosition').val(HomebaseData.positionparentname ?? '-');
    $('#employeeWorkLocation').val(HomebaseData.worklocationname ?? '-');
    $('#employeeCodePosition').val(HomebaseData.positioncode ?? '').attr('readonly', false);
    $('#positionCategory').val(HomebaseData.category);
    $('#positionMainStatus').val(HomebaseData.mainpositionstatus == null ? '0' : HomebaseData.mainpositionstatus);
    $('#positionActiveStatus').val(HomebaseData.positionactivestatus);
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + bulan[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(HomebaseData.positionstartdate));
    $('#employeeStartDateRaw').val(HomebaseData.positionstartdate ? (HomebaseData.positionstartdate + '').split(' ')[0] : '');
    $('#employeeEndDateRaw').val(HomebaseData.positionenddate ? (HomebaseData.positionenddate + '').split(' ')[0] : '');
    $.get("{{ config('api.ema') }}" + '/adeed74755a2e3adb6589e6c96e656d2/0/' + HomebaseData.positionid, function(res){ // GetPositionHistoryDocument
      hideLoading();
      $('.position-documents').empty();
      if (res.data && res.data.length > 0) {
        let homebaseDocs = res.data;
        homebaseDocs.forEach(homebaseDoc => {
          $('#homebaseDocId').val(homebaseDoc.docid || '');
          $('#homebaseDocuments').append(`
            <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
              <div class="card-body">
                <h6 class="card-title mb-2">
                  <a href="${homebaseDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                    ${homebaseDoc.docsubtypename || 'Evidence Document'}
                  </a>
                </h6>
              </div>
            </div>
          `);
        });
        $('#btn-update-position-data').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      } else {
        $('.position-documents').empty();
        $('.position-documents').addClass('text-center');
        $('.position-documents').append(`
          <span>{{ lang('No Document Uploaded') }}</span><br>
          <a href="https://wa.me/6287771257208?text=saya%20mau%20menanyakan%20SK%20jabatan%20saya%20sebagai%20${HomebaseData.positionname}" target="_blank" rel="noopener noreferrer">{{ lang('Contact HR for more Detail') }}</a>
        `);
        $('#btn-update-position-data').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      }
    });
  });

  $(document).on('click', '.btn-structural-position', function(){
    showLoading();
    let structuralData = $(this).data('structural-json');
    $('#detailPositionModalLabel').text('{{ lang("Structural Position Detail") }}');
    $('#employeeIdentifyNumber').val(structuralData.employeeidentifynumber ?? '-');
    $('#employeeName').val(structuralData.fullname ?? '-');
    $('#employeePosition').val(structuralData.positionname ?? '-');
    $('#employeeParentPosition').val(structuralData.positionparentname ?? '-');
    $('#employeeWorkLocation').val(structuralData.worklocationname ?? '-');
    $('#employeeCodePosition').val(structuralData.code ?? '').attr('readonly', true);
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + bulan[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(structuralData.startdate));
    $.get("{{ config('api.ema') }}" + '/adeed74755a2e3adb6589e6c96e656d2/0/' + structuralData.positionid, function(res){ // GetPositionHistoryDocument
      hideLoading();
      $('.position-documents').empty();
      if (res.data && res.data.length > 0) {
        let structuralDocs = res.data;
        structuralDocs.forEach(structuralDoc => {
          $('.position-documents').append(`
            <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
              <div class="card-body">
                <h6 class="card-title mb-2">
                  <a href="${structuralDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                    ${structuralDoc.docsubtypename || 'Evidence Document'}
                  </a>
                </h6>
              </div>
            </div>
          `);
        });
        $('#detailPositionModal').modal('show');
      } else {
        $('.position-documents').empty();
        $('.position-documents').addClass('text-center');
        $('.position-documents').append(`
          <span>{{ lang('No Document Uploaded') }}</span><br>
          <a href="https://wa.me/6287771257208?text=saya%20mau%20menanyakan%20SK%20jabatan%20Structural%20saya%20sebagai%20${structuralData.positionname}" target="_blank" rel="noopener noreferrer">{{ lang('Contact HR for more Detail') }}</a>
        `);
        $('#detailPositionModal').modal('show');
      }
    });
  });

  $(document).on('click', '.btn-edit-structural-position', function(){
    showLoading();
    let structuralData = $(this).data('structural-json');
    $('#detailPositionModalLabel').text('{{ lang("Employee Structural Edit") }}');
    $('#homebasePositionId').val(structuralData.positionid);
    $('#workLocationId').val(structuralData.worklocationid);
    $('#employeeIdentifyNumber').val(structuralData.employeeidentifynumber ?? '-');
    $('#employeeName').val(structuralData.fullname ?? '-');
    $('#parentPositionId').val(structuralData.positionparentid);
    $('#employeePosition').val(structuralData.positionname ?? '-');
    $('#employeeParentPosition').val(structuralData.positionparentname ?? '-');
    $('#employeeWorkLocation').val(structuralData.worklocationname ?? '-');
    $('#employeeCodePosition').val(structuralData.positioncode ?? '').attr('readonly', false);
    $('#positionCategory').val(structuralData.category);
    $('#positionMainStatus').val(structuralData.mainpositionstatus == null ? '0' : structuralData.mainpositionstatus);
    $('#positionActiveStatus').val(structuralData.positionactivestatus);
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + bulan[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(structuralData.positionstartdate));
    $('#employeeStartDateRaw').val(structuralData.positionstartdate ? (structuralData.positionstartdate + '').split(' ')[0] : '');
    $('#employeeEndDateRaw').val(structuralData.positionenddate ? (structuralData.positionenddate + '').split(' ')[0] : '');
    $.get("{{ config('api.ema') }}" + '/adeed74755a2e3adb6589e6c96e656d2/0/' + structuralData.positionid, function(res){
      hideLoading();
      $('.position-documents').empty();
      if (res.data && res.data.length > 0) {
        let homebaseDocs = res.data;
        homebaseDocs.forEach(homebaseDoc => {
          $('#homebaseDocId').val(homebaseDoc.docid || '');
          $('#homebaseDocuments').append(`
            <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
              <div class="card-body">
                <h6 class="card-title mb-2">
                  <a href="${homebaseDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                    ${homebaseDoc.docsubtypename || 'Evidence Document'}
                  </a>
                </h6>
              </div>
            </div>
          `);
        });
        $('#btn-update-position-data').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      } else {
        $('.position-documents').empty();
        $('.position-documents').addClass('text-center');
        $('.position-documents').append(`
          <span>{{ lang('No Document Uploaded') }}</span><br>
          <a href="https://wa.me/6287771257208?text=saya%20mau%20menanyakan%20SK%20jabatan%20saya%20sebagai%20${structuralData.positionname}" target="_blank" rel="noopener noreferrer">{{ lang('Contact HR for more Detail') }}</a>
        `);
        $('#btn-update-position-data').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      }
    });
  });

  $(document).on('click', '.btn-edit-structural-position', function(){
    showLoading();
    let structuralData = $(this).data('structural-json');
    $('#detailPositionModalLabel').text('{{ lang("Employee Structural Edit") }}');
    $('#homebasePositionId').val(structuralData.positionid);
    $('#workLocationId').val(structuralData.worklocationid);
    $('#employeeIdentifyNumber').val(structuralData.employeeidentifynumber ?? '-');
    $('#employeeName').val(structuralData.fullname ?? '-');
    $('#parentPositionId').val(structuralData.positionparentid);
    $('#employeePosition').val(structuralData.positionname ?? '-');
    $('#employeeParentPosition').val(structuralData.positionparentname ?? '-');
    $('#employeeWorkLocation').val(structuralData.worklocationname ?? '-');
    $('#employeeCodePosition').val(structuralData.code ?? '').attr('readonly', false);
    $('#positionCategory').val(structuralData.category);
    $('#positionMainStatus').val(structuralData.mainpositionstatus == null ? '0' : structuralData.mainpositionstatus);
    $('#positionActiveStatus').val(structuralData.positionactivestatus);
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + bulan[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(structuralData.startdate));
    $('#employeeStartDateRaw').val(structuralData.startdate ? (structuralData.startdate + '').split(' ')[0] : '');
    $('#employeeEndDateRaw').val(structuralData.enddate ? (structuralData.enddate + '').split(' ')[0] : '');
    $.get("{{ config('api.ema') }}" + '/adeed74755a2e3adb6589e6c96e656d2/0/' + structuralData.positionid, function(res){ // GetPositionHistoryDocument
      hideLoading();
      $('.position-documents').empty();
      if (res.data && res.data.length > 0) {
        let structuralDocs = res.data;
        structuralDocs.forEach(structuralDoc => {
          $('#homebaseDocId').val(structuralDoc.docid || '');
          $('#homebaseDocuments').append(`
            <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
              <div class="card-body">
                <h6 class="card-title mb-2">
                  <a href="${structuralDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                    ${structuralDoc.docsubtypename || 'Evidence Document'}
                  </a>
                </h6>
              </div>
            </div>
          `);
        });
        $('#btn-update-position-data').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      } else {
        $('.position-documents').empty();
        $('.position-documents').addClass('text-center');
        $('.position-documents').append(`
          <span>{{ lang('No Document Uploaded') }}</span><br>
          <a href="https://wa.me/6287771257208?text=saya%20mau%20menanyakan%20SK%20jabatan%20saya%20sebagai%20${structuralData.positionname}" target="_blank" rel="noopener noreferrer">{{ lang('Contact HR for more Detail') }}</a>
        `);
        $('#btn-update-position-data').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      }
    });
  });

  $(document).on('click', '.btn-delegation-position', function(){
    showLoading();
    let delegationData = $(this).data('delegation-json');
    console.log(delegationData);
    $('#detailPositionModalLabel').text('{{ lang("Delegation Position Detail") }}');
    $('#employeeIdentifyNumber').val(delegationData.employeeidentifynumber ?? '-');
    $('#employeeName').val(delegationData.fullname ?? '-');
    $('#employeePosition').val(delegationData.positionname ?? '-');
    $('#employeeParentPosition').val(delegationData.positionparentname ?? '-');
    $('#employeeWorkLocation').val(delegationData.worklocationname ?? '-');
    $('#employeeCodePosition').val(delegationData.code ?? '').attr('readonly', true);
    $('#btn-update-position-data').addClass('d-none');
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + bulan[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(delegationData.startdate));
    $.get("{{ config('api.ema') }}" + '/0cff7074847d7349d584a59d83be55f2/0/' + delegationData.positionid, function(res){ // GetPositionHistoryDocument
      hideLoading();
      $('.position-documents').empty();
      if (res.data && res.data.length > 0) {
        let structuralDocs = res.data;
        structuralDocs.forEach(structuralDoc => {
          $('.position-documents').append(`
            <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
              <div class="card-body">
                <h6 class="card-title mb-2">
                  <a href="${structuralDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                    ${structuralDoc.docsubtypename || 'Evidence Document'}
                  </a>
                </h6>
              </div>
            </div>
          `);
        });
        $('#detailPositionModal').modal('show');
      } else {
        $('.position-documents').empty();
        $('.position-documents').addClass('text-center');
        $('.position-documents').append(`
          <span>{{ lang('No Document Uploaded') }}</span><br>
          <a href="https://wa.me/6287771257208?text=saya%20mau%20menanyakan%20SK%20jabatan%20Delegation%20saya%20sebagai%20${delegationData.positionname}" target="_blank" rel="noopener noreferrer">{{ lang('Contact HR for more Detail') }}</a>
        `);
        $('#detailPositionModal').modal('show');
      }
    });
  });

  $(document).on('click', '.btn-edit-delegation-position', function(){
    showLoading();
    let delegationData = $(this).data('delegation-json');
    $('#detailPositionModalLabel').text('{{ lang("Employee Delegation Edit") }}');
    $('#homebasePositionId').val(delegationData.positionid);
    $('#workLocationId').val(delegationData.worklocationid);
    $('#employeeIdentifyNumber').val(delegationData.employeeidentifynumber ?? '-');
    $('#employeeName').val(delegationData.fullname ?? '-');
    $('#parentPositionId').val(delegationData.positionparentid ?? '');
    $('#employeePosition').val(delegationData.positionname ?? '-');
    $('#employeeParentPosition').val(delegationData.positionparentname ?? '-');
    $('#employeeWorkLocation').val(delegationData.worklocationname ?? '-');
    $('#employeeCodePosition').val(delegationData.code ?? '').attr('readonly', false);
    $('#positionCategory').val(delegationData.positioncategoryid);
    $('#positionMainStatus').val(delegationData.mainpositionstatus == null ? '0' : delegationData.mainpositionstatus);
    $('#positionActiveStatus').val(delegationData.activestatus);
    function fmt(d) {
      if (!d) return '-';
      let s = (d + '').split(' ')[0];
      let parts = s.split('-');
      if (parts.length < 3) return '-';
      let y = parts[0], m = parseInt(parts[1], 10), day = parseInt(parts[2], 10);
      return day + ' ' + bulan[m - 1] + ' ' + y;
    }
    $('#employeeStartDate').val(fmt(delegationData.startdate));
    $('#employeeStartDateRaw').val(delegationData.startdate ? (delegationData.startdate + '').split(' ')[0] : '');
    $('#employeeEndDateRaw').val(delegationData.enddate ? (delegationData.enddate + '').split(' ')[0] : '');
    $.get("{{ config('api.ema') }}" + '/0cff7074847d7349d584a59d83be55f2/0/' + delegationData.positionid, function(res){ // GetPositionDelegationDocument
      hideLoading();
      $('.position-documents').empty();
      if (res.data && res.data.length > 0) {
        let delegationDocs = res.data;
        delegationDocs.forEach(delegationDoc => {
          $('#homebaseDocId').val(delegationDoc.docid || '');
          $('#homebaseDocuments').append(`
            <div class="card me-2 mb-2 position-relative" style="width: 12rem;">
              <div class="card-body">
                <h6 class="card-title mb-2">
                  <a href="${delegationDoc.docurl}" class="text-decoration-none text-primary" data-fancybox>
                    ${delegationDoc.docsubtypename || 'Evidence Document'}
                  </a>
                </h6>
              </div>
            </div>
          `);
        });
        $('#btn-update-position-data').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      } else {
        $('.position-documents').empty();
        $('.position-documents').addClass('text-center');
        $('.position-documents').append(`
          <span>{{ lang('No Document Uploaded') }}</span><br>
          <a href="https://wa.me/6287771257208?text=saya%20mau%20menanyakan%20SK%20jabatan%20saya%20sebagai%20${delegationData.positionname}" target="_blank" rel="noopener noreferrer">{{ lang('Contact HR for more Detail') }}</a>
        `);
        $('#btn-update-position-data').removeClass('d-none');
        $('#detailPositionModal').modal('show');
      }
    });
  });

  $(document).ready(function() {
    initEmployeePage();
    $('#formUpdatePositionData').submit(function(e){
      e.preventDefault();
      showLoading();
      let positionId = $('#homebasePositionId').val();
      let workLocationId = $('#workLocationId').val();
      let positionName = $('#employeePosition').val();
      let positionParentId = $('#parentPositionId').val();
      let positionCategory = $('#positionCategory').val();
      let positionMainStatus = $('#positionMainStatus').val();
      let positionActiveStatus = $('#positionActiveStatus').val();
      let positionCode = $('#employeeCodePosition').val();
      let positionStartDate = $('#employeeStartDateRaw').val();
      let positionEndDate = $('#employeeEndDateRaw').val();
      $.ajax({
        url : "{{ config('api.ema') }}" + '/be5e2d9120d0ba8790107771f2deccff',
        method: 'POST',
        data: {
          positionid: positionId,
          worklocationid: workLocationId,
          name: positionName,
          parentid: positionParentId,
          category: positionCategory,
          positionmainstatus: positionMainStatus,
          positionactivestatus: positionActiveStatus,
          code: positionCode,
          startdate: positionStartDate,
          enddate: positionEndDate
        },
        success: function(response){
          hideLoading();
          if(response.status === 'Success') {
            $('#detailPositionModal').modal('hide');
            initEmployeePage();
            Swal.fire({
              icon: 'success',
              title: '{{ lang("Success") }}',
              text: response.message,
              timer: 2000,
              showConfirmButton: false
            });
          } else {
            let errorDetails = '';
            if (response.data && typeof response.data === 'object') {
              errorDetails = Object.entries(response.data)
                .map(([field, msgs]) => `<b>${field}:</b> ${Array.isArray(msgs) ? msgs.join(', ') : msgs}`)
                .join('<br>');
            }
            Swal.fire({
              icon: 'error',
              title: '{{ lang("Error") }}',
              html: (response.message || '{{ lang("Failed to update position data") }}') + (errorDetails ? '<br><br>' + errorDetails : '')
            });
          }
        },
        error: function(response){
          hideLoading();
          Swal.fire({
            icon: 'error',
            title: '{{ lang("Error") }}',
            text: response.responseJSON?.message || '{{ lang("Failed to update position data") }}'
          });
        }
      })
    });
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
        <p class="mb-0 employee-structural-position"></p>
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
        <a class="btn btn-sm btn-primary mt-3" id="work-location-structure-link" href="">{{ lang('View Chart') }}</a>
      </div>
    </div>
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#employee-position">{{ lang('Position') }}</button>
        </li>
        <li class="nav-item" id="structuralPosition">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#structural-position">{{ lang('Structural') }}</button>
        </li>
        <li class="nav-item" id="functionalAcademic">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#functional-academic">{{ lang('Functional Academic') }}</button>
        </li>
        <li class="nav-item" id="functionalPosition">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#functional-position">{{ lang('Functional') }}</button>
        </li>
        <li class="nav-item" id="delegationPosition">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation-position">{{ lang('Delegation') }}</button>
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
        <div class="tab-pane fade" id="functional-academic" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="functionalAcademicHistory">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="functional-position" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="functionalPositionHistory">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="delegation-position" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="delegationPositionHistory">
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
          <h5 id="detailPositionModalLabel">{{ lang('Position Detail') }}</h5>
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
            <div class="card-header border-bottom pb-0">
              <h5>{{ lang('Position Data') }}</h5>
            </div>
            <form id="formUpdatePositionData">
              <input type="hidden" name="category" id="positionCategory">
              <input type="hidden" name="positionmainstatus" id="positionMainStatus">
              <input type="hidden" name="positionactivestatus" id="positionActiveStatus">
              <input type="hidden" id="employeeStartDateRaw">
              <input type="hidden" id="employeeEndDateRaw">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Position') }}</label>
                    <input class="form-control" type="text" id="employeePosition" name="name" readonly>
                    <input type="hidden" id="homebasePositionId" name="positionid">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Position Code') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('The unique code assigned to the position for ODS purposes') }}"></i></label>
                    <input class="form-control" type="text" id="employeeCodePosition" name="code" readonly>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Work Location') }}</label>
                    <input class="form-control" type="text" id="employeeWorkLocation" readonly>
                    <input type="hidden" id="workLocationId" name="worklocationid">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Parent Position') }}</label>
                    <input class="form-control" type="text" id="employeeParentPosition" readonly>
                    <input type="hidden" id="parentPositionId" name="parentid">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Work Start Date') }}</label>
                    <input class="form-control" type="text" id="employeeStartDate" name="startdate" readonly>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Work End Date') }}</label>
                    <input class="form-control" type="text" id="employeeEndDate" name="enddate" readonly>
                  </div>
                </div>
                <div class="text-end">
                  <button class="btn btn-sm btn-warning d-none" id="btn-update-position-data">{{ lang('Update') }}</button>
                </div>
              </div>
            </form>
          </div>
          <div class="card">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('SK Data') }}</h5>
            </div>
            <div class="card-body">
              <div class="position-documents">
              </div>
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