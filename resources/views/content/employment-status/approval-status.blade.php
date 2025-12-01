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
    let sotk_id = @json($sotk_id ?? null);
    let dt_approval;
    let filters = {
      workLocationId: '',
    };
    const monthsID = [
      'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $('#workLocationId').on('change', function(){
      filters.workLocationId = $(this).val();
      loadApproval();
    });


    $('#workLocationId').select2(data_select2({
        placeholder: 'Select Units',
        url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/' + sotk_id + '/0/0/1',
        callback: (response) => response.data.map(function(item) {
            return {
                id: item.worklocationid,
                text: item.name,
            }
        })
    }));

    function loadApproval(){
      showLoading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/83f1e5494e364caf5587a2a6068bbc03/0/' + (filters.workLocationId || '0'),
        type: 'GET',
        dataType: 'json',
        success: function(response){
          hideLoading();
          const approvalData = response.data;
          console.log(approvalData);

          if (!dt_approval) {
            dt_approval = $('#approvalTable').DataTable({
              data: approvalData,
              columns: [
                {
                  title: '{{ lang("No") }}',
                  data: null,
                  render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                  }
                },
                {
                  title: '{{ lang("NRP") }}',
                  data: 'employeeidentifynumber',
                },
                {
                  title: '{{ lang("Identity Card") }}',
                  data: 'employeeidentitynumber',
                },
                {
                  title: '{{ lang("Employee") }}',
                  data: 'fullname',
                },
                {
                  title: '{{ lang("Academic Position") }}',
                  data: 'employmentfunctionname',
                },
                {
                  title: '{{ lang("Employee Classification Details") }}',
                  data: 'employmentstatusname',
                },
                {
                  data: null,
                  title: '{{ lang("Update Date") }}',
                  render: function (data, type, row) {
                    if (!row.createdat) return '-';

                    // Ubah ke format ISO supaya aman
                    const iso = row.createdat.replace(' ', 'T');
                    const date = new Date(iso);

                    if (isNaN(date)) return '-';

                    const day = String(date.getDate()).padStart(2, '0');
                    const month = monthsID[date.getMonth()];
                    const year = date.getFullYear();

                    const hours = String(date.getHours()).padStart(2, '0');
                    const minutes = String(date.getMinutes()).padStart(2, '0');
                    const seconds = String(date.getSeconds()).padStart(2, '0');

                    return `${day} ${month} ${year} ${hours}:${minutes}:${seconds}`;
                  }
                },
                {
                  data: null,
                  title: '{{ lang("Action") }}',
                  render: function (data, type, row) {
                    const functionalJSON = encodeURIComponent(JSON.stringify(row));
                    return `
                      <button type="button" class="btn btn-functional"
                              data-functional="${functionalJSON}">
                        <i class="text-warning fa-solid fa-pen-to-square"></i>
                      </button>
                    `;
                  }
                }
              ],
              responsive: true,
              processing: true,
          });

          $(document).on('click', '.btn-functional', function(){
            const encoded = $(this).attr('data-functional');
            const functionalData = JSON.parse(decodeURIComponent(encoded));
            const statusStartDate = toDateInputFormat(functionalData.startdate);
            const statusEndDate = toDateInputFormat(functionalData.enddate);
            console.log(functionalData);
            $('#formModeAcademic').val('edit');
            $('#employmentFunctionHistoryId').val(functionalData.id);
            $('#employeeNameAcademic').val(functionalData.fullname);
            $('#employeeAcademicPositionName').val(functionalData.employmentfunctionname);
            $('#employeeAcademicPosition').val(functionalData.employmentfunctionid);
            $('#employeeIdentityNumberAcademic').val(functionalData.employeeidentifynumber);
            $('#employeeIdentityNumberAcademicHidden').val(functionalData.employeeidentitynumber);
            $('#startDateAcademicPosition').val(statusStartDate);
            $('#endDateAcademicPosition').val(statusEndDate);
            $('#statusApprovalAcademic').val(functionalData.approvalstatus);
            $('#statusActiveAcademic').val(functionalData.activestatus);
            $('#statusApproveDateAcademic').text(functionalData.approveddate || '-');
            $('#statusApprovalByAcademic').text(functionalData.approvedby || '-');
            $('#statusNotesAcademic').text(functionalData.approvalnotes || '-');
            $('#employeeAcademicModal').modal('show');
          });
          } else {
            dt_approval.clear().rows.add(approvalData).draw();
          }
        },
        error: function(){
          hideLoading();
        }
      })
    }
    loadApproval();

    $('#formEmployeeAcademic').on('submit', function (e) {
      e.preventDefault();

      $('#employeeAcademicModal').modal('hide');
      showLoading();
      updateEmploymentAcademic();
    });
  });
  async function updateEmploymentAcademic() {
    try {
      const employeeFunctionHistoryId = $('#employmentFunctionHistoryId').val();
      const empIdentify = $('#employeeIdentityNumberAcademicHidden').val();
      const activeStatus = $('#statusActiveAcademic').val();
      const approvalStatus = $('#statusApprovalAcademic').val();
      // 1️⃣ Cek status aktif sebelumnya
      const checkAcademicPosition = await $.get("{{ config('api.ema') }}" +  '/97e741e5c02ee4098ed4cf5c5cabbd01/' + empIdentify + '/0/1'); //GetEmploymentFunctionHistory
      if (checkAcademicPosition.data && checkAcademicPosition.data.length > 0) {
        const currentAcademicPosition = checkAcademicPosition.data[0];
        hideLoading();
        Swal.fire({
          title: 'Are you sure?',
          text: `There is an active academic position (${currentAcademicPosition.employmentfunctionname}). Updating this will deactivate the previous position.`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, proceed!',
          cancelButtonText: 'No, cancel!'
        }).then(async (result) => {
          if (result.isConfirmed) {
            // 2️⃣ Nonaktifkan status aktif sebelumnya
            const nonactiveCurrent = await $.post("{{ config('api.ema') }}" + '/a4244dfbf43b04a5558f50d561a6792d', { // UpdateEmploymentFunctionHistoryNonActive
              employmentfunctionhistoryid: currentAcademicPosition.employmentfunctionhistoryid,
              activestatus: 0,
              enddate: new Date().toISOString().split('T')[0]
            });

            // 3️⃣ Update data academic position yang dipilih
            await $.post("{{ config('api.ema') }}" + '/aa33ab4b1cf41ccf5a366b33026e8536', {  // UpdateEmploymentRankFunctionHistoryApproval
              employmentrankfunctionhistoryid: employeeFunctionHistoryId,
              approvalstatus: approvalStatus,
              activestatus: activeStatus,
              approvaldate: new Date().toISOString().split('T')[0],
              approvalcomment: approvalStatus == '1' ? 'APPROVED' : 'REJECTED',
            });
          }
          toastr.success('{{ lang("Employment academic position updated successfully") }}');
          location.reload();
        });
      } else {
        // Langsung update tanpa konfirmasi
        await $.post("{{ config('api.ema') }}" + '/aa33ab4b1cf41ccf5a366b33026e8536', {  // UpdateEmploymentRankFunctionHistoryApproval
          employmentrankfunctionhistoryid: employeeFunctionHistoryId,
          approvalstatus: approvalStatus,
          activestatus: activeStatus,
          approvaldate: new Date().toISOString().split('T')[0],
          approvalcomment: approvalStatus == '1' ? 'APPROVED' : 'REJECTED',
        });

        toastr.success('{{ lang("Employment academic position updated successfully") }}');
        location.reload();
      }
    } catch (error) {
      console.error(error);
      hideLoading();
      $('#employeeAcademicModal').modal('show');
      toastr.error(error.responseJSON?.message || 'Failed to update employment academic position');
    }
  }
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
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-academic-position">{{ lang('Academic Position') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="navs-academic-position" role="tabpanel">
          <div class="d-flex justify-content-between align-items-baseline">
            <div class="mb-3">
              <label for="form-label">{{ lang('Units') }}</label>
              <select class="form-select" name="" id="workLocationId"></select>
            </div>
          </div>
          <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table table-bordered" id="approvalTable">
              <thead class="table-maritime">
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="employeeAcademicModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Approve Academic Position') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formEmployeeAcademic">
          @csrf
          <input type="text" name="employmentfunctionhistoryid" id="employmentFunctionHistoryId">
          <div class="card">
            <div class="card-body">
              <div class="d-flex row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Name') }}</label>
                  <input type="text" class="form-control" id="employeeNameAcademic" readonly>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="employeeIdentityNumberAcademic" readonly/>
                  <input type="hidden" name="employeeidentifynumber" id="employeeIdentityNumberAcademicHidden">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Lecturer Academic Position') }} <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="employeeAcademicPositionName" readonly/>
                  <input type="hidden" name="employmentfunctionid" id="employeeAcademicPosition">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="startdate" id="startDateAcademicPosition" readonly/>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Work End Date') }}</label>
                  <input type="date" class="form-control" name="enddate" id="endDateAcademicPosition"/>
                </div>
              </div>
              <div class="approval-academic-area d-flex row mb-4">
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Approval Status') }}</label>
                  <select class="form-select" id="statusApprovalAcademic">
                    <option value="">{{ lang('Select') }}</option>
                    <option value="1">{{ lang('Approved') }}</option>
                    <option value="0">{{ lang('Reject') }}</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Active Status') }}</label>
                  <select class="form-select" name="activestatus" id="statusActiveAcademic">
                    <option value="">{{ lang('Select') }}</option>
                    <option value="1">{{ lang('Active') }}</option>
                    <option value="0">{{ lang('Not Active') }}</option>
                  </select>
                </div>
              </div>
              <div class="approval-academic-information">
                <div class="border-bottom border-2 mb-2">
                  <h5 class="mb-1">{{ lang('Approval Information') }}</h5>
                </div>
                <div class="d-flex row">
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
            <div class="card-footer text-center">
              <button type="submit" class="btn btn-warning btn-sm">{{ lang('update') }}</button>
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
