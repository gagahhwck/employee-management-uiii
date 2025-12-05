@extends('layouts.layoutMaster')

@section('title', lang('Manage Discharge'))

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
@endsection

@section('page-script')
<script>
  let filters = {
    employeeClassificationId: null,
    dischargeCategoryId: null,
    positionId: null,
    functionalPositionId: null,
    employeeClassificationDetailId: null,
    dischargeDate: null,
  }
  let dt_discharge;

  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  function hasActiveFilter() {
    return Object.values(filters).some(v => v);
  }

  $('#toggleFilterBtn').on('click', function () {
    const area = $('#filterDischargeArea');
    const icon = $('#filterIcon');

    if (hasActiveFilter()) {
      area.removeClass('d-none');
      icon.removeClass('fa-angle-down').addClass('fa-angle-up');
      return;
    }

    area.toggleClass('d-none');

    if (area.hasClass('d-none')) {
      icon.removeClass('fa-angle-up').addClass('fa-angle-down'); // area tertutup
    } else {
      icon.removeClass('fa-angle-down').addClass('fa-angle-up'); // area terbuka
    }
  });

  $('#employeeClassification').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/8d8a35533d087bfce2ff5c2a77f0a7f4',
      callback: (response) => response.data.map(function(item) {
        return {
        id: item.id,
        text: item.name,
        }
      })
    }));

    $('#dischargeCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/fe2cc71d11bac0895bf4239e055d7faf/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
        id: item.id,
        text: item.name,
        }
      })
    }));

    $('#dischargeType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: $('#employeeDischargeModal'),
      url: "{{ config('api.ema') }}" + '/fe2cc71d11bac0895bf4239e055d7faf/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
        id: item.id,
        text: item.name,
        }
      })
    }));

    $('#dischargeType').on('change', function() {
      $('#dischargeTypeName').val($('#dischargeType option:selected').text());
      if ($(this).val() === '1') {
        $('#retirementDateContainer').show();
      } else {
        $('#retirementDateContainer').hide();
      }
    });

    $('#position').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/0/0/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
        id: item.positionid,
        text: item.name,
        }
      })
    }));

    $('#functionalPosition').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
        id: item.id,
        text: item.name,
        }
      })
    }));

    $('#employeeClassificationDetails').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
        id: item.id,
        text: item.name,
        }
      })
    }));

  $('#employeeClassification').on('change', function() {
    filters.employeeClassificationId = this.value || null;
    loadData();
  });

  $('#dischargeCategory').on('change', function() {
    filters.dischargeCategoryId = this.value || null;
    loadData();
  });

  $('#position').on('change', function() {
    filters.positionId = this.value || null;
    loadData();
  });

  $('#functionalPosition').on('change', function() {
    filters.functionalPositionId = this.value || null;
    loadData();
  });

  $('#employeeClassificationDetails').on('change', function() {
    filters.employeeClassificationDetailId = this.value || null;
    loadData();
  });

  $('#dischargeDate').on('change', function() {
    filters.dischargeDate = this.value || null;
    loadData();
  });

  function loadData(){
    showLoading();
    $.ajax({
      url: "{{ config('api.ema') }}" + '/797a13a2e4c1d77b274d532f6b14a14c/0/'
      + (filters.employeeClassificationId || 0) + '/'
      + (filters.dischargeCategoryId || 0) + '/'
      + (filters.positionId || 0) + '/'
      + (filters.functionalPositionId || 0) + '/'
      + (filters.employeeClassificationDetailId || 0) + '/'
      + (filters.dischargeDate || 0),
      type: 'GET',
      dataType: 'json',
      success: function(response){
        hideLoading();
        const data = response.data;
        if (!dt_discharge) {
          dt_discharge = $('#dischargeTable').DataTable({
            data: data,
            columns: [
              { title: 'NRP', data: 'employeeidentifynumber', className: 'px-3' },
              { title: '{{ lang("fullname") }}', data: 'fullname', className: 'px-2' },
              { title: '{{ lang("Last Position") }}', data: 'positionname', className: 'px-2' },
              { title: '{{ lang("Work Location") }}', data: 'worklocationname', className: 'px-2' },
              { title: '{{ lang("Profession") }}', data: 'employeetypename', className: 'px-2' },
              { title: '{{ lang("Functional Position") }}', data: 'employmentfunctionname', className: 'px-2' },
              { title: '{{ lang("Retiring") }}', data: 'retirementtime', className: 'px-2' },
              { title: '{{ lang("Discharge Category") }}', data: 'employeedischargetypename', className: 'px-2' },
              {
                title: '{{ lang("Action") }}',
                data: null,
                className: 'text-center px-3',
                responsivePriority: 1,
                render: (data, type, row) => {
                  const dischargeJSON = encodeURIComponent(JSON.stringify(row));
                  return `
                    <button class="btn btn-action" data-discharge='${dischargeJSON}'>
                      <i class="text-danger fa-solid fa-ban"></i>
                    </button>
                  `;
                }
              }
            ],
            responsive: {
                details: {
                    type: 'inline',
                    target: 'tr' // tetap ada responsive tapi tidak collapse action
                }
            },
             columnDefs: [
              { responsivePriority: 2, targets: 0 }, // NRP
              { responsivePriority: 3, targets: 1 }, // Fullname
              { responsivePriority: 4, targets: 2 }, // Position
              { responsivePriority: 5, targets: 3 }, // Work Location
              { responsivePriority: 6, targets: 4 }, // Profession
              { responsivePriority: 7, targets: 5 }, // Functional
              { responsivePriority: 8, targets: 6 }, // Retiring
              { responsivePriority: 9, targets: 7 }, // Discharge Category
            ],
            order: [[6, 'desc']]
          });
        } else {
          dt_discharge.clear().rows.add(data).draw();
        }
      },
      error: function(err){
        hideLoading();
        console.error(err);
        toastr.error(err.responseJSON?.message || 'Error loading data');
      }
    });
  }

  $(document).ready(function() {
    loadData();

    $(document).on('click', '.btn-action', function() {
      showLoading();
      const encoded = $(this).data('discharge');
      const dischargeData = JSON.parse(decodeURIComponent(encoded));
      const workStartDate = parseDMY(dischargeData.workstartdate).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
      const retirementDate = parseDMY(dischargeData.retirementdate).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
      console.log(dischargeData);
      $('#dischargeFullname').val(dischargeData.fullname);
      $('#dischargeNrp').val(dischargeData.employeeidentifynumber);
      $('#employeeIdentityNumber').val(dischargeData.employeeidentitynumber);
      $('#dischargePosition').val(dischargeData.positionname);
      $('#dischargeFunctionalPosition').val(dischargeData.employmentfunctionname);
      $('#dischargeStartDate').val(workStartDate);
      $('#dischargeRetirementDate').val(retirementDate);
      $('#docSubtypeMappingId').val(dischargeData.employeetypeid === "1" ? '10' : '9'); // 10: TENDIK, 9: DOSEN
      $.ajax({
        url : "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + dischargeData.employeeidentitynumber,
        type: 'GET',
        dataType: 'json',
        success: function(resData){
          hideLoading();
          const date = new Date(resData.Data[0].birthdate);
          const birthDate = date.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
          $('#dischargeDateOfBirth').val(birthDate);
          $('#dischargeWorkDuration').val(resData.Data[0].lamakerja);
          $('#employeeDischargeModal').modal('show');
        },
        error: function(err){
          hideLoading();
          $('#employeeDischargeModal').modal('show');
        }
      })
    });

    $('#employeeDischargeForm').on('submit', async function(e) {
      e.preventDefault();
      showLoading();

      let emailFailed = false;

      try {
        // 1. Discharge
        const discargeForm = {
            employeeidentitynumber: $('#employeeIdentityNumber').val(),
            workenddate: $('#dischargeWorkEndDate').val(),
            employeedischargetypeid: $('#dischargeType').val(),
        };
        const resDischarge = await $.post('{{ config("api.ema") }}' + '/9077a5bda76b1292f4322b3b1b7416ad', discargeForm);

        // 2. Non Active
        const NonActiveForm = {
          employeeidentitynumber: $('#employeeIdentityNumber').val(),
          activestatus: 0,
        };
        const resNonActive = await $.post('{{ config("api.ema") }}' + '/3cfa1fdcc3d7ca67612e4b7e82fdf4cc', NonActiveForm);

        // 3. Upload Evidence
        const evidenceForm = new FormData();
        evidenceForm.append("docsubtypemappingid", $('#docSubtypeMappingId').val());
        evidenceForm.append("employeeidentitynumber", $('#employeeIdentityNumber').val());
        evidenceForm.append("name", $('#dischargeEvidenceTitle').val());
        evidenceForm.append("url", $('#dischargeEvidence')[0].files[0]);
        evidenceForm.append("letternumber", $('#dischargeEvidenceNumber').val());

        const resEvidence = await $.ajax({
          url: '{{ config("api.ema") }}' + '/c06eff225ba6a8cd24a20cdbda0dfcf7',
          type: 'POST',
          data: evidenceForm,
          processData: false,
          contentType: false,
        });

        // 4. Mapping Doc
        const docId = resEvidence.docid;
        const mappingDoc = {
            employeeidentitynumber: $('#employeeIdentityNumber').val(),
            docid: docId,
        };
        const resMappingDoc = await $.post('{{ config("api.ema") }}' + '/c6d586c75217dcbd913f6f20482e2b74', mappingDoc);

        // 5. Email Notification (try/catch terpisah)
        try {
          const resEmailForm = {
            fullname: $('#dischargeFullname').val(),
            employeeidentifynumber: $('#dischargeNrp').val(),
            employeeidentitynumber: $('#employeeIdentityNumber').val(),
            workenddate: $('#dischargeWorkEndDate').val(),
            employeedischargetypename: $('#dischargeTypeName').val(),
          };

          const resEmail = await $.post('{{ config("api.ema") }}' + '/75e6c6826337a3e0792d34adb489b362', resEmailForm);
        } catch (emailError) {
          emailFailed = true; // tandai bahwa email gagal dikirim
          console.error("Email notification failed:", emailError);
        }

        hideLoading();
        $('#employeeDischargeModal').modal('hide');

        // SHOW SUCCESS + INFO EMAIL
        Swal.fire({
            icon: 'success',
            title: emailFailed ? '{{ lang("Success, but email failed!") }}' : '{{ lang("Success!") }}',
            html: emailFailed
              ? '{{ lang("Employee discharged successfully, but failed to send email notification.") }}'
              : '{{ lang("Employee discharged successfully.") }}'
        });

        loadData();

      } catch (error) {
        hideLoading();
        Swal.fire({
            icon: 'error',
            title: 'Failed',
            text: error.responseJSON?.message ?? 'Terjadi kesalahan, coba lagi.',
        });
      }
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
      <a href="{{ route('discharge.manage') }}">{{ lang('Manage Discharge') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <h5>{{ lang('Manage Discharge') }}</h5>
    <button class="btn btn-secondary" id="toggleFilterBtn">{{ lang('Filter') }} <i id="filterIcon" class="ms-1 fa-solid fa-angle-down"></i></button>
  </div>
  <div class="card-body px-0">
    <div class="d-none bg-light p-3 rounded mt-auto mx-3" id="filterDischargeArea">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Employee Classification') }}</label>
          <select class="form-select" id="employeeClassification"></select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Discharge Category') }}</label>
          <select class="form-select" id="dischargeCategory"></select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Position') }}</label>
          <select class="form-select" id="position"></select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Functional Position') }}</label>
          <select class="form-select" id="functionalPosition"></select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Employee Classification Details') }}</label>
          <select class="form-select" id="employeeClassificationDetails"></select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Date') }}</label>
          <input type="date" class="form-control" id="dischargeDate">
        </div>
      </div>
    </div>
    <div class="card-datatable table-responsive pt-0">
      <table class="datatables-basic table table-bordered" id="dischargeTable">
        <thead class="table-maritime">
        </thead>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="employeeDischargeModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Employee Discharge Form') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="employeeDischargeForm" enctype="multipart/form-data">
          @csrf
          <input type="text" name="docsubtypemappingid" id="docSubtypeMappingId" hidden>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Fullname') }}</label>
                  <input type="text" class="form-control" id="dischargeFullname" readonly>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Position') }}</label>
                  <input type="text" class="form-control" id="dischargePosition" readonly>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('NRP') }}</label>
                  <input type="text" class="form-control" id="dischargeNrp" readonly>
                  <input type="text" name="employeeidentitynumber" id="employeeIdentityNumber" hidden>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Functional Position') }}</label>
                  <input type="text" class="form-control" id="dischargeFunctionalPosition" readonly>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date of Birth') }}</label>
                  <input type="text" class="form-control" id="dischargeDateOfBirth" readonly>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Start Date') }}</label>
                  <input type="text" class="form-control" id="dischargeStartDate" readonly>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Work Duration') }}</label>
                  <input type="text" class="form-control" id="dischargeWorkDuration" readonly>
                </div>
              </div>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Discharge Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="employeedischargetypeid" id="dischargeType"></select>
              <input type="text" id="dischargeTypeName" hidden>
            </div>
            <div class="row">
              <div class="col-md-6" id="retirementDateContainer" style="display: none;">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Retirement Date') }}</label>
                  <input type="text" class="form-control" id="dischargeRetirementDate" name="retirementdate" readonly>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Work End Date') }} <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="dischargeWorkEndDate" name="workenddate">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="number" id="dischargeEvidenceNumber">
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="name" id="dischargeEvidenceTitle">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="start_date" id="dischargeEvidenceDate">
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <input type="file" class="form-control" name="url" id="dischargeEvidence">
                </div>
              </div>
              <div class="col-md-12">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Description') }} <span class="text-danger">*</span></label>
                  <textarea type="text" class="form-control" name="description" id="dischargeDescription"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-sm btn-success" id="btnDischargeSave">{{ lang('Save') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>

@endsection

<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
