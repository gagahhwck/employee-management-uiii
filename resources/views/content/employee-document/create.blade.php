@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Documents'))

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
    $(document).ready(function(){
      ajax_submit('#form-employee-document', (response) => location.href = baseUrl + '/manage-dokumen-pribadi');

      // Select2 initialization for documentCategory
    $('#documentCategory').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/1e1d846660e051003dc76dd5385e19cf',
        callback: (response) => response.Data.map(function(item) {
            return {
                id: item.id,
                text: item.name,
            }
        })
    }));

    // Function to update documentType select2 url based on documentCategory value
    function updateDocumentTypeUrl(documentCategoryId) {
        var documentTypeUrl = apiUrl + '/6e0a2791ef2515a50a5e2d76c2ad84c6';
        if (documentCategoryId) {
            documentTypeUrl += '/' + documentCategoryId;
        }
        return documentTypeUrl;
    }

    // Show/hide familyMember select based on documentCategory value
    $('#documentCategory').change(function() {
        var selectedDocumentCategoryId = $(this).val();
        if (selectedDocumentCategoryId == 1) {
            $('#familyMember').parent().hide();
        } else {
            $('#familyMember').parent().show();
        }

        // Update documentType select2 url
        var documentTypeUrl = updateDocumentTypeUrl(selectedDocumentCategoryId);
        $('#documentType').select2(data_select2({
            placeholder: 'Select',
            url: documentTypeUrl,
            callback: (response) => response.Data.map(function(item) {
                return {
                    id: item.type_id,
                    text: item.description,
                }
            })
        }));
      });
    });
  </script>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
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
    <li class="breadcrumb-item">
      <a href="{{ route('employee-document.manage-dokumen-pribadi.index') }}">{{ lang('Manage Personal Documents') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Create') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Add Personal Documents') }}</h5>
    </div>
  </div>
  <div class="card-body">
    <form id="form-employee-document" action="{{ api_url('852691340a60f4cf23c00d3b8a2ea007') }}" method="post">
      @csrf
      <input type="hidden" name="identitynumber" value="{{ $identify_number }}">
      <div class="row">
        <div class="col">
          <div class="mb-3">
            <label class="form-label">{{ lang('Document Category') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="documentcategoryid" id="documentCategory" required></select>
          </div>
        </div>
        <div class="col">
          <div class="mb-3" style="display: none;">
            <label class="form-label">{{ lang('Family Member') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="" id="familyMember" required></select>
          </div>
          {{-- <div class="mb-3">
            <label class="form-label">{{ lang('Document Category') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="documentcategoryid" id="documentCategory" required></select>
          </div> --}}
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Type') }} <span class="text-danger">*</span></label>
        <select class="form-select" name="documenttypeid" id="documentType" required></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Name') }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="detailname" required>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Number') }}</label>
        <input type="number" class="form-control" name="letternumber">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Date') }}</label>
        <input type="date" class="form-control" name="documentdate">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Description') }}</label>
        <textarea class="form-control" name="description" id="" cols="30" rows="10"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Upload Evidance') }}</label>
        <input type="file" class="form-control" name="url">
      </div>
      <div class="text-center">
        <a class="btn btn-sm btn-outline-danger" href="{{ route('employee-document.manage-dokumen-pribadi.index') }}">Back</a>
        <button class="btn btn-sm btn-success" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>
@endsection
