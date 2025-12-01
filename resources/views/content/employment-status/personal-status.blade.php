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

    function initEmployeePage(){
      showLoading();

      Promise.allSettled([
        fetchEmployee(),
        fetchEducationHistory(),
        fetchEmploymentStatusHistory(),
        fetchEmploymentStatusHistories(),
        fetchEmploymentFunctionHistories(),
        fetchEmploymentRankFunctionHistories(),
        fetchEmploymentFunctionalHistories()
      ]).then(results => {
        if (results[0].status === 'fulfilled') {
          renderEmployeeProfile(results[0].value.Data[0]);
        } else {
          console.warn('Lecturer gagal diambil:', results[0].reason);
        }

        if (results[1].status === 'fulfilled') {
          $('.employee-education').text(
            results[1].value.Data[0] ? `${results[1].value.Data[0].education_categories}` : '-'
          );
        } else {
          console.warn('Education history gagal diambil:', results[1].reason);
        }

        // Initialize DataTables here using results[3], results[4], results[5], results[6]
        if (results[3].status === 'fulfilled') {
          console.log('data status history: ',results[3].value.data);
        } else {
          console.warn('Employment status histories gagal diambil:', results[3].reason);
        }
        if (results[4].status === 'fulfilled') {
          console.log('data function histories: ',results[4].value.data);
        } else {
          console.warn('Employment status histories gagal diambil:', results[4].reason);
        }
        if (results[5].status === 'fulfilled') {
          console.log('data rank function histories: ',results[5].value.data);
        } else {
          console.warn('Employment status histories gagal diambil:', results[5].reason);
        }
        if (results[6].status === 'fulfilled') {
          console.log('data functional histories: ',results[6].value.data);
        } else {
          console.warn('Employment status histories gagal diambil:', results[6].reason);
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

      $('.cv-link').attr('href', '/employee-data/cv-employee/' + p.identity_card_number);
      $('.edit-link').attr('href', '/data-pegawai/edit/' + p.identity_card_number);
    }

    initEmployeePage();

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
        <li class="nav-item d-none">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#functional-position">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#academic-position">{{ lang('Academic Position') }}</button>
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

{{-- classifications modal --}}
{{-- <div class="modal fade" id="classificationModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Employee Classification') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="classificationName" readonly>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Status').' '.lang('Employee') }}</label>
                <select class="form-select" id="employeeClassificationStatus" disabled></select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Employee').' '.lang('Classification').' '.lang('Detail') }}</label>
                <select class="form-select" id="employeeClassificationDetails" disabled></select>
              </div>
              <div class="mb-2">
                <label class="form-label"></label>{{ lang('Work Start Date') }}</label>
                <input class="form-control" type="date" id="classificationStartDate" readonly>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }}</label>
                <input class="form-control" type="number" id="classificationNrp" readonly>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label servant-nip">NIP PNS</label>
                <input class="form-control" type="number" id="classificationServantNip" readonly>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NIDN/NIDK/NITK') }}</label>
                <input class="form-control" type="number" id="classificationNidnK" disabled>
              </div>
            </div>
          </div>
          <div class="row d-none" id="approval-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" id="classificationApprovalStatus" disabled>
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" id="classificationActiveStatus" disabled>
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="text-center mt-2">
            <a class="btn d-none" id="classificationDocument" href="" data-fancybox><i class="text-danger fa-2x fa-solid fa-file-pdf"></i></a>
          </div>
          <div class="d-none" id="approval-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveStatus"></p>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
  </div>
</div> --}}

{{-- functional modal --}}
{{-- <div class="modal fade" id="classificationModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-classification"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="classificationName" readonly>
                <input type="hidden" id="employeeIdentity">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Status').' '.lang('Employee') }}</label>
                <select class="form-select" name="employmentcategoryid" id="employeeClassificationStatus"></select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Employee').' '.lang('Classification').' '.lang('Detail') }}</label>
                <select class="form-select" name="employmentstatusid" id="employeeClassificationDetails"></select>
              </div>
              <div class="mb-2">
                <label class="form-label"></label>{{ lang('Work Start Date') }}</label>
                <input class="form-control" type="date" id="classificationStartDate" name="start_date">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }}</label>
                <input class="form-control" type="number" name="employeeidentifynumber" id="classificationNrp" readonly pattern="\d*" maxlength="14">
                <small class="feedback-nrp"></small>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label servant-nip">NIP PNS</label>
                <input class="form-control" type="number" id="classificationServantNip" name="civilservantnumber">
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NIDN/NIDK/NITK') }}</label>
                <input class="form-control" type="number" name="instidentitynumber" id="classificationNidnK">
              </div>
            </div>
          </div>
          <div class="row d-none" id="approval-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" name="approvalstatus" id="classificationApprovalStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" name="active_status" id="classificationActiveStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="text-center mt-2">
            <a class="btn d-none" id="classificationDocument" href="" data-fancybox><i class="text-danger fa-2x fa-solid fa-file-pdf"></i></a>
          </div>
          <div class="mb-3 text-end">
            <button class="btn btn-sm btn-primary" id="btnCollapseClassification" type="button" data-bs-toggle="collapse" data-bs-target="#collapseClassification" aria-expanded="false" aria-controls="collapseClassification">
              {{ lang('Upload File Area') }}
            </button>
          </div>
          <div class="collapse" id="collapseClassification">
            <div class="p-3 mb-3 border">
              <input type="hidden" name="docid" id="classificationDocumentId">
              <div class="row" id="evidanceForm">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Title') }}</label>
                    <input class="form-control" type="text" name="name" id="classificationEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Number') }}</label>
                    <input class="form-control" type="text" name="number" id="classificationEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Type') }}</label>
                    <select class="form-select" name="docsubtypemappingid" id="classificationEvidanceType"></select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Date') }}</label>
                    <input class="form-control" type="date" name="start_date" id="classificationEvidanceDate">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence') }}</label>
                    <input class="form-control" type="file" name="url" id="classificationEvidanceFile">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Description') }}</label>
                    <textarea class="form-control" name="desc" id="classificationEvidanceDesc"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="d-none" id="approval-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveStatus"></p>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
  </div>
</div> --}}


