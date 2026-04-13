@extends('layouts.layoutMaster')

@section('title', lang('Employee Position Data'))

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
@include('content.employment-position.add-script')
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
    <li class="breadcrumb-item">
      <a href="{{ route('organizational-structure.struktur-organisasi') }}">{{ lang('Manage Employee Positions') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <a class="btn btn-sm btn-secondary" href="{{ route('organizational-structure.struktur-organisasi') }}">{{ lang('Back') }}</a>
    </div>
    <div>
      <a class="btn btn-sm btn-primary disabled" id="employeePositionHistory" href="">{{ lang('View Employee Position History') }}</a>
    </div>
  </div>
  <div class="card-body">
    <div class="card">
      <div class="card-header border-bottom mb-3 pb-3">
        <h5 class="mb-0">{{ lang('Employee Data') }}</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 col-md-12" id="employee-list">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Name') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="employees"></select>
            </div>
          </div>
          <div class="structural-position col-md-6 d-none">
            <div class="mb-3">
              <label class="form-label">{{ lang('Structural Position') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" id="structural-position" readonly>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('NRP') }}</label>
              <input type="text" class="form-control" id="employee-nrp" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }}</label>
              <textarea class="form-control" id="employee-position" readonly></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }}</label>
              <input type="text" class="form-control" id="employee-classification" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <textarea class="form-control" id="employee-work-location" readonly></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card expanded-card-trigger d-none mt-4">
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#homebase">{{ lang('Homebase') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#structure">{{ lang('Structure Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-academic" role="tab" data-bs-toggle="tab" data-bs-target="#functional-academic">{{ lang('Functional Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-employment" role="tab" data-bs-toggle="tab" data-bs-target="#functional">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <!-- FORM SECTION -->
      <div class="tab-content">
        {{-- HOMEBASE --}}
        <div class="tab-pane fade show active" id="homebase" role="tabpanel">
          <form id="formHomebase" method="post">
            @csrf
            <input type="hidden" name="homebasestatus" value="1">
            <input type="hidden" name="activestatus" value="1">
            <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
            <div class="mb-3">
              <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="homebasePositionCategory"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="homebasePosition" name="positionid"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <input class="form-control" id="homebaseWorkLocationName" type="text" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="date" name="startdate" id="homebaseStartdate" value="{{ date('Y-m-d') }}">
            </div>
            <div class="mb-3 d-flex justify-content-between">
              <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#homebaseEvidenceModal" type="button">{{ lang('Add File') }}</button>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
            </div>
          </form>
        </div>
        {{-- STRUCTURE --}}
        <div class="tab-pane fade" id="structure" role="tabpanel">
          <div class="structure-option-1">
            <form id="formStructural" method="post">
              @csrf
              <input type="hidden" name="homebasestatus" value="0">
              <input type="hidden" name="activestatus" value="1">
              <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
              <div class="mb-3">
                <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="structuralPositionCategory"></select>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="structuralPosition" name="positionid"></select>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Work Location') }}</label>
                <input class="form-control" type="text" id="structuralWorkLocationName" disabled>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="startdate" id="structuralStartdate" value="{{ date('Y-m-d') }}">
              </div>
              <div class="mb-3 d-flex justify-content-between">
                <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#structuralEvidenceModal" type="button">{{ lang('Add File') }}</button>
              </div>
              <div class="text-center">
                <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
              </div>
            </form>
          </div>
          <div class="structure-option-2 badge bg-warning text-dark p-3 d-none">
            <h5>{{ lang('Attention') }}</h5>
            <p>{{ lang('This employee does not yet have original position data, please add the original position data first before adding the structural position data.') }}</p>
          </div>
        </div>
        {{-- FUNCTIONAL ACADEMIC--}}
        <div class="tab-pane fade" id="functional-academic" role="tabpanel">
          <form id="formFunctionalAcademic" method="post">
            @csrf
            <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
            <input type="hidden" name="positionid" id="functionalAcPositionId">
            <input type="hidden" name="academicstatus" value="1">
            <input type="hidden" name="activestatus" value="1">
            <div class="mb-3">
              <label class="form-label">{{ lang('Functional Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="functionalCategoryAcademic" name="functionalcategoryid"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="date" name="startdate" id="functionalAcStartDate" value="{{ date('Y-m-d') }}">
            </div>
            <div class="mb-3 d-flex justify-content-between">
              <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#functionalAcEvidanceModal" type="button">add file</button>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
            </div>
          </form>
        </div>
        {{-- FUNCTIONAL --}}
        <div class="tab-pane fade" id="functional" role="tabpanel">
          <form id="formFunctional" method="post">
            @csrf
            <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
            <input type="hidden" name="positionid" id="functionalPositionId">
            <input type="hidden" name="academicstatus" value="0">
            <input type="hidden" name="activestatus" value="1">
            <div class="mb-3">
              <label class="form-label">{{ lang('Functional Type') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="functionalType" name="functionaltypeid"></select>
            </div>
            <div id="functionalSkill" class="d-none">
              <div class="mb-3">
                <label class="form-label">{{ lang('Functional Category') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="functionalCategoryEmployee" name="functionalcategoryid"></select>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="functionalPositionSkill" name="functionalid"></select>
              </div>
            </div>
            <div id="functionalTalent" class="d-none">
              <div class="mb-3">
                <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="functionalPositionTalent" name="functionalid"></select>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="date" name="startdate" id="functionalStartdate" value="{{ date('Y-m-d') }}">
            </div>
            <div class="mb-3 d-flex justify-content-between">
              <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#functionalEvidanceModal" type="button">{{ lang('Add File') }}</button>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
            </div>
          </form>
        </div>
        {{-- DELEGATION --}}
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          <form id="formDelegation" method="post">
            @csrf
            <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
            <div class="mb-3">
              <label class="form-label">{{ lang('Delegation Type') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="delegationPositionType" name="positiontypeid"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="delegationPositionCategory"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="delegationPosition" name="positionid"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <input class="form-control" type="text" id="delegationWorkLocationName" disabled>
            </div>
            <div class="d-inline-flex">
              <div class="mb-3 me-4">
                <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="startdate" id="delegationStartdate">
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('End Date') }}</label>
                <input class="form-control" type="date" name="enddate" id="delegationEnddate">
              </div>
            </div>
            <div class="mb-3 d-flex justify-content-between">
              <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
              <button class="btn btn-sm btn-success" id="evidance-delegation-btn" data-bs-toggle="modal" data-bs-target="#delegationEvidanceModal" type="button">add file</button>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-success" id="btn-add-delegation" type="submit">{{ lang('Save') }}</button>
            </div>
          </form>
        </div>
      </div>
      <!-- END FORM SECTION -->
    </div>
  </div>
</div>

<!-- MODAL SECTION -->

{{-- MODAL HOMEBASE EVIDENCE --}}
<div class="modal fade" id="homebaseEvidenceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Add Homebase Evidence') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formHomebaseEvidence">
          @csrf
          <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="homebaseEvidanceTitle" placeholder="{{ lang('EVIDENCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="homebaseEvidanceNumber" placeholder="{{ lang('EVIDENCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="homebaseEvidenceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="homebaseEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input class="form-control" type="file" name="url" id="homebaseEvidanceFile" accept=".pdf,.docx,.doc, .jpg, .jpeg, .png">
                    <a class="btn btn-primary d-none" href="" id="homebaseEvidence" data-fancybox><i class="fa-solid fa-file"></i></a>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Description') }}</label>
                  <textarea class="form-control" name="desc" id="homebaseEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>

{{-- MODAL STRUCTURAL EVIDENCE --}}
<div class="modal fade" id="structuralEvidenceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-homebase">{{ lang('Add Structural Evidence') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formStructuralEvidence">
          @csrf
          <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="structuralEvidanceTitle" placeholder="{{ lang('EVIDENCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="structuralEvidanceNumber" placeholder="{{ lang('EVIDENCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="structuralEvidanceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="structuralEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input class="form-control" type="file" name="url" id="structuralEvidanceFile" accept=".pdf,.docx,.doc">
                    <a class="btn btn-primary d-none" href="" id="structuralEvidence" data-fancybox><i class="fa-solid fa-file"></i></a>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Description') }}</label>
                  <textarea class="form-control" name="desc" id="structuralEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>


{{-- FUNCTIONAL ACADEMIC EVIDANCE MODAL --}}
<div class="modal fade" id="functionalAcEvidanceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Add Evidance') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formEvidancefunctionalAcademic">
          @csrf
          <div class="modal-body">
            <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="functionalAcEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="functionalAcEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="functionalAcEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="functionalAcEvidanceFile">
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Evidence Description') }}</label>
                <textarea class="form-control" name="desc" id="functionalAcEvidanceDesc"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>

{{-- FUNCTIONAL EVIDANCE MODAL --}}
<div class="modal fade" id="functionalEvidanceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Add Evidance') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formEvidancefunctional">
          @csrf
          <div class="modal-body">
            <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="functionalEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="functionalEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="functionalEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="functionalEvidanceFile">
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Evidence Description') }}</label>
                <textarea class="form-control" name="desc" id="functionalEvidanceDesc"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>

{{-- DELEGATION EVIDANCE MODAL --}}
<div class="modal fade" id="delegationEvidanceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Add Delegation Evidance') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formDelegationEvidence" method="post">
          @csrf
          <input type="hidden" name="employeeidentitynumber" class="employeeIdentify">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="delegationEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="delegationEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="delegationEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="delegationEvidanceFile">
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Evidence Description') }} <span class="text-danger">*</span></label>
                <textarea class="form-control" name="desc" id="delegationEvidanceDesc"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>
<!-- END MODAL SECTION -->

<!-- LOADING OVERLAY -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
<!-- END LOADING OVERLAY -->

@endsection
