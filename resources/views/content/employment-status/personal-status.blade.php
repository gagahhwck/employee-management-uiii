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
@include('content.employment-status.script')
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
      <li class="breadcrumb-item">
        <a href="javascript:void(0);">{{ lang('Manage Employee Status') }}</a>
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
        {{-- <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#functional-position">{{ lang('Functional Position') }}</button>
        </li> --}}
        <li class="nav-item {{ $personal->employment_type_id == 2 || $personal->employment_type_id == null ? 'd-none' : '' }}">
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

<!-- CLASSIFICATION MODALS -->
<div class="modal fade" id="employeeStatusModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Add Employee Classification Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formEmployeeStatus">
          @csrf
          <input type="hidden" name="employmentstatushistoryid" id="employmentStatusHistoryId">
          <input type="hidden" name="employeeidentitynumber" id="employeeIdentityNumber">
          <input type="hidden" name="docid" id="docStatusId">
          <input type="hidden" id="formModeStatus">
          <div class="card">
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label">{{ lang('Name') }}</label>
                <input type="text" class="form-control" name="employeename" id="employeeName" readonly>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Employee Classification Details') }} <span class="text-danger">*</span></label>
                <select name="employmentstatusid" id="employeeClassification" class="form-select"></select>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Employee Status') }} <span class="text-danger">*</span></label>
                <select name="employmentcategoryid" id="employeeStatus" class="form-select"></select>
              </div>
              <div class="d-flex row mb-3">
                <div class="col-md-4">
                  <label class="form-label">{{ lang('NRP') }}<span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="employeeidentifynumber" id="employeeIdentifyNumber"/>
                  <small class="nrp-availablity"></small>
                </div>
                <div class="col-md-4">
                  <label class="form-label civil-servant-nip">{{ lang('Civil Servant NIP') }}</label>
                  <input type="text" class="form-control" name="civilservantnumber" id="employeeCivilServantNIP"/>
                </div>
                <div class="col-md-4">
                  <label class="form-label">{{ lang('NITK') }}</label>
                  <input type="text" class="form-control" name="instidentitynumber" id="employeeNITK"/>
                </div>
              </div>
              <div class="border border-dark border-width-2 rounded-3 p-2 mb-3">
                <h5 class="mb-1">{{ lang('Evidence Area') }}</h5>
                <div class="d-flex row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Evidence Title') }}<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" id="evidenceTitle" oninput="this.value = this.value.toUpperCase()"/>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Evidence Number') }}<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="letternumber" id="evidenceNumber" oninput="this.value = this.value.toUpperCase()"/>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Evidence Type') }}<span class="text-danger">*</span></label>
                    <select name="docsubtypemappingid" id="evidenceType" class="form-select"></select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Evidence Date') }}<span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="startdate" id="evidenceDate" />
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Evidence Description') }}<span class="text-danger">*</span></label>
                    <textarea class="form-control" name="desc" id="evidenceDescription" oninput="this.value = this.value.toUpperCase()"></textarea>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ lang('Upload Evidence') }}<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input type="file" class="form-control" name="url" id="evidenceUpload" accept=".pdf, .doc, .docx"/>
                      <a id="evidenceFile" class="btn btn-outline-secondary d-none" data-fancybox><i class="fa-solid fa-file"></i></a>
                    </div>
                    <small class="text-muted">{{ lang('Supported file types: .pdf, .doc, .docx Max: 2MB') }}</small>
                  </div>
                </div>
              </div>
              <div class="d-flex row mb-3">
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="startdate" id="startDateStatus"/>
                </div>
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Work End Date') }}</label>
                  <input type="date" class="form-control" name="enddate" id="endDateStatus" readonly/>
                </div>
              </div>
              {{-- <div class="approval-area d-flex row mb-4">
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Approval Status') }}</label>
                  <select class="form-select" name="" id="statusApproval">
                    <option value="">{{ lang('Select') }}</option>
                    <option value="1">{{ lang('Approved') }}</option>
                    <option value="0">{{ lang('Reject') }}</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Active Status') }}</label>
                  <select class="form-select" name="activestatus" id="statusActive">
                    <option value="">{{ lang('Select') }}</option>
                    <option value="1">{{ lang('Active') }}</option>
                    <option value="0">{{ lang('Not Active') }}</option>
                  </select>
                </div>
              </div> --}}
              <div class="approval-information d-none">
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
            <div class="card-footer text-center">
              <button type="submit" class="btn btn-success btn-sm">{{ lang('Save') }}</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- RANK MODALS -->
