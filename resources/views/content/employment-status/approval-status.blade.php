@extends('layouts.layoutMaster')

@section('title', lang('Historical Data Approval'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  $(document).ready(function(){
    const sotk_id = @json($sotk_id ?? null);
    const baseUrl = "{{ config('api.ema') }}";
    const monthsID = [
      'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    // ──────────────────────────────────────────────
    // CONFIG per tab — semua perbedaan ada di sini
    // ──────────────────────────────────────────────
    const tabConfig = {
      classification: {
        label: '{{ lang("Classification Position") }}',
        tableId: '#approvalClassificationTable',
        filterId: '#filterClassification',
        listEndpoint: '/5238d2d5b7006fa1f8b433b2fc1dd199/0/',
        docEndpoint: '/f0ea47a99c8f6b9d420bbfa284ba5c2d/0/',
        approveEndpoint: '/4b341b52e3424df25a5f173a01e421c2',
        nonActiveEndpoint: '/54cf91b5670fd7c3e85332beff4bbcbc',
        checkActiveEndpoint: '/d07209edfe3cc7eff70dee0985469658/',
        checkActiveIdField: 'employmentstatushistoryid',
        updateEndpoint: '/48a5284dd87feb48941873c18eef3f54',
        updateFields: (row, enddate, activestatus) => ({
          employmentstatushistoryid: row[tabConfig.classification.rowIdField] || row[tabConfig.classification.idField],
          employeeidentifynumber: row.employeeidentifynumber,
          employeeidentitynumber: row.employeeidentitynumber,
          employmentstatusid: row.employmentstatusid,
          employmentcategoryid: row.employmentcategoryid,
          startdate: row.startdate,
          enddate: enddate,
          activestatus: activestatus,
        }),
        idField: 'employmentstatushistoryid',
        rowIdField: 'id',
        nameField: 'employmentcategoryname',
        positionLabel: '{{ lang("Employee Status") }}',
        
        extraColumns: [
          { title: '{{ lang("Employee Status") }}', data: 'employmentcategoryname' },
          { title: '{{ lang("Employee Classification Details") }}', data: 'employmentstatusname', defaultContent: '-' },
        ],
        dt: null,
        filter: { workLocationId: '' },
      },
      academic: {
        label: '{{ lang("Academic Position") }}',
        tableId: '#approvalAcademicTable',
        filterId: '#filterAcademic',
        listEndpoint: '/83f1e5494e364caf5587a2a6068bbc03/0/',
        docEndpoint: '/8197eee9d7cd75ffc32548c7963715e0/0/',
        approveEndpoint: null, // skip — disiapkan alurnya  
        nonActiveEndpoint: '/a4244dfbf43b04a5558f50d561a6792d',
        checkActiveEndpoint: '/97e741e5c02ee4098ed4cf5c5cabbd01/',
        checkActiveIdField: 'employmentfunctionhistoryid',
        updateEndpoint: '/10516c773cb7f88dc14e00e111346cdc',
        updateFields: (row, enddate, activestatus) => ({
          employmentfunctionhistoryid: row[tabConfig.academic.rowIdField] || row[tabConfig.academic.idField],
          employeeidentitynumber: row.employeeidentitynumber,
          employmentfunctionid: row.employmentfunctionid,
          startdate: row.startdate,
          enddate: enddate,
          activestatus: activestatus,
        }),
        idField: 'employmentfunctionhistoryid',
        rowIdField: 'id',
        nameField: 'employmentfunctionname',
        positionLabel: '{{ lang("Academic Position") }}',
        extraColumns: [
          { title: '{{ lang("Academic Position") }}', data: 'employmentfunctionname' },
          { title: '{{ lang("Employee Classification Details") }}', data: 'employmentstatusname' },
        ],
        dt: null,
        filter: { workLocationId: '' },
      },
      inpassing: {
        label: '{{ lang("Inpassing Position") }}',
        tableId: '#approvalInpassingTable',
        filterId: '#filterInpassing',
        listEndpoint: '/73bf700255df46bea2b7005c0efddb45/0/',
        docEndpoint: '/451e7d5daeb8e7fe3f3e904d51cf0afe/0/',
        approveEndpoint: '/aa33ab4b1cf41ccf5a366b33026e8536',
        nonActiveEndpoint: '/8065cf193681a74f05a60847f1b9d195',
        checkActiveEndpoint: '/af242c955b79a62d78df57ea84168e42/',
        checkActiveIdField: 'employmentrankfunctionhistoryid',
        updateEndpoint: '/7a305b1eaa8df33f4696bfe3a0182635',
        updateFields: (row, enddate, activestatus) => ({
          employmentrankfunctionhistoryid: row[tabConfig.inpassing.rowIdField] || row[tabConfig.inpassing.idField],
          employmentrankid: row.employmentrankid,
          employeeidentitynumber: row.employeeidentitynumber,
          employmentfunctionid: row.employmentfunctionid,
          startdate: row.startdate,
          enddate: enddate,
          activestatus: activestatus,
        }),
        idField: 'employmentrankfunctionhistoryid',
        rowIdField: 'id',
        nameField: 'employmentrankname',
        positionLabel: '{{ lang("Inpassing Position") }}',
        extraColumns: [
          { title: '{{ lang("Rank") }}', data: 'employmentrankname', defaultContent: '-' },
          { title: '{{ lang("Employee Classification Details") }}', data: 'employmentstatusname' },
        ],
        dt: null,
        filter: { workLocationId: '' },
      },
    };

    // ──────────────────────────────────────────────
    // Render helpers
    // ──────────────────────────────────────────────
    function renderDate(data, type, row) {
      if (!row.createdat) return '-';
      const iso = row.createdat.replace(' ', 'T');
      const date = new Date(iso);
      if (isNaN(date)) return '-';
      const day   = String(date.getDate()).padStart(2, '0');
      const month = monthsID[date.getMonth()];
      const year  = date.getFullYear();
      const hours = String(date.getHours()).padStart(2, '0');
      const mins  = String(date.getMinutes()).padStart(2, '0');
      const secs  = String(date.getSeconds()).padStart(2, '0');
      return `${day} ${month} ${year} ${hours}:${mins}:${secs}`;
    }

    function buildColumns(cfg) {
      return [
        {
          title: '{{ lang("No") }}', data: null, orderable: false,
          render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1,
        },
        { title: '{{ lang("NRP") }}', data: 'employeeidentifynumber' },
        { title: '{{ lang("Identity Card") }}', data: 'employeeidentitynumber' },
        { title: '{{ lang("Employee") }}', data: 'fullname' },
        ...cfg.extraColumns,
        { title: '{{ lang("Update Date") }}', data: null, render: renderDate },
        {
          title: '{{ lang("Action") }}', data: null, orderable: false,
          render: function (data, type, row) {
            const json = encodeURIComponent(JSON.stringify(row));
            return `<button type="button" class="btn btn-approval-action" data-type="${cfg.key}" data-row="${json}">
                      <i class="text-warning fa-solid fa-pen-to-square"></i>
                    </button>`;
          }
        },
      ];
    }

    // ──────────────────────────────────────────────
    // Generic: load data ke DataTable
    // ──────────────────────────────────────────────
    function loadApprovalData(key) {
      const cfg = tabConfig[key];
      const workLocationId = cfg.filter.workLocationId || '0';
      showLoading();

      $.ajax({
        url: baseUrl + cfg.listEndpoint + workLocationId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          hideLoading();
          const rows = response.data || [];

          if (!cfg.dt) {
            cfg.key = key; // simpan key supaya bisa dipakai di buildColumns
            cfg.dt = $(cfg.tableId).DataTable({
              data: rows,
              columns: buildColumns(cfg),
              responsive: true,
              processing: true,
            });
          } else {
            cfg.dt.clear().rows.add(rows).draw();
          }
        },
        error: function() {
          hideLoading();
          toastr.error('{{ lang("Failed to load data") }}');
        }
      });
    }

    // ──────────────────────────────────────────────
    // Generic: buka modal approval
    // ──────────────────────────────────────────────
    $(document).on('click', '.btn-approval-action', function() {
      const type = $(this).data('type');
      const cfg  = tabConfig[type];
      const row  = JSON.parse(decodeURIComponent($(this).attr('data-row')));

      // Populate modal
      $('#approvalType').val(type);
      $('#approvalRecordId').val(row[cfg.rowIdField] || row[cfg.idField]);
      $('#approvalEmployeeIdentity').val(row.employeeidentitynumber);
      $('#approvalEmployeeName').val(row.fullname);
      $('#approvalEmployeeNRP').val(row.employeeidentifynumber);
      $('#approvalPositionLabel').text(cfg.positionLabel);
      $('#approvalPositionName').val(row[cfg.nameField] || '-');
      // Employee Classification hanya untuk classification
      if (type === 'classification') {
        $('#approvalEmploymentClassification').val(row.employmentstatusname || '-');
        $('#approvalClassificationWrapper').show();
      } else {
        $('#approvalClassificationWrapper').hide();
      }
      $('#approvalStartDate').val(row.startdate ? toDateInputFormat(row.startdate) : '');
      const originalEndDate = row.enddate ? toDateInputFormat(row.enddate) : '';
      $('#approvalEndDate').val(originalEndDate);
      $('#approvalEndDate').data('original', originalEndDate);
      $('#approvalEndDate').data('row', JSON.stringify(row));
      $('#approvalStatus').val(row.approvalstatus || '');
      $('#approvalComment').val('');
      $('#approvalInfoDate').text(row.approveddate || '-');
      $('#approvalInfoBy').text(row.approvedby || '-');
      $('#approvalInfoNotes').text(row.approvalnotes || '-');
      $('#approvalModalTitle').text(cfg.label + ' — {{ lang("Approval") }}');

      // Load dokumen pendukung
      loadDocuments(type, row);

      $('#approvalModal').modal('show');
    });

    // ──────────────────────────────────────────────
    // Generic: load dokumen pendukung
    // ──────────────────────────────────────────────
    function loadDocuments(type, row) {
      const cfg = tabConfig[type];
      const docId = row[cfg.rowIdField] || row[cfg.idField];
      const $container = $('#approvalDocuments');
      $container.html('<p class="text-muted">{{ lang("Loading documents...") }}</p>');

      $.ajax({
        url: baseUrl + cfg.docEndpoint + docId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          const docs = response.data || response.Data || [];
          if (!docs.length) {
            $container.html('<p class="text-muted">{{ lang("No documents found") }}</p>');
            return;
          }
          let html = '<ul class="list-group">';
          docs.forEach(function(doc) {
            const name = doc.docname || '{{ lang("Document") }}';
            const number = doc.docnumber ? ` (${doc.docnumber})` : '';
            const url  = doc.docurl || '#';
            html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>${name} - ${number}</span>
                        <a href="${url}" target="_blank" class="btn btn-sm btn-outline-primary" data-fancybox>
                          <i class="fa-solid fa-eye"></i>
                        </a>
                     </li>`;
          });
          html += '</ul>';
          $container.html(html);
        },
        error: function() {
          $container.html('<p class="text-danger">{{ lang("Failed to load documents") }}</p>');
        }
      });
    }

    // ──────────────────────────────────────────────
    // Generic: proses approval / decline
    // ──────────────────────────────────────────────
    $('#formApproval').on('submit', function(e) {
      e.preventDefault();
      $('#approvalModal').modal('hide');
      showLoading();
      processApproval();
    });

    async function processApproval() {
      const type            = $('#approvalType').val();
      const cfg             = tabConfig[type];
      const recordId        = $('#approvalRecordId').val();
      const empIdentity     = $('#approvalEmployeeIdentity').val();
      const approvalStatus  = $('#approvalStatus').val();
      const approvalComment = $('#approvalComment').val();
      const today           = new Date().toISOString().split('T')[0];

      if (!cfg.approveEndpoint) {
        hideLoading();
        toastr.info('{{ lang("Approval for this type is not yet available") }}');
        return;
      }

      try {
        // Jika approve (status = 1), cek data aktif lama lalu nonaktifkan
        if (approvalStatus === '1') {
          const checkResponse = await $.get(baseUrl + cfg.checkActiveEndpoint + empIdentity + '/0/1');
          const activeRecord = (checkResponse.data || [])[0];

          if (activeRecord && activeRecord[cfg.checkActiveIdField] != recordId) {
            const currentName = activeRecord[cfg.nameField] || '-';
            hideLoading();

            const result = await Swal.fire({
              title: '{{ lang("Are you sure?") }}',
              text: `{{ lang("There is an active record") }} (${currentName}). {{ lang("Updating this will deactivate the previous record.") }}`,
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: '{{ lang("Yes, proceed!") }}',
              cancelButtonText: '{{ lang("No, cancel!") }}',
            });

            if (!result.isConfirmed) return;

            showLoading();
            // Nonaktifkan record lama
            const nonActiveData = {
              activestatus: 0,
              enddate: today,
            };
            nonActiveData[cfg.checkActiveIdField] = activeRecord[cfg.checkActiveIdField];

            await $.post(baseUrl + cfg.nonActiveEndpoint, nonActiveData);
          }
        }

        // Update approval record yang dipilih
        const approveData = {
          approvalstatus: approvalStatus,
          approvalcomment: approvalComment || (approvalStatus === '1' ? 'APPROVED' : 'REJECTED'),
        };
        approveData[cfg.idField] = recordId;

        await $.post(baseUrl + cfg.approveEndpoint, approveData);

        // Update endpoint (activestatus + enddate jika berubah)
        const currentEndDate = $('#approvalEndDate').val();
        const originalEndDate = $('#approvalEndDate').data('original');
        const activestatus = approvalStatus === '1' ? 1 : 0;

        if (cfg.updateEndpoint) {
          const rowData = JSON.parse($('#approvalEndDate').data('row'));
          const updateData = cfg.updateFields(rowData, currentEndDate || rowData.enddate, activestatus);
          await $.post(baseUrl + cfg.updateEndpoint, updateData);
        }

        hideLoading();
        toastr.success(cfg.label + ' {{ lang("updated successfully") }}');
        loadApprovalData(type);
      } catch (error) {
        console.error(error);
        hideLoading();
        $('#approvalModal').modal('show');
        toastr.error(error.responseJSON?.message || '{{ lang("Failed to update") }}');
      }
    }

    // ──────────────────────────────────────────────
    // Init filter select2 per tab
    // ──────────────────────────────────────────────
    const select2Config = data_select2({
      placeholder: '{{ lang("Select Units") }}',
      url: baseUrl + '/64d4f7003b9cc79b015f2abad3be857d/' + sotk_id + '/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return { id: item.worklocationid, text: item.name };
      })
    });

    Object.keys(tabConfig).forEach(function(key) {
      const cfg = tabConfig[key];

      $(cfg.filterId).select2(select2Config);

      $(cfg.filterId).on('change', function() {
        cfg.filter.workLocationId = $(this).val();
        loadApprovalData(key);
      });
    });

    // ──────────────────────────────────────────────
    // Load semua tab
    // ──────────────────────────────────────────────
    loadApprovalData('classification');
    loadApprovalData('academic');
    loadApprovalData('inpassing');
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
      <a href="javascript:void(0);">{{ lang('Employment Status') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('employment-status.approval-history') }}">{{ lang('Historical Data Approval') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-classification-position">{{ lang('Classification Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-academic-position">{{ lang('Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-inpassing-position">{{ lang('Inpassing Position') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="navs-classification-position" role="tabpanel">
          <div class="d-flex justify-content-between align-items-baseline">
            <div class="mb-3">
              <label class="form-label">{{ lang('Units') }}</label>
              <select class="form-select" id="filterClassification"></select>
            </div>
          </div>
          <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table table-bordered" id="approvalClassificationTable">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="navs-academic-position" role="tabpanel">
          <div class="d-flex justify-content-between align-items-baseline">
            <div class="mb-3">
              <label class="form-label">{{ lang('Units') }}</label>
              <select class="form-select" id="filterAcademic"></select>
            </div>
          </div>
          <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table table-bordered" id="approvalAcademicTable">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
        <div class="tab-pane fade" id="navs-inpassing-position" role="tabpanel">
          <div class="d-flex justify-content-between align-items-baseline">
            <div class="mb-3">
              <label class="form-label">{{ lang('Units') }}</label>
              <select class="form-select" id="filterInpassing"></select>
            </div>
          </div>
          <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table table-bordered" id="approvalInpassingTable">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- GENERIC APPROVAL MODAL --}}
<div class="modal fade" id="approvalModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="approvalModalTitle">{{ lang('Approval') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formApproval">
          @csrf
          <input type="hidden" id="approvalType">
          <input type="hidden" id="approvalRecordId">
          <input type="hidden" id="approvalEmployeeIdentity">
          <div class="card mb-0">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Name') }}</label>
                  <input type="text" class="form-control" id="approvalEmployeeName" readonly>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('NRP') }}</label>
                  <input type="text" class="form-control" id="approvalEmployeeNRP" readonly>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" id="approvalPositionLabel">{{ lang('Position') }}</label>
                  <input type="text" class="form-control" id="approvalPositionName" readonly>
                </div>
                <div class="col-md-6 mb-3" id="approvalClassificationWrapper" style="display:none;">
                  <label class="form-label">{{ lang('Employee Classification Details') }}</label>
                  <input type="text" class="form-control" id="approvalEmploymentClassification" readonly>
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label">{{ lang('Start Date') }}</label>
                  <input type="date" class="form-control" id="approvalStartDate" readonly>
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label">{{ lang('End Date') }}</label>
                  <input type="date" class="form-control" id="approvalEndDate">
                </div>
              </div>

              {{-- Dokumen pendukung --}}
              <div class="border-bottom border-2 mb-2 mt-2">
                <h6 class="mb-1">{{ lang('Supporting Documents') }}</h6>
              </div>
              <div id="approvalDocuments" class="mb-3">
                <p class="text-muted">{{ lang('No documents found') }}</p>
              </div>

              {{-- Approval action --}}
              <div class="border-bottom border-2 mb-2 mt-3">
                <h6 class="mb-1">{{ lang('Approval Action') }}</h6>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Approval Status') }} <span class="text-danger">*</span></label>
                  <select class="form-select" id="approvalStatus" required>
                    <option value="">{{ lang('Select') }}</option>
                    <option value="1">{{ lang('Approved') }}</option>
                    <option value="0">{{ lang('Reject') }}</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <textarea class="form-control" id="approvalComment" rows="2" placeholder="{{ lang('Add notes...') }}"></textarea>
                </div>
              </div>

              {{-- Approval information (existing) --}}
              <div class="border-bottom border-2 mb-2 mt-2">
                <h6 class="mb-1">{{ lang('Approval Information') }}</h6>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <label class="form-label">{{ lang('Approved Date') }}</label>
                  <p id="approvalInfoDate">-</p>
                </div>
                <div class="col-md-4">
                  <label class="form-label">{{ lang('Approval/Rejected By') }}</label>
                  <p id="approvalInfoBy">-</p>
                </div>
                <div class="col-md-4">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approvalInfoNotes">-</p>
                </div>
              </div>
            </div>
            <div class="card-footer text-end">
              <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">{{ lang('Cancel') }}</button>
              <button type="submit" class="btn btn-warning btn-sm">{{ lang('Update') }}</button>
            </div>
          </div>
        </form>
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
