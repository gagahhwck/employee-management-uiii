@extends('layouts.layoutMaster')
@section('title', lang('Manage Employee Status'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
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
  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  $(document).ready(function() {
    let dt_classificationDetails;
    let dt_functionalPositions;
    let dt_academicPositions;
    let dt_inpassingPromotions;
    const employeeIdentity = "{{ $data }}";
      const monthsID = [
      'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function fetchEmployee() {
      let url = "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + employeeIdentity; // GetEmployee
      return $.getJSON(url);
    }

    function fetchEducationHistory() {
      let url = "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + employeeIdentity + '/0/0/0/1'; // GetEmployeeEducationHistory
      return $.getJSON(url);
    }

    function fetchEmploymentStatusHistory()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity + '/0/1'; // GetEmploymentStatusHistory
      return $.getJSON(url);
    }

    function fetchEmploymentRankFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity + '/0/1'; // GetEmploymentRankFunctionHistory
      return $.getJSON(url);
    }

    function fetchEmploymentStatusHistories()
    {
      let url = "{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + employeeIdentity; // GetEmploymentStatusHistory loop table
      return $.getJSON(url);
    }

    function fetchEmploymentFunctionHistories()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity; // GetEmploymentFunctionHistory loop table
      return $.getJSON(url);
    }

    function fetchEmploymentRankFunctionHistories()
    {
      let url = "{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + employeeIdentity; // GetEmploymentRankFunctionHistory loop table
      return $.getJSON(url);
    }

    function fetchEmploymentFunctionalHistories()
    {
      let url = "{{ config('api.ema') }}" + '/employee-functional-history?employeeidentitynumber=' + employeeIdentity + '&include=functional_document.humanresource_document'; // getEmployeeFunctionalHistory loop table
      return $.getJSON(url);
    }

    function fetchEmploymentFunctionHistory()
    {
      let url = "{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + employeeIdentity + '/0/1'; // GetEmploymentFunctionHistory
      return $.getJSON(url);
    }

    function fetchEmploymentDelegationHistory()
    {
      let url = "{{ config('api.ema') }}" + '/2200e114e171737b3588a912a77db23d/0/' + employeeIdentity + '/1'; // GetPositionDelegationHistory
      return $.getJSON(url);
    }

    function initEmployeePage(){
      showLoading();

      Promise.allSettled([
        fetchEmployee(), // 0
        fetchEducationHistory(), // 1
        fetchEmploymentStatusHistory(), // 2
        fetchEmploymentStatusHistories(), // 3
        fetchEmploymentFunctionHistories(), // 4
        fetchEmploymentRankFunctionHistories(), // 5
        fetchEmploymentFunctionalHistories(), // 6
        fetchEmploymentRankFunctionHistory(), // 7
        fetchEmploymentFunctionHistory(), // 8
        fetchEmploymentDelegationHistory(), // 9
      ]).then(results => {
        if (results[0].status === 'fulfilled') {
          renderEmployeeProfile(results[0].value.Data[0]);
        }
        if (results[1].status === 'fulfilled') {
          $('.employee-education').text(
            results[1].value.Data[0] ? `${results[1].value.Data[0].education_categories}` : '-'
          );
        }
        if (results[3].status === 'fulfilled') {
          renderEmploymentStatusHistories(results[3].value.data);
        }
        if (results[4].status === 'fulfilled') {
          renderAcademicPositionHistories(results[4].value.data);
        }
        if (results[5].status === 'fulfilled') {
          renderInpassingPromotionHistories(results[5].value.data);
        }
        if (results[6].status === 'fulfilled') {
          renderFunctionalPositionHistories(results[6].value.data);
        }
        if (results[7].status === 'fulfilled') {
          $('.inpassing').text(
            results[7].value.data[0]
              ? `${results[7].value.data[0].employmentrankname}`
              : '-'
          );
        }
        if (results[8].status === 'fulfilled') {
          $('.academic-position').text(
            results[8].value.data[0]
              ? `${results[8].value.data[0].functional.position.detail_name}`
              : '-'
          );
        }
        if (results[9].status === 'fulfilled') {
          $('.employee-delegation').text(
            results[9].value.data[0]
              ? `${results[9].value.data[0].positiontypeabbreviation} - ${results[9].value.data[0].positionname}`
              : '-'
          );
        }
      }).finally(() => {
        hideLoading();
      });
    }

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
      $('.employee-number').text(p.identify_number ?? '-');
      $('.employee-position').text(p.positionname ?? '-');
      $('.employee-status-name').text(p.employee_status ?? '-');
      $('.employment-period').text(p.lamakerja ?? '-');
      $('.employee-age').text(p.age ? p.age + ` {{ lang('Years') }}` : '-');
      if (p.employment_type_id === '2') {
        $('#nav-academic-position').addClass('disabled').attr('disabled', true);
      } else {
        $('#nav-academic-position').removeClass('disabled').removeAttr('disabled');
      }
    }

    function renderEmploymentStatusHistories(classificationData) {
      dt_classificationDetails = initDataTable('#classificationDetails', classificationData || []);
    }

    function renderFunctionalPositionHistories(functionalData) {
      dt_functionalPositions = initDataTable('#functionalPositions', functionalData || []);
    }

    function renderAcademicPositionHistories(academicData) {
      dt_academicPositions = initDataTable('#academicPositions', academicData || []);
    }

    function renderInpassingPromotionHistories(inpassingData) {
      dt_inpassingPromotions = initDataTable('#inpassingPromotions', inpassingData || []);
    }

    function initDataTable(selector, data) {
      const defaultOrderMap = {
        '#classificationDetails': [[5, 'asc']],
        '#inpassingPromotions': [[4, 'asc']],
        '#academicPositions': [[4, 'asc']],
        '#functionalPositions': [[3, 'asc']],
      };

      const columnMap = {
        '#classificationDetails': [
          { data: 'employmentstatusname',
            title: '{{ lang("Employee Classification Details") }}'
          },
          { data: 'employmentcategoryname',
            title: '{{ lang("Employee Status") }}'
          },
          {
            data: null,
            title: '{{ lang("Work Start Date") }}',
            render: function (data, type, row) {
              if (!row.startdate) return '-';

              const date = new Date(row.startdate);
              const day = String(date.getDate()).padStart(2, '0');
              const month = monthsID[date.getMonth()];
              const year = date.getFullYear();

              return `${day} ${month} ${year}`;
            }
          },
          {
            data: 'duration',
            title: '{{ lang("Duration") }}'
          },
          {
            data: null,
            title: '{{ lang("Approval Status") }}',
            render: function (data, type, row) {
              if (row.approvalstatus === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (row.approvalstatus == '1') {
                return '<span class="badge bg-success">Approved</span>';
              } else {
                return '<span class="badge bg-danger">Decline</span>';
              }
            }
          },
          {
            data: 'activestatus',
            title: '{{ lang("Active Status") }}',
            render: function (data, type, row) {
              if (data === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (data == '1') {
                return '<span class="badge bg-success">Active</span>';
              } else {
                return '<span class="badge bg-danger">Not Active</span>';
              }
            }
          },
          {
            data: null,
            title: '{{ lang("Action") }}',
            render: function (data, type, row) {
              const classificationJSON = encodeURIComponent(JSON.stringify(row));
              return `
                <button type="button" class="btn btn-classification-detail"
                        data-classification="${classificationJSON}">
                  <i class="text-info fa-solid fa-info-circle"></i>
                </button>
              `;
            }
          }
        ],
        '#functionalPositions': [
          { data: 'functional.name', title : '{{ lang("Functional Position") }}' },
          {
            data: null,
            title: '{{ lang("Work Start Date") }}',
            render: function (data, type, row) {
              if (!row.startdate) return '-';

              const date = new Date(row.startdate);
              const day = String(date.getDate()).padStart(2, '0');
              const month = monthsID[date.getMonth()];
              const year = date.getFullYear();

              return `${day} ${month} ${year}`;
            }
          },
          {
            data: null,
            title: '{{ lang("Approval Status") }}',
            render: function (data, type, row) {
              if (row.approvalstatus === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (row.approvalstatus == '1') {
                return '<span class="badge bg-success">Approved</span>';
              } else {
                return '<span class="badge bg-danger">Decline</span>';
              }
            }
          },
          {
            data: 'activestatus',
            title: '{{ lang("Active Status") }}',
            render: function (data, type, row) {
              if (data === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (data == '1') {
                return '<span class="badge bg-success">Active</span>';
              } else {
                return '<span class="badge bg-danger">Not Active</span>';
              }
            }
          },
          {
            data: null,
            title: '{{ lang("Action") }}',
            render: function (data, type, row) {
              const inpassingJSON = encodeURIComponent(JSON.stringify(row));
              return `
                <button type="button" class="btn btn-inpassing-detail"
                        data-inpassing="${inpassingJSON}">
                  <i class="text-info fa-solid fa-info-circle"></i>
                </button>
              `;
            }
          }
        ],
        '#academicPositions': [
          { data: 'employmentfunctionname', title: '{{ lang("Academic Position") }}'},
          {
            data: null,
            title: '{{ lang("Work Start Date") }}',
            render: function (data, type, row) {
              if (!row.startdate) return '-';

              const date = new Date(row.startdate);
              const day = String(date.getDate()).padStart(2, '0');
              const month = monthsID[date.getMonth()];
              const year = date.getFullYear();

              return `${day} ${month} ${year}`;
            }
          },
          { data: 'duration', title: '{{ lang("Duration")}}'},
          {
            data: null,
            title: '{{ lang("Approval Status") }}',
            render: function (data, type, row) {
              if (row.approvalstatus === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (row.approvalstatus == '1') {
                return '<span class="badge bg-success">Approved</span>';
              } else {
                return '<span class="badge bg-danger">Decline</span>';
              }
            }
          },
          {
            data: 'activestatus',
            title: '{{ lang("Active Status") }}',
            render: function (data, type, row) {
              if (data === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (data == '1') {
                return '<span class="badge bg-success">Active</span>';
              } else {
                return '<span class="badge bg-danger">Not Active</span>';
              }
            }
          },
          {
            data: null,
            title: '{{ lang("Action") }}',
            render: function (data, type, row) {
              const academicJSON = encodeURIComponent(JSON.stringify(row));
              return `
                <button type="button" class="btn btn-academic-detail"
                        data-academic="${academicJSON}">
                  <i class="text-info fa-solid fa-info-circle"></i>
                </button>
              `;
            }
          }
        ],
        '#inpassingPromotions': [
          { data: 'employmentrankname', title: '{{ lang("Rank") }}'},
          {
            data: null,
            title: '{{ lang("Work Start Date") }}',
            render: function (data, type, row) {
              if (!row.startdate) return '-';

              const date = new Date(row.startdate);
              const day = String(date.getDate()).padStart(2, '0');
              const month = monthsID[date.getMonth()];
              const year = date.getFullYear();

              return `${day} ${month} ${year}`;
            }
          },
          { data: 'duration', title: '{{ lang("Duration")}}'},
          {
            data: null,
            title: '{{ lang("Approval Status") }}',
            render: function (data, type, row) {
              if (row.approvalstatus === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (row.approvalstatus == '1') {
                return '<span class="badge bg-success">Approved</span>';
              } else {
                return '<span class="badge bg-danger">Decline</span>';
              }
            }
          },
          {
            data: 'activestatus',
            title: '{{ lang("Active Status") }}',
            render: function (data, type, row) {
              if (data === null) {
                return '<span class="badge bg-secondary">-</span>';
              } else if (data == '1') {
                return '<span class="badge bg-success">Active</span>';
              } else {
                return '<span class="badge bg-danger">Not Active</span>';
              }
            }
          },
          {
            data: null,
            title: '{{ lang("Action") }}',
            render: function (data, type, row) {
              const inpassingJSON = encodeURIComponent(JSON.stringify(row));
              return `
                <button type="button" class="btn btn-inpassing-detail"
                        data-inpassing="${inpassingJSON}">
                  <i class="text-info fa-solid fa-info-circle"></i>
                </button>
              `;
            }
          }
        ],
      };

      const order = defaultOrderMap[selector] || [[0, 'asc']];
      const columns = columnMap[selector] || [];

      let table;
      if (!$.fn.DataTable.isDataTable(selector)) {
        table = $(selector).DataTable({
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
        table = $(selector).DataTable();
        table.clear();
        if (Array.isArray(data) && data.length) {
            table.rows.add(data);
        }
        table.draw();
      }
      return table;
    }

    //  edit classification detail
    $(document).on('click', '.btn-classification-detail', function(){
      showLoading();
      const encoded = $(this).attr('data-classification');
      try {
        const classificationData = JSON.parse(decodeURIComponent(encoded));
        const statusStartDate = toDateInputFormat(classificationData.startdate);
        const statusEndDate = toDateInputFormat(classificationData.enddate);
        $('#employeeName').val(classificationData.fullname);
        $('#employeeClassification').append(new Option(classificationData.employmentstatusname, classificationData.employmentstatusid, true, true)).trigger('change');
        $('#employeeStatus').append(new Option(classificationData.employmentcategoryname, classificationData.employmentcategoryid, true, true)).trigger('change');
        $('#employeeIdentifyNumber').val(classificationData.employeeidentifynumber).attr('readonly', true);
        $('#employeeIdentityNumber').val(classificationData.employeeidentitynumber);
        $('#workStartDate').val(classificationData.startdate);
        $('#employeeCivilServantNIP').val(classificationData.civilservantnumber);
        $('#instidentitynumber').val(classificationData.instidentitynumber);
        $('#statusApproval').val(classificationData.approvalstatus);
        $('#statusActive').val(classificationData.activestatus);
        $('#startDateStatus').val(statusStartDate);
        $('#endDateStatus').val(statusEndDate);
        if (classificationData.approvalby && classificationData.approvaldate) {
          $('.approval-information').removeClass('d-none');
          $('#statusApprovalBy').html(classificationData.approvalby);
          const dateStr = classificationData.approvaldate;
          const dateObj = new Date(dateStr);
          const day = dateObj.getDate();
          const month = monthsID[dateObj.getMonth()];
          const year = dateObj.getFullYear();
          const formattedDate = `${day} ${month} ${year}`;
          $('#statusApproveDate').html(formattedDate);
          $('#statusNotes').html(classificationData.approvalcomment ?? '-');
        }
        $.get("{{ config('api.ema') }}" + '/f0ea47a99c8f6b9d420bbfa284ba5c2d/0/' + classificationData.employmentstatushistoryid, function(res) {
          hideLoading();
          if (res.data.length > 0) {
            const statusDoc = res.data[0];
            console.log(statusDoc.docurl);
            $('#evidence-classification').removeClass('d-none');
            $('.evidence-classification-file').attr('href', statusDoc.docurl);
            $('#employeeStatusModal').modal('show');
          } else {
            $('#evidence-classification').addClass('d-none');
            $('.evidence-classification-file').attr('href', '#');
            $('#employeeStatusModal').modal('show');
          }
        });
      } catch (err) {
        console.error('Gagal parse data-classification', err, encoded);
      }
    });

    //  edit inpassing detail
    $(document).on('click', '.btn-inpassing-detail', function(){
      showLoading();
      const encoded = $(this).attr('data-inpassing');
      try {
        const inpassingData = JSON.parse(decodeURIComponent(encoded));
        const inpassingStartDate = toDateInputFormat(inpassingData.startdate);
        const inpassingEndDate = toDateInputFormat(inpassingData.enddate);
        $.ajax({
          url: "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338/0/' + inpassingData.employmentrankid,
          type: 'GET',
          dataType: 'json',
          success: function(response) {
            hideLoading();
            const rank = response.data[0];
            $('#employeeRank').append(new Option(rank.rankname + ' (' + rank.rankgroup + ')', rank.rankid, true, true)).trigger('change');
            $('#employeeRankModal').modal('show');
          },
          error: function(err) {
            hideLoading();
            console.log(err);
            $('#employeeRankModal').modal('show');
          }
        })
        $('#employeeNameRank').val(inpassingData.fullname);
        $('#employeeIdentityNumberRank').val(inpassingData.employeeidentifynumber);
        $('#inpassingRank').val(inpassingData.employmentrankname);
        $('#startDateRank').val(inpassingStartDate);
        $('#endDateRank').val(inpassingEndDate);
        $('#statusApprovalRank').val(inpassingData.approvalstatus);
        $('#statusActiveRank').val(inpassingData.activestatus);
        hideLoading();
      } catch (err) {
        console.error('Gagal parse data-inpassing', err, encoded);
      }
    });

    // edit academic position detail
    $(document).on('click', '.btn-academic-detail', function(){
      const encoded = $(this).attr('data-academic');
      try {
        const academicData = JSON.parse(decodeURIComponent(encoded));
        const academicStartDate = toDateInputFormat(academicData.startdate);
        const academicEndDate = toDateInputFormat(academicData.enddate);
        const academicApproveDate = academicData.approvaldate ? toDateInputFormat(academicData.approvaldate) : '';
        $('#employeeNameAcademic').val(academicData.fullname);
        $('#employeeIdentityNumberAcademic').val(academicData.employeeidentifynumber);
        $('#employeeAcademicPosition').append(new Option(academicData.employmentfunctionname, academicData.employmentfunctionid, true, true)).trigger('change');
        $('#startDateAcademicPosition').val(academicStartDate);
        $('#endDateAcademicPosition').val(academicEndDate);
        $('.approval-academic-area').removeClass('d-none');
        $('.approval-academic-information').removeClass('d-none');
        $('#statusApprovalAcademic').val(academicData.approvalstatus);
        $('#statusActiveAcademic').val(academicData.activestatus);
        if (academicData.activestatus === '0' || academicData.approvalstatus === '0') {
          $('#statusActiveAcademic').prop('disabled', true);
          $('#statusApprovalAcademic').prop('disabled', true);
        }
        $('#statusApproveDateAcademic').text(academicApproveDate);
        $('#statusApprovalByAcademic').text(academicData.approvalby);
        $('#statusNotesAcademic').text(academicData.approvalcomment);
        $('#employeeAcademicModal').modal('show');
      } catch (err) {
        console.error('Gagal parse data-academic', err, encoded);
      }
    });

    initEmployeePage();

    // modal inpassing submission
    $('#submission-inpassing').on('click', function() {
      $('#employeeSubmissionRankModal').modal('show');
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
      <li class="breadcrumb-item">
          <a href="javascript:void(0);">{{ lang('Employee Status') }}</a>
      </li>
      <li class="breadcrumb-item active">{{ lang('Detail Employee Status') }}</li>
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
    <hr class="border-bottom border-1 mb-5">
    <div class="d-flex justify-content-between px-5 py">
      <div class="text-center">
        <i class="fa-solid mb-2 fa-cake-candles fa-2xl"></i>
        <p class="fs-normal my-2 employee-age"></p>
      </div>
      <div class="text-center">
        <i class="fa-solid mb-2 fa-user-graduate fa-2xl"></i>
        <p class="fs-normal my-2 employee-education"></p>
      </div>
      <div class="text-center">
        <i class="fa-solid mb-2 fa-handshake fa-2xl"></i>
        <p class="fs-normal my-2 academic-position"></p>
      </div>
      <div class="text-center">
        <i class="fa-solid mb-2 fa-ranking-star fa-2xl"></i>
        <p class="fs-normal my-2 inpassing"></p>
      </div>
      {{-- <div class="text-center">
        <i class="fa-solid mb-2 fa-id-card fa-2xl"></i>
        <p class="fs-normal my-2 employee-card"></p>
      </div> --}}
    </div>
    <hr class="border-bottom border-1">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#employee-classification-details">{{ lang('Employee Classification Details') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#functional-position">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link disabled" role="tab" data-bs-toggle="tab" data-bs-target="#academic-position" id="nav-academic-position">{{ lang('Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#inpassing-promotion">{{ lang('Inpassing and Promotion') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="employee-classification-details" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="classificationDetails">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="functional-position" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="functionalPositions">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="academic-position" role="tabpanel">
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="academicPositions">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="inpassing-promotion" role="tabpanel">
          <div class="d-flex justify-content-between align-items-center">
            <h5>{{ lang('Inpassing and Promotion') }}</h5>
            <button class="btn btn-primary" type="button" id="submission-inpassing">{{ lang('Submission Inpassing') }}</button>
          </div>
          <div class="card-datatable table-responsive pt-0">
            <table class="table table-bordered" id="inpassingPromotions">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CLASSIFICATION MODALS -->
<div class="modal fade" id="employeeStatusModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Employee Classification Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="card">
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label">{{ lang('Name') }}</label>
              <input type="text" class="form-control" id="employeeName" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }} <span class="text-danger">*</span></label>
              <select id="employeeClassification" class="form-select" disabled></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Status') }} <span class="text-danger">*</span></label>
              <select id="employeeStatus" class="form-select" disabled></select>
            </div>
            <div class="d-flex row mb-3">
              <div class="col-md-4">
                <label class="form-label">{{ lang('NRP') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="employeeIdentifyNumber" readonly/>
              </div>
              <div class="col-md-4">
                <label class="form-label civil-servant-nip">{{ lang('Civil Servant NIP') }}</label>
                <input type="text" class="form-control" id="employeeCivilServantNIP" readonly/>
              </div>
              <div class="col-md-4">
                <label class="form-label">{{ lang('NITK') }}</label>
                <input type="text" class="form-control" id="employeeNITK" readonly/>
              </div>
            </div>
            <div class="d-flex row mb-3">
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="startDateStatus" readonly/>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Work End Date') }}</label>
                <input type="date" class="form-control" id="endDateStatus" readonly/>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" name="" id="statusApproval" disabled>
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approved') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" name="activestatus" id="statusActive" disabled>
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
            <div class="py-3 text-center d-none" id="evidence-classification">
              <a class="evidence-classification-file" data-fancybox><i class="text-danger fa-solid fa-file-pdf fa-2xl"></i></a>
            </div>
            <div class="border-bottom border-2 mb-2">
              <h5 class="mb-1">{{ lang('Approval Information') }}</h5>
            </div>
            <div class="d-flex row">
              <div class="col-md-6">
                <label class="form-label">{{ lang('Approved Date') }}</label>
                <p id="statusApproveDate"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Approval/Rejected By') }}</label>
                <p id="statusApprovalBy"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Notes') }}</label>
                <p id="statusNotes"></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- RANK MODALS -->
<div class="modal fade" id="employeeRankModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Employee Rank Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="card">
          <div class="card-body">
            <div class="d-flex row mb-3">
              <div class="col-md-6">
                <label class="form-label">{{ lang('Name') }}</label>
                <input type="text" class="form-control" id="employeeNameRank" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="employeeIdentityNumberRank" readonly/>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Rank') }} <span class="text-danger">*</span></label>
              <select id="employeeRank" class="form-select" disabled></select>
            </div>
            <div class="d-flex row mb-3">
              <div class="col-md-6">
                <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="startDateRank" readonly/>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Work End Date') }}</label>
                <input type="date" class="form-control" id="endDateRank" readonly/>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">{{ lang('Approval Status') }}</label>
              <select class="form-select" id="statusApprovalRank" disabled>
                <option value="">{{ lang('Select') }}</option>
                <option value="1">{{ lang('Approved') }}</option>
                <option value="0">{{ lang('Reject') }}</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">{{ lang('Active Status') }}</label>
              <select class="form-select" id="statusActiveRank" disabled>
                <option value="">{{ lang('Select') }}</option>
                <option value="1">{{ lang('Active') }}</option>
                <option value="0">{{ lang('Not Active') }}</option>
              </select>
            </div>
            <div class="border-bottom border-2 mb-2">
              <h5 class="mb-1">{{ lang('Approval Information') }}</h5>
            </div>
            <div class="d-flex row">
              <div class="col-md-6">
                <label class="form-label">{{ lang('Approved Date') }}</label>
                <p id="statusApproveDate"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Approval/Rejected By') }}</label>
                <p id="statusApprovalBy"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Notes') }}</label>
                <p id="statusNotes"></p>
              </div>
            </div>
          </div>
          <div class="card-footer text-center">
            <button type="submit" class="btn btn-success btn-sm">{{ lang('Save') }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="employeeSubmissionRankModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Submission Rank & Promotion') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="submissionRankForm" method="post">
        @csrf
        <div class="modal-body">
          <div class="bg-warning rounded mb-3">
            <p class="mb-0 p-2 text-white">{{ lang('Note: make sure you are eligible for promotion.') }}</p>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Rank') }} <span class="text-danger">*</span></label>
            <select id="employeeInpassing" class="form-select"></select>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="submissionStartDate"/>
          </div>
          <div class="text-end">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">{{ lang('Cancel') }}</button>
            <button type="submit" class="btn btn-success btn-sm">{{ lang('Save') }}</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="employeeAcademicModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Academic Position Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="card">
          <div class="card-body">
            <div class="d-flex row">
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Name') }}</label>
                <input type="text" class="form-control" id="employeeNameAcademic" readonly>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="employeeidentitynumber" id="employeeIdentityNumberAcademic" readonly/>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Lecturer Academic Position') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="employeeAcademicPosition" disabled></select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="startDateAcademicPosition" readonly/>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Work End Date') }}</label>
                <input type="date" class="form-control" id="endDateAcademicPosition" readonly/>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" id="statusApprovalAcademic" disabled>
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approved') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" id="statusActiveAcademic" disabled>
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
            <div class="approval-academic-information d-none">
              <div class="border-bottom border-2 mb-2">
                <h5 class="mb-1">{{ lang('Approval Information') }}</h5>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Approved Date') }}</label>
                <p id="statusApproveDateAcademic"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Approval/Rejected By') }}</label>
                <p id="statusApprovalByAcademic"></p>
              </div>
              <div class="col-md-6">
                <label class="form-label">{{ lang('Notes') }}</label>
                <p id="statusNotesAcademic"></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


@endsection

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