{{-- inpassing atau rank --}}
{{-- <div class="modal fade" id="inpassingModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-inpassing"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formInpassingEmployee" method="post">
        @csrf
        <input type="hidden" name="employmentrankfunctionhistoryid" id="employmentRankFunctionHistoryId">
        <input type="hidden" id="endpointInpassingHistory">
        <input type="hidden" id="endpointDocumentInpassingHistory">
        <input type="hidden" id="endpointEmployeeInpassingDocument">
        <input type="hidden" id="methodInpassingHistory">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="inpassingName" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }}</label>
                <input class="form-control" type="text" name="employeeidentifynumber" id="inpassingNrp" readonly>
                <input type="hidden" name="employeeidentitynumber" id="inpassingIdentity">
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Rank') }}</label>
            <select class="form-select" name="employmentrankid" id="inpassingRank"></select>
          </div>
          <div class="text-center mt-2">
            <a class="btn d-none" id="inpassingDocument" href="" data-fancybox><i class="text-danger fa-2x fa-solid fa-file-pdf"></i></a>
          </div>
          <div class="mb-2 d-flex justify-content-between">
            <label class="form-label">{{ lang('Evidence Upload') }}</label>
            <a class="btn" href="" id="inpassingDocument" data-fancybox></a>
            <button class="btn btn-success btn-sm" id="btnCollapseInpassing" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInpassing" aria-expanded="false" aria-controls="collapseInpassing">add file</button>
          </div>
          <div class="collapse" id="collapseInpassing">
            <div class="p-3 mb-3 border">
              <input type="hidden" name="docid" id="inpassingDocumentId">
              <div class="row" id="evidanceForm">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Title') }}</label>
                    <input class="form-control" type="text" name="name" id="inpassingEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Number') }}</label>
                    <input class="form-control" type="text" name="number" id="inpassingEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Type') }}</label>
                    <select class="form-select" name="docsubtypemappingid" id="inpassingEvidanceType"></select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Date') }}</label>
                    <input class="form-control" type="date" name="start_date" id="inpassingEvidanceDate">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence') }}</label>
                    <input class="form-control" type="file" name="url" id="inpassingEvidanceFile">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Description') }}</label>
                    <textarea class="form-control" name="desc" id="inpassingEvidanceDesc"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('Start Date') }}</label>
              <input class="form-control" type="date" name="startdate" id="inpassingStartDate">
            </div>
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('End Date') }}</label>
              <input class="form-control" type="date" name="enddate" id="inpassingEndDate" readonly>
            </div>
          </div>
          <div class="row d-none" id="approval-inpassing-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" name="approvalstatus" id="inpassingApprovalStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" name="active_status" id="inpassingActiveStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="d-none" id="approval-inpassing-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveInpassingDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveInpassingNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveInpassingStatus"></p>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
            <button class="btn btn-sm" id="btn-submit-inpassing" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div> --}}


@endsection

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
