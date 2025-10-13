@extends('layouts.layoutMaster')

@section('title', 'Add SOTK')

@section('vendor-style')
<!-- Wizard -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<!-- DataTables -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<!-- Wizard -->
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
<!-- DataTables -->
<script src="{{asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
<!-- Flat Picker -->
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<!-- Row Group JS -->
<script src="{{asset('assets/vendor/libs/datatables-rowgroup/datatables.rowgroup.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
@include('content.structure-organization.script')
@endsection

@section('content')
<div id="wizard-validation" class="bs-stepper mt-2">
  <div class="bs-stepper-header">
    <div class="step" data-target="#sotk-data-validation">
      <button type="button" class="step-trigger">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label">{{ lang('SOTK Data') }}</span>
      </button>
    </div>
    <div class="line"></div>
    <div class="step" data-target="#structure-data-validation">
      <button type="button" class="step-trigger" disabled>
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">{{ lang('Structure Data') }}</span>
      </button>
    </div>
    <div class="line"></div>
    <div class="step" data-target="#position-data-validation">
      <button type="button" class="step-trigger" disabled>
        <span class="bs-stepper-circle">3</span>
        <span class="bs-stepper-label">{{ lang('Position Data') }}</span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
    <!-- SOTK Data -->
    <form id="wizard-validation-form" onSubmit="return false">
      <input type="hidden" name="orgverid" id="orgverid">
      <div id="sotk-data-validation" class="content">
        <div class="content-header mb-3">
          <h6 class="mb-0">{{ lang('SOTK Data') }}</h6>
        </div>
        <div class="row g-3">
          <div class="col-sm-6">
            <label class="form-label" for="orgvername">{{ lang('Name') }} <span class="text-danger">*</span></label>
            <input type="text" name="orgvername" id="orgvername" class="form-control" oninput="this.value = this.value.toUpperCase()" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="orgverprevid">{{ lang('Previous SOTK') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="orgverprevid" id="orgverprevid"></select>
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="orgverdesc">{{ lang('Description') }} <span class="text-danger">*</span></label>
            <textarea class="form-control" name="orgverdesc" id="orgverdesc" rows="3" placeholder="{{ lang('Enter description') }}" oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="statusdisplay">{{ lang('Active Status') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="statusdisplay" id="statusdisplay" disabled>
              <option>{{ lang('No') }}</option>
              <option>{{ lang('Yes') }}</option>
            </select>
            <input type="hidden" name="activestatus" id="activestatus">
          </div>
            <div class="col-12 d-flex justify-content-end">
            <button class="btn btn-sm btn-primary btn-next">
              <span class="d-sm-inline-block d-none me-sm-1">{{ lang('Next') }}</span>
              <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
            </button>
          </div>
        </div>
      </div>
    </form>
    <!-- Structure Data -->
    <div id="structure-data-validation" class="content">
      <div class="content-header mb-3">
        <h6 class="mb-0">{{ lang('Structure Data') }}</h6>
      </div>
      <div class="row g-3">
        <div class="card-datatable table-responsive pt-0">
          <table class="table table-bordered" id="table-structure">
            <thead class="table-maritime">
            </thead>
          </table>
        </div>
        <div class="col-12 d-flex justify-content-between">
          <button class="btn btn-sm btn-primary btn-prev"> <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
            <span class="d-sm-inline-block d-none">Back</span>
          </button>
          <button class="btn btn-sm btn-primary btn-next"> <span class="d-sm-inline-block d-none me-sm-1">Next</span> <i class="bx bx-chevron-right bx-sm me-sm-n2"></i></button>
        </div>
      </div>
    </div>
    <!-- Position Data -->
    <div id="position-data-validation" class="content">
      <div class="content-header mb-3">
        <h6 class="mb-0">{{ lang('Position Data') }}</h6>
      </div>
      <div class="row g-3">
        <div class="card-datatable table-responsive pt-0">
          <table class="table table-bordered" id="datatables-position">
            <thead class="table-maritime">
              <tr>
                <th>No</th>
                <th>Position Name</th>
                <th>Parent Name</th>
                <th>Parent Structure</th>
                <th>Active Status</th>
                <th>Action</th>
              </tr>
            </thead>
          </table>
        </div>
      <div class="col-12 d-flex justify-content-between">
        <button class="btn btn-primary btn-prev"> <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
          <span class="d-sm-inline-block d-none">Back</span>
        </button>
        <button class="btn btn-success btn-next btn-submit">Submit</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modal-structure" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{{ lang('Add Structure') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="form-structure">
        <div class="modal-body">
          <div class="card mb-3">
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label">{{ lang('Structure Category') }}</label>
                <select class="form-select" name="categoryid" id="workLocationCategory"></select>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Structure Name') }}</label>
                <input type="text" class="form-control" name="name" id="structureName" oninput="this.value = this.value.toUpperCase()"/>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Structure Description') }}</label>
                <textarea name="desc" id="structureDescription" class="form-control" oninput="this.value = this.value.toUpperCase()"></textarea>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Has Parent Structure') }}</label>
                    <select class="form-select" id="hasParentStructure">
                      <option value="">{{ lang('Select') }}</option>
                      <option value="0">{{ lang('No') }}</option>
                      <option value="1">{{ lang('Yes') }}</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Has previous Structure') }}</label>
                    <select class="form-select" id="hasPreviousStructure">
                      <option value="">{{ lang('Select') }}</option>
                      <option value="0">{{ lang('No') }}</option>
                      <option value="1">{{ lang('Yes') }}</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Tier') }}</label>
                    <input type="text" class="form-control" name="tier" id="structureTier" value="1" readonly>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Levels lowered') }}</label>
                    <input type="text" class="form-control" name="level_offset" id="levelsLowered" oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Parent Structure') }}</label>
                    <select class="form-select" name="parentid" id="parentStructure"></select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Previous Structure') }}</label>
                    <select class="form-select" name="worklocationprevid" id="previousStructure"></select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Display Order') }}</label>
                    <input type="text" class="form-control" name="subtier" id="displayOrder" placeholder="{{ lang('Example').': 1,2,3' }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Start Date') }}</label>
                    <div class="input-group">
                      <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                      <input type="text" class="form-control flatpickr" id="startDate" name="startdate" placeholder="YYYY-MM-DD">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h5 class="card-title">{{ lang('Document Letter') }}</h5>
              <div class="mb-3">
                <label class="form-label">{{ lang('Decree') }}</label>
                <select class="form-select" name="docid" id="humanResourceDoc"></select>
              </div>
              <span class="d-flex align-items-baseline px-3 bg-label-reddit rounded-3" id="info-upload-decree">
                <small> {{lang('If the previous decision letter does not exist or is not found then you can upload a new decision letter')}} </small>
                <button type="button" class="btn btn-decree btn-link fs-6 px-1" id="add-doc-decree">{{ lang('Here') }}</button>
              </span>
            </div>
            <div class="form-decree d-none">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label">{{ lang('Letter Number') }}</label>
                      <input type="text" class="form-control" name="letternumber" id="letterNumber" placeholder="{{ lang('Letter Number') }}" oninput="this.value = this.value.toUpperCase()"/>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label">{{ lang('Letter Title') }}</label>
                      <input type="text" class="form-control" name="lettername" id="letterTitle" placeholder="{{ lang('Letter Title') }}" oninput="this.value = this.value.toUpperCase()"/>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Letter Description') }}</label>
                  <textarea name="desc" id="letterDesc" class="form-control" oninput="this.value = this.value.toUpperCase()"></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Letter File') }}</label>
                  <input type="file" class="form-control" name="url" id="letterFile"/>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Cancel') }}</button>
          <button type="submit" class="btn btn-primary" id="save-structure">{{ lang('Save') }}</button>
        </div>
      </form>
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

