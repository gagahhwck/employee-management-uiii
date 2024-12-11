@extends('layouts/layoutMaster')
@section('title', lang('Manage Employee Documents'))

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
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Documents') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Manage Personal Documents') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Manage Personal Documents') }}</h5>
    </div>
    <div>
      <form>
        <div class="input-group">
          <button class="btn btn-sm btn-success" id="approvalData" type="button" data-user="{{ session('user')->email }}" disabled>{{ lang('Data Approval') }}</button>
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
          <th><input id="checkAll" type="checkbox"></th>
          <th>{{ lang('Type') }}</th>
          <th>{{ lang('Nrp') }}</th>
          <th>{{ lang('Employee Name') }}</th>
          <th>{{ lang('Document Date') }}</th>
          <th>{{ lang('Input Date') }}</th>
          <th>{{ lang('Approval Date') }}</th>
          <th>{{ lang('Approval Status') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($response as $item)
        <tr>
          <td></td>
          <td>{{ $item->type_name }}</td>
          <td>{{ $item->identify_number }}</td>
          <td>{{ $item->fullname }}</td>
          <td>{{ $item->document_date ? date('d F Y', strtotime($item->document_date)) : '' }}</td>
          <td>{{ $item->created_at ? date('d F Y', strtotime($item->created_at)) : '' }}</td>
          <td>{{ $item->approval_final_date ? date('d F Y', strtotime($item->approval_final_date)) : '' }}</td>
          <td class="text-center">{!! $item->approval_final_status == null ? '<span class="badge bg-secondary"><i class="fa-solid fa-minus"></i></span>' : ($item->approval_final_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>') !!}</td>
          <td>
            <a class="btn view-document px-2" href="{{ $item->url }}" data-fancybox><i class="text-secondary fa-solid fa-file"></i></a>
            <button class="btn detail-document px-0"
            data-identity="{{ $item->employee_identity_number }}"
            data-doc_category_id="{{ $item->document_category_id }}"
            data-doc_type_id="{{ $item->document_type_id }}"
            data-bs-toggle="tooltip"
            title="{{ lang('Detail') }}">
              <i class="text-info fas fa-info-circle"></i>
            </button>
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

@include('content.employee-document.modals.document-modal')

@endsection
