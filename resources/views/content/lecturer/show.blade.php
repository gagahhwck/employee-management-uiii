@extends('layouts.layoutMaster')
@section('title', lang('Lecturer Status'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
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

  .stepper-wrapper {
  display: flex;
  align-items: center;
  justify-content: center;
}

.stepper-item {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #adb5bd;
  font-weight: 500;
}

.stepper-item.active {
  color: #003B5C;
}

.step-counter {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: #dee2e6;
  color: #495057;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
}

.stepper-item.active .step-counter {
  background: #003B5C;
  color: #fff;
}

.stepper-arrow {
  margin: 0 15px;
  color: #adb5bd;
}

</style>
@endsection

@section('page-script')
@include('content.lecturer.scripts-show')
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('lecturer-data') }}">{{ lang('Lecturer Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Lecturer Status') }}</li>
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
    </div>
    <hr>
    <div class="d-flex justify-content-between px-5 py">
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
        <i class="fa-solid fa-cake-candles fa-2xl"></i>
        <p class="fs-normal my-2 employee-age"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Last Education') }}">
        <i class="fa-solid fa-user-graduate fa-2xl"></i>
        <p class="fs-normal my-2 employee-education"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Academic Position') }}">
        <i class="fa-solid fa-handshake fa-2xl"></i>
        <p class="fs-normal my-2 academic-position"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Inpassing') }}">
        <i class="fa-solid fa-ranking-star fa-2xl"></i>
        <p class="fs-normal my-2 inpassing"></p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Lecturer Card') }}">
        <i class="fa-solid fa-id-card fa-2xl"></i>
        <p class="fs-normal my-2 lecturer-card"></p>
      </div>
    </div>
    <hr class="border-bottom border-1">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#employee-classification-details">{{ lang('Employee Classification Details') }}</button>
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
          <div class="text-end">
            <button class="btn btn-maritime" id="addClassificationData"><i class="fas fa-plus"></i></button>
          </div>
          <table class="table table-bordered" id="classificationTable">
            <thead class="table-maritime"></thead>
          </table>
        </div>
        <div class="tab-pane fade" id="academic-position" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-maritime" id="addAcademicData"><i class="fas fa-plus"></i></button>
          </div>
          <table class="table table-bordered" id="academicTable">
            <thead class="table-maritime"></thead>
          </table>
        </div>
        <div class="tab-pane fade" id="inpassing-promotion" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-maritime" id="addInpassingData"><i class="fas fa-plus"></i></button>
          </div>
          <table class="table table-bordered" id="inpassingTable">
            <thead class="table-maritime"></thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="classificationModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="title-classification">{{ lang('Add Employee Classification Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="stepper">
          <div class="stepper-wrapper mb-3">
            <div class="stepper-item active" data-step="1">
              <div class="step-counter">1</div>
              <div class="step-name">{{ lang('Classification') }}</div>
            </div>
            <div class="stepper-arrow">
              <i class="fas fa-chevron-right"></i>
            </div>
            <div class="stepper-item" data-step="2">
              <div class="step-counter">2</div>
              <div class="step-name">{{ lang('Evidence') }}</div>
            </div>
          </div>

          <!-- STEP 1 -->
          <div class="step step-1">
            <form class="form-classification-1">
              @csrf
              <input type="text" name="employeeidentitynumber" class="employeeidentityNumber">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input type="text" class="form-control employeeName" disabled>
              </div>
              <div class="mb-2">
                <label class="form-label">
                  {{ lang('Employee Classification Details') }}
                  <span class="text-danger">*</span>
                </label>
                <select class="form-select" name="employmentstatusid" id="selectClassificationDetails"></select>
              </div>
              <div class="mb-2">
                <label class="form-label">
                  {{ lang('Employee Status') }}
                  <span class="text-danger">*</span>
                </label>
                <select class="form-select" name="employmentcategoryid" id="selectEmployeeStatus"></select>
              </div>
              <div class="row">
                <div class="col-md-4 mb-2">
                  <label class="form-label">{{ lang('NRP') }}</label>
                  <input type="text" class="form-control employeeNRP" name="employeeidentifynumber" readonly>
                </div>
                <div class="col-md-4 mb-2">
                  <label class="form-label">{{ lang('Civil Servant NIP') }}</label>
                  <input type="text" class="form-control" name="civilservantnumber" placeholder="{{ lang('Enter Civil Servant NIP') }}">
                </div>
                <div class="col-md-4 mb-2">
                  <label class="form-label">{{ lang('NITK') }}</label>
                  <input type="text" class="form-control" name="instidentitynumber" placeholder="{{ lang('Enter NITK') }}">
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Work Start Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="startdate" id="workStartDate">
              </div>
            </form>
          </div>
          <!-- STEP 2 -->
          <div class="step step-2 d-none">
            <form class="form-classification-2" enctype="multipart/form-data">
              @csrf
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Title') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" placeholder="{{ lang('Enter Title') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Number') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="number" placeholder="{{ lang('Enter Number') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Type') }}<span class="text-danger">*</span></label>
                <select class="form-select" name="docsubtypemappingid" id="selectEvidenceClassificationType"></select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="start_date" id="evidenceDate">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Description') }}</label>
                <textarea class="form-control" name="description" rows="3" placeholder="{{ lang('Enter Description') }}"></textarea>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Upload') }}</label>
                <input type="file" class="form-control" name="url" accept=".pdf,.doc,.docx">
              </div>
            </form>
          </div>
          <div class="d-flex justify-content-between mt-3">
            <button type="button" class="btn btn-secondary btn-prev d-none">{{ lang('Back') }}
            </button>
            <button type="button" class="btn btn-maritime btn-next" id="nextClassification">{{ lang('Next') }}
            </button>
            <button type="button" class="btn btn-success btn-submit d-none" id="submitEvidenceClassification">{{ lang('Submit') }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="academicModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="title-academic">{{ lang('Add Academic Position') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="stepper">
          <div class="stepper-wrapper mb-3">
            <div class="stepper-item active" data-step="1">
              <div class="step-counter">1</div>
              <div class="step-name">{{ lang('Academic Position') }}</div>
            </div>
            <div class="stepper-arrow">
              <i class="fas fa-chevron-right"></i>
            </div>
            <div class="stepper-item" data-step="2">
              <div class="step-counter">2</div>
              <div class="step-name">{{ lang('Evidence') }}</div>
            </div>
          </div>

          <!-- STEP 1 -->
          <div class="step step-1">
            <form class="form-academic-1">
              @csrf
              <input type="text" name="employeeidentitynumber" class="employeeidentityNumber">
              <div class="row">
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('Name') }}</label>
                  <input type="text" class="form-control employeeName" disabled>
                </div>
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('NRP') }}</label>
                  <input type="text" class="form-control employeeNRP" name="employeeidentifynumber" disabled>
                </div>
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('Lecturer Academic Position') }}</label>
                  <select class="form-select" name="" id="selectAcademicPosition"></select>
                </div>
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('Work Start Date') }}</label>
                  <input type="date" class="form-control" name="startdate" id="academicPositionStartDate">
                </div>
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('Work End Date') }}</label>
                  <input type="date" class="form-control" name="workenddate" id="academicPositionEndDate">
                </div>
              </div>
            </form>
          </div>
          <!-- STEP 2 -->
          <div class="step step-2 d-none">
            <form class="form-academic-2" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="employmentstatushistoryid" id="employmentStatusHistoryId">
              <input type="hidden" name="employeeidentitynumber" id="identityNumberClassification2">
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Title') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" placeholder="{{ lang('Enter Title') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Number') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="number" placeholder="{{ lang('Enter Number') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Type') }}<span class="text-danger">*</span></label>
                <select class="form-select" name="docsubtypemappingid" id="selectEvidenceClassificationType"></select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="start_date" id="evidenceDate">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Description') }}</label>
                <textarea class="form-control" name="description" rows="3" placeholder="{{ lang('Enter Description') }}"></textarea>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Upload') }}</label>
                <input type="file" class="form-control" name="url" accept=".pdf,.doc,.docx">
              </div>
            </form>
          </div>
          <div class="d-flex justify-content-between mt-3">
            <button type="button" class="btn btn-secondary btn-prev d-none">{{ lang('Back') }}
            </button>
            <button type="button" class="btn btn-maritime btn-next" id="nextClassification">{{ lang('Next') }}
            </button>
            <button type="button" class="btn btn-success btn-submit d-none" id="submitEvidenceClassification">{{ lang('Submit') }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="inpassingModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="title-inpassing">{{ lang('Add Academic Position') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="stepper">
          <div class="stepper-wrapper mb-3">
            <div class="stepper-item active" data-step="1">
              <div class="step-counter">1</div>
              <div class="step-name">{{ lang('Academic Position') }}</div>
            </div>
            <div class="stepper-arrow">
              <i class="fas fa-chevron-right"></i>
            </div>
            <div class="stepper-item" data-step="2">
              <div class="step-counter">2</div>
              <div class="step-name">{{ lang('Evidence') }}</div>
            </div>
          </div>

          <!-- STEP 1 -->
          <div class="step step-1">
            <form class="form-inpassing-1">
              @csrf
              <div class="row">
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('Name') }}</label>
                  <input type="text" class="form-control employeeName" disabled>
                </div>
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('NRP') }}</label>
                  <input type="text" class="form-control employeeNRP" name="employeeidentifynumber" disabled>
                </div>
                <div class="mb-2 col-md-12">
                  <label class="form-label">{{ lang('Lecturer Rank') }}</label>
                  <select class="form-select" name="" id="selectLecturerRank"></select>
                </div>
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('Work Start Date') }}</label>
                  <input type="date" class="form-control" name="startdate" id="academicPositionStartDate">
                </div>
                <div class="mb-2 col-md-6">
                  <label class="form-label">{{ lang('Work End Date') }}</label>
                  <input type="date" class="form-control" name="workenddate" id="academicPositionEndDate">
                </div>
              </div>
            </form>
          </div>
          <!-- STEP 2 -->
          <div class="step step-2 d-none">
            <form class="form-academic-2" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="employmentstatushistoryid" id="employmentStatusHistoryId">
              <input type="hidden" name="employeeidentitynumber" id="identityNumberClassification2">
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Title') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" placeholder="{{ lang('Enter Title') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Number') }}<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="number" placeholder="{{ lang('Enter Number') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Type') }}<span class="text-danger">*</span></label>
                <select class="form-select" name="docsubtypemappingid" id="selectEvidenceClassificationType"></select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Date') }}<span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="start_date" id="evidenceDate">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Description') }}</label>
                <textarea class="form-control" name="description" rows="3" placeholder="{{ lang('Enter Description') }}"></textarea>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Evidence Upload') }}</label>
                <input type="file" class="form-control" name="url" accept=".pdf,.doc,.docx">
              </div>
            </form>
          </div>
          <div class="d-flex justify-content-between mt-3">
            <button type="button" class="btn btn-secondary btn-prev d-none">{{ lang('Back') }}
            </button>
            <button type="button" class="btn btn-maritime btn-next" id="nextClassification">{{ lang('Next') }}
            </button>
            <button type="button" class="btn btn-success btn-submit d-none" id="submitEvidenceClassification">{{ lang('Submit') }}
            </button>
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