<div class="modal fade" id="employeeRankModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Add Employee Rank') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formEmployeeRank">
          @csrf
          <input type="hidden" id="formModeStatusRank">
          <input type="hidden" name="employmentrankfunctionhistoryid" id="employmentRankFunctionHistoryId">
          <div class="card">
            <div class="card-body">
              <div class="d-flex row mb-3">
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Name') }}</label>
                  <input type="text" class="form-control" id="employeeNameRank" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="employeeidentitynumber" id="employeeIdentityNumberRank" readonly/>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Rank') }} <span class="text-danger">*</span></label>
                <select name="employmentrankid" id="employeeRank" class="form-select"></select>
              </div>
              <div class="d-flex row mb-3">
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="startdate" id="startDateRank"/>
                </div>
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Work End Date') }}</label>
                  <input type="date" class="form-control" name="enddate" id="endDateRank" readonly/>
                </div>
              </div>
              {{-- <div class="approval-area d-flex row mb-4">
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Approval Status') }}</label>
                  <select class="form-select" id="statusApprovalRank">
                    <option value="">{{ lang('Select') }}</option>
                    <option value="1">{{ lang('Approved') }}</option>
                    <option value="0">{{ lang('Reject') }}</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Active Status') }}</label>
                  <select class="form-select" name="activestatus" id="statusActiveRank">
                    <option value="">{{ lang('Select') }}</option>
                    <option value="1">{{ lang('Active') }}</option>
                    <option value="0">{{ lang('Not Active') }}</option>
                  </select>
                </div>
              </div> --}}
              <div class="approval-information d-none">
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
            <div class="card-footer text-center">
              <button type="submit" class="btn btn-success btn-sm">{{ lang('Save') }}</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- FUNCTIONAL MODALS -->
<div class="modal fade" id="employeeFunctionalModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Add Employee Functional') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formEmployeeFunctional">
          @csrf
          <input type="hidden" id="formModeStatusFunctional">
          <input type="hidden" name="employmentfunctionalhistoryid" id="employmentFunctionalHistoryId">
          <div class="card">
            <div class="card-body">
              <div class="d-flex row mb-3">
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Name') }}</label>
                  <input type="text" class="form-control" id="employeeNameFunctional" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="employeeidentitynumber" id="employeeIdentityNumberFunctional" readonly/>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
                <select name="employmentfunctionalid" id="employeeFunctional" class="form-select"></select>
              </div>
              <div class="d-flex row mb-3">
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="startdate" id="startDateFunctional"/>
                </div>
                <div class="col-md-6">
                  <label class="form-label">{{ lang('Work End Date') }}</label>
                  <input type="date" class="form-control" name="enddate" id="endDateFunctional" readonly/>
                </div>
              </div>
              <div class="approval-information d-none">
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
            <div class="card-footer text-center">
              <button type="submit" class="btn btn-success btn-sm">{{ lang('Save') }}</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="employeeAcademicModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title step-title">{{ lang('Add Academic Position') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formEmployeeAcademic">
          @csrf
          <input type="hidden" id="formModeAcademic">
          <input type="hidden" name="employmentfunctionhistoryid" id="employmentFunctionHistoryId">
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
                  <select class="form-select" name="employmentfunctionid" id="employeeAcademicPosition"></select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="startdate" id="startDateAcademicPosition"/>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">{{ lang('Work End Date') }}</label>
                  <input type="date" class="form-control" name="enddate" id="endDateAcademicPosition" readonly/>
                </div>
              </div>
              <div class="approval-academic-area d-none d-flex row mb-4">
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
              <div class="approval-academic-information d-none">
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
              <button type="submit" class="btn btn-success btn-sm">{{ lang('Save') }}</button>
            </div>
          </div>
        </form>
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
