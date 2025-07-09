@extends('layouts.layoutMaster')
@section('title', lang((Route::currentRouteName() == 'employee-document.index' ? 'Manage' : 'Approval').' Employee Documents'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css') }}"/>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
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

  .thick-hr {
    border: none;
    border-top: 2px solid black;
    margin-bottom: 15px;
  }
</style>
@endsection

@section('page-script')
@include('content.employee-document.script')
@endsection


@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item ">{{ lang('Manage Employee Documents') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang((Route::currentRouteName() == 'employee-document.index' ? 'Manage' : 'Approval').' Employee Documents') }}</h5>
    </div>
    <div>
      <form>
        <div class="input-group">
          @if (Route::currentRouteName() == 'employee-document.index')
            <button class="btn btn-sm btn-primary" id="add-document" type="button">
              <i class="fas fa-plus"></i>
              {{ lang('Add') }}
            </button>
          @endif
          @if (Route::currentRouteName() == 'employee-document.approval')
            @permission('ema.admin-employee-document-approval')
              <button class="btn btn-sm btn-success" id="approvalData" type="button" data-user="{{ session('user')->email }}">{{ lang('Approve All') }}</button>
            @endpermission
          @endif
          <button class="btn btn-sm btn-secondary" id="filterBtn" type="button">{{ lang('Filter') }}</button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="mb-2 bg-secondary text-white {{ request('doccategoryid') || request('doctypeid') || request('docsupportid') || request('approvalstatus') || request('worklocationid') ? '' : 'd-none' }} rounded" id="filterDocument">
      <form>
        <div class="row px-2">
          <div class="col-md-4">
            <div class="mb-2">
              <label class="form-label">{{ lang('Document').' '.lang('Category') }}</label>
              <select class="form-select" name="doccategoryid" id="documentCategoryList">
                @if (request('docCategory'))
                  <option value="{{ request('doccategoryid') }}" selected>{{ request('docCategory') }}</option>
                @endif
                </select>
              <input type="hidden" name="docCategory" id="docCategory" value="{{ request('docCategory') }}">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Approval').' '.lang('Status') }}</label>
              <select class="form-select" name="approvalstatus" id="documentApprovalStatus">
                <option value="" {{ request('approvalstatus') == '' ? 'selected' : '' }}>{{ lang('Select') }}</option>
                <option value="1" {{ request('approvalstatus') == '1' ? 'selected' : '' }}>{{ lang('Accepted') }}</option>
                <option value="0" {{ request('approvalstatus') == '0' ? 'selected' : '' }}>{{ lang('Rejected') }}</option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-2">
              <label class="form-label">{{ lang('Document').' '.lang('Type') }}</label>
              <select class="form-select" name="doctypeid" id="documentTypeList">
                @if (request('docType'))
                  <option value="{{ request('doctypeid') }}" selected>{{ request('docType') }}</option>
                @endif
              </select>
              <input type="hidden" name="docType" id="docType" value="{{ request('docType') }}">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Units') }}</label>
              <select class="form-select" name="worklocationid" id="unitList">
                @if (request('workLocation'))
                  <option value="{{ request('worklocationid') }}" selected>{{ request('workLocation') }}</option>
                @endif
              </select>
              <input type="hidden" name="workLocation" id="workLocation" value="{{ request('workLocation') }}">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-2">
              <label class="form-label">{{ lang('Type').' '.lang('Supporting') }}</label>
              <select class="form-select" name="docsupportid" id="documentTypeSupportingList">
                @if (request('docSupport'))
                  <option value="{{ request('docsupportid') }}" selected>{{ request('docSupport') }}</option>
                @endif
              </select>
              <input type="hidden" name="docSupport" id="docSupport" value="{{ request('docSupport') }}">
            </div>
          </div>
        </div>
        <div class="text-end p-2">
          <button class="btn btn-sm btn-success" type="submit">{{ lang('Apply') }}</button>
          <a href="{{ route('employee-document.index') }}" class="btn btn-sm btn-danger">{{ lang('Reset') }}</a>
        </div>
      </form>
    </div>
    <table class="table table-bordered" id="table-documents">
      <thead class="table-dark">
        <tr>
          <th>{{ lang('Type') }}</th>
          <th>{{ lang('Nrp') }}</th>
          <th>{{ lang('Employee Name') }}</th>
          <th>{{ lang('Document Date') }}</th>
          <th>{{ lang('Approval Date') }}</th>
          <th>{{ lang('Approval Status') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($response as $item)
        <tr>
          <td>{{ $item->type_name }}</td>
          <td>{{ $item->identify_number }}</td>
          <td>{{ $item->fullname }}</td>
          <td>{{ $item->document_date ? date('d F Y', strtotime($item->document_date)) : '' }}</td>
          <td>{{ $item->approval_final_date ? date('d F Y', strtotime($item->approval_final_date)) : '' }}</td>
          <td class="text-center">{!! $item->approval_final_status == null ? '<span class="badge bg-secondary"><i class="fa-solid fa-minus"></i></span>' : ($item->approval_final_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>') !!}</td>
          <td>
            <a class="btn view-document px-2" href="{{ $item->url }}" data-fancybox><i class="text-secondary fa-solid fa-file"></i></a>
            @if (Route::currentRouteName() == 'employee-document.approval')
              @permission('ema.admin-employee-document-edit')
                <button class="btn detail-document px-0"
                  data-identity="{{ $item->employee_identity_number }}"
                  data-doc_category_id="{{ $item->document_category_id }}"
                  data-doc_type_id="{{ $item->document_type_id }}"
                  data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}"
                  data-bs-toggle="tooltip"
                  title="{{ lang('Detail') }}">
                <i class="text-info fas fa-info-circle"></i>
                </button>
              @endpermission
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@include('content.employee-document.modals.detail-document-modal')

@if (Route::currentRouteName() == 'employee-document.index')
  <div class="modal fade" id="DocumentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="titleDocument"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="form-document" method="post">
            @csrf
            <input type="hidden" id="employeePermission">
            <input type="hidden" name="approval_final_by" id="approvedBy" value="{{ session('user')->email }}">
            <div class="row">
              <div class="col-md-12">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Employee') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="employeeIdentityNumber" id="employeeIdentityNumber"></select>
                  <span class="invalid-feedback"></span>
                </div>
              </div>
              <div class="col-md-12" id="general">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Document Category') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="documentcategoryid" id="categoryDocument"></select>
                  <span class="invalid-feedback"></span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2 d-none" id="family">
                  <label class="form-label">{{ lang('Family Member') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="familyid" id="familyMember"></select>
                  <span class="invalid-feedback"></span>
                </div>
                <div class="mb-2 d-none" id="education">
                  <label class="form-label">{{ lang('Education History') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="educationid" id="educationHistory"></select>
                  <span class="invalid-feedback"></span>
                </div>
              </div>
            </div>
            <div class="mb-2" id="personal">
              <label class="form-label">{{ lang('Document Type') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="documenttypeid" id="typeDocument"></select>
              <span class="invalid-feedback"></span>
            </div>
            <div class="mb-2 d-none" id="supporting">
              <label class="form-label">{{ lang('Supporting Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="supportingtypeid" id="supportingCategory"></select>
              <span class="invalid-feedback"></span>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
              <input class="form-control" name="letternumber" id="numberDocument" type="text" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
              <span class="invalid-feedback"></span>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Document name') }} <span class="text-danger">*</span></label>
              <input class="form-control" name="detailname" id="nameDocument" type="text" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
              <span class="invalid-feedback"></span>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
              <input class="form-control" name="documentdate" id="dateDocument" type="date">
              <span class="invalid-feedback"></span>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Description') }}</label>
              <textarea class="form-control" name="description" id="descDocument" oninput="this.value = this.value.toUpperCase()"></textarea>
              <span class="invalid-feedback"></span>
            </div>
            <div class="d-none" id="education-form">
              <h5>{{ lang('Additional Data') }}</h5>
              <hr class="thick-hr">
              <div class="mb-2">
                <label class="form-label">{{ lang('Activity Name') }}</label>
                <input class="form-control" type="text" name="program_name" id="supportingProgramName" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
                <span class="invalid-feedback"></span>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Description') }}</label>
                <textarea class="form-control" name="program_description" id="supportingProgramDesc" autocomplete="off" oninput="this.value = this.value.toUpperCase()"></textarea>
                <span class="invalid-feedback"></span>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                    <input class="form-control" name="start_date" id="supportingStartDate" type="date">
                    <span class="invalid-feedback"></span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                    <input class="form-control" name="end_date" id="supportingEndDate" type="date">
                    <span class="invalid-feedback"></span>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Upload Evidance') }}</label>
              <input class="form-control" type="file" name="url" id="urlDocument">
              <span class="invalid-feedback"></span>
            </div>
            <i>Document formats are jpg, jpeg, png, pdf, docx, doc and the maximum size per document is 2MB</i>
            <div class="text-end">
              <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endif

@endsection
