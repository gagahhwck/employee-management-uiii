@extends('layouts/layoutMaster')
@section('title', lang('Manage Personal Documents'))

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
  <script>
    $('document').ready(function(){
      table_datatable('#table-documents', 0 , 'desc', 20);

      $('#categoryDocument').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: $('#DocumentModal'),
      url: apiUrl + '/1e1d846660e051003dc76dd5385e19cf',
      callback: (response) => response.Data.filter(item => item.id >= 1 && item.id <= 5).map(function(item) {
          return {
          id: item.id,
          text: item.name,
          }
        })
      }));

      $('#categoryDocument').change(function(){
        $('#typeDocument').select2(data_select2({
          placeholder: 'Select',
          dropdownParent: $('#DocumentModal'),
          url: apiUrl + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/' + $(this).val(),
          callback: (response) => response.Data.map(function(item) {
            return {
                id: item.type_id,
                text: item.description,
            }
          })
        }));
        if ($(this).val() == 1) { // pribadi
          $('#family').addClass('d-none');
          $('#education').addClass('d-none');
          $('#supporting').addClass('d-none');
          $('#general').removeClass('col-md-6');
          $('#general').addClass('col-md-12');
          $('#education-form').addClass('d-none');
          $('#typeDocument').html('');
          $('#familyMember').html('');
          $('#educationHistory').html('');
          $('#supportingCategory').html('');
        } else if ($(this).val() == 2){ // keluarga
          $('#family').removeClass('d-none');
          $('#education').addClass('d-none');
          $('#supporting').addClass('d-none');
          $('#general').removeClass('col-md-12');
          $('#general').addClass('col-md-6');
          $('#education-form').addClass('d-none');
          $('#familyMember').select2(data_select2({
            placeholder: 'Select',
            dropdownParent: $('#DocumentModal'),
            url: apiUrl + '/9a01bca1e20f48f736f8238943518334/' + $('#employeeIdentityNumber').val() + '/0/1/0',
            callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.employee_family_id,
                  text: item.fullname_family,
              }
            })
          }));
          $('#typeDocument').html('');
          $('#educationHistory').html('');
          $('#supportingCategory').html('');
          $('#familyMember').html('');
        } else if ($(this).val() == 4){ // pendidikan
          $('#family').addClass('d-none');
          $('#education').removeClass('d-none');
          $('#supporting').addClass('d-none');
          $('#general').removeClass('col-md-12');
          $('#general').addClass('col-md-6');
          $('#education-form').addClass('d-none');
          $('#educationHistory').select2(data_select2({
            placeholder: 'Select',
            dropdownParent: $('#DocumentModal'),
            url: apiUrl + '/2e029f22248e8141d6cdb669198d51be/' + $('#employeeIdentityNumber').val(),
            callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.education_history_id,
                  text: item.education_categories + ' - ' + item.school_name,
              }
            })
          }));
        } else if ($(this).val() == 5){ // penunjang
          $('#family').addClass('d-none');
          $('#education').addClass('d-none');
          $('#supporting').removeClass('d-none');
          $('#general').addClass('col-md-12');
          $('#general').removeClass('col-md-6');
          $('#education-form').removeClass('d-none');
          $('#typeDocument').change(function(){
            $('#supportingCategory').select2(data_select2({
              placeholder: 'Select',
              dropdownParent: $('#DocumentModal'),
              url: apiUrl + '/adbaa6e121327260f52f22abc9c385d7/' + $(this).val(),
              callback: (response) => response.Data.map(function(item) {
                return {
                    id: item.document_type_id,
                    text: item.description,
                }
              })
            }));
          });
          $('#typeDocument').html('');
          $('#educationHistory').html('');
          $('#familyMember').html('');
          $('#supportingCategory').html('');
        }
      });

      $('#add-document').click(function(){
        $('#employeeIdentityNumber').val($(this).data('employee_identity_number'));
        $('#titleDocument').html(`{{lang('Add').' '.lang('Document')}}`);
        $('#DocumentModal').modal('show');
        $('#categoryDocument').html('');
        $('#familyMember').html('');
        $('#educationHistory').html('');
        $('#typeDocument').html('');
        $('#supportingCategory').html('');
        $('#numberDocument').val('');
        $('#nameDocument').val('');
        $('#dateDocument').val('');
        $('#descDocument').val('');
        $('#urlDocument').val('');
      });

      $('.detail-document').click(function(){
        loading();
        if ($(this).data('permission') == 1) {
          $('#approval-scope').removeClass('d-none');
          $('#approval-info').addClass('d-none');
          $('#btnSubmit').removeClass('d-none');
        } else {
          $('#approval-scope').addClass('d-none');
          $('#approval-info').removeClass('d-none');
          $('#btnSubmit').addClass('d-none');
        }
        $.ajax({
          url: apiUrl + '/20764598aa9148dd2e81dff88ab7e247/' + $(this).data('identity') + '/' + $(this).data('doc_category_id') + '/' + $(this).data('doc_type_id'),
          type: 'GET',
            success: function(res){
            Swal.close();
            documentData = res.Data[0];
            let EmployeeName = '';
            // $.ajax({
            //   url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + documentData.approval_final_by,
            //   type: 'GET',
            //   success: function(response){
            //     Swal.close();
            //     EmployeeApproval = response.Data[0];
            //     console.log(EmployeeApproval);

            //     $('#documentApprovalInfo').val(EmployeeApproval.fullname);
            //   },
            // });
            $('#documentId').val(documentData.document_id);
            $('#employeeIdentifyNumber').val(documentData.identify_number);
            $('#employeeClassificationDetails').val(documentData.employment_status_name);
            $('#employeeFullname').val(documentData.fullname);
            $('#documentCategory').val(documentData.category_name);
            $('#documentType').val(documentData.type_name);
            $('#documentNumber').val(documentData.letter_number);
            $('#documentDate').val(new Date(documentData.document_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }));
            $('#documentName').val(documentData.detail_name);
            $('#documentDesc').val(documentData.description);
            $('#viewDocument').attr('href', documentData.url);
            $('#approvalDocumentStatus').val(documentData.approval_final_status == null ? 'null' : documentData.approval_final_status);
            $('#approvalDocumentComment').val(documentData.approval_final_comment);
            $('#documentStatusInfo').html(documentData.approval_final_status == null ? '<span class="badge bg-primary">New Submission</span>' : (documentData.approval_final_status == 1 ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-danger">Rejected</span>'));
            $('#documentDateInfo').val(new Date(documentData.approval_final_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }));
            $('#documentNotesInfo').html(documentData.approval_final_comment);
            $('#detailDocumentModal').modal('show');
          },
          error: function(err){
            Swal.close();
            Swal.fire({
              icon: 'error',
              title: 'Oops...',
              text: 'contact IT for support',
            });
          }
        });
      });

      $('#form-document').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const Document = new FormData();
        Document.append('detailname', $('#nameDocument').val()); // required create
        Document.append('identitynumber', $('#employeeIdentityNumber').val()); // required create
        Document.append('documentcategoryid', $('#categoryDocument').val()); // required create
        Document.append('documenttypeid', $('#typeDocument').val()); // required create
        if ($('#urlDocument')[0].files.length > 0) {
          Document.append('url', $('#urlDocument')[0].files[0]);
        }
        Document.append('letternumber', $('#numberDocument').val() ?? '');
        Document.append('documentdate', $('#dateDocument').val() ?? '');
        Document.append('description', $('#descDocument').val() ?? '');
        if ($('#permission').val() == 1) {
          Document.append('approvalfinalstatus', 1);
          Document.append('approvalfinalcomment', 'APPROVED');
          Document.append('approvalfinalby', $('#approvedBy').val());
          Document.append('approvalfinaldate', new Date().toISOString());
        }
        loading();
        let document_id;
        $('#DocumentModal').modal('hide');
        $.ajax({
          url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
          type: 'POST',
          data: Document,
          processData: false,
          contentType: false,
          success: function(response){
            document_id = response.id;
            //Tambah mappingan data dokumen personal
            if ($('#categoryDocument').val() == 1) {
              $.ajax({
                url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                type: 'POST',
                async: false,
                data: {
                  employeeidentitynumber: $('#employeeIdentityNumber').val(),
                  documentid: document_id,
                },
                success: function(){
                  toastr.success('Personal Document Mapping Success');
                },
                error: function(err){
                  toastr.error('Personal Document Mapping Failed');
                }
              });
            }
            if ($('#categoryDocument').val() == 2) {
              $.ajax({
                url: apiUrl + '/9b771f92c1d4e3c6a51bf31bd6d500d2',
                type: 'POST',
                async: false,
                data: {
                  familyid: $('#familyMember').val(),
                  documentid: document_id,
                },
                success: function(){
                  toastr.success('Family Document Mapping Success');
                },
                error: function(err){
                  toastr.error('Family Document Mapping Failed');
                }
              });
            }
            if ($('#categoryDocument').val() == 4) {
              $.ajax({
                url: apiUrl + '/26618ee2388a4805474c40963ded90d7',
                type: 'POST',
                async: false,
                data: {
                  educationid: $('#educationHistory').val(),
                  documentid: document_id,
                },
                success: function(){
                  toastr.success('Education Document Mapping Success');
                },
                error: function(err){
                  toastr.error('Education Document Mapping Failed');
                }
              });
            }
            if ($('#categoryDocument').val() == 5) {
              $.ajax({
                url: apiUrl + '/cd6ee587a37bbe21342eebbb4a4e7325',
                type: 'POST',
                async: false,
                data: {
                  employeeidentitynumber: $('#employeeIdentityNumber').val(),
                  document_id: document_id,
                  supportingtypeid: $('#supportingCategory').val(),
                  programname: $('#supportingProgramName').val(),
                  programdescription: $('#supportingProgramDesc').val(),
                  startdate: $('#supportingStartDate').val(),
                  enddate: $('#supportingEndDate').val(),
                },
                success: function(){
                  toastr.success('Supporting Document Mapping Success');
                },
                error: function(err){
                  toastr.error('Supporting Document Mapping Failed');
                }
              });
            }
            Swal.close();
            Swal.fire({
              position: "center",
              icon: "success",
              title: response.message,
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          },
          error: function(res){
            $('#DocumentModal').modal('show');
            Swal.close();
            $.each((JSON.parse(res.responseText).data), function(i, e) {
              toastr.error(e);
              if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
                $(form).find("[name='" + i + "']").addClass('is-invalid');
                $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
                if ($(form).find("[name='" + i + "']").is(':radio')) {
                    $(form).find("[name='" + i + "']").parent().parent()
                        .siblings(
                            '.invalid-feedback').html(e);
                }
                if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                    $(form).find("[name='" + i + "']").parent().parent()
                        .siblings(
                            '.invalid-feedback').html(e);
                }
                if (focus) {
                    $(form).find("[name='" + i + "']").focus();
                    focus = false;
                }
              }
            });
          }
        });
      });

      $('#approval-document').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const approvalDocument = new FormData();
        approvalDocument.append('id', $('#documentId').val());
        approvalDocument.append('approvalby', $('#documentApproval').val());
        approvalDocument.append('approvalstatus', $('#approvalDocumentStatus').val());
        approvalDocument.append('approvalcomment', $('#approvalDocumentComment').val());
        approvalDocument.append('approvaldate', new Date().toISOString());
        approvalDocument.append('_method', 'PUT');
        loading();
        $('#detailDocumentModal').modal('hide');
        $.ajax({
          url: apiUrl + '/301bb908670825c97abed4baa0051bfb',
          type: 'POST',
          data: approvalDocument,
          processData: false,
          contentType: false,
          success: function(res){
            Swal.close();
            Swal.fire({
              position: "center",
              icon: "success",
              title: res.message,
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          },
          error: function(res){
            Swal.close();
            Swal.fire({
              position: "center",
              icon: "error",
              title: res.message,
              showConfirmButton: false,
              timer: 1500
            });
            $('#detailDocumentModal').modal('show');
          }
        });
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
          <button class="btn btn-sm btn-primary" data-employee_identity_number="{{ $identify_number }}" data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}" id="add-document" type="button">
            <i class="fas fa-plus"></i>
            {{ lang('Add') }}
          </button>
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
                <option value="">{{ lang('Select') }}</option>
                <option value="1">{{ lang('Accepted') }}</option>
                <option value="0">{{ lang('Rejected') }}</option>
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
              <select class="form-select" name="worklocationid" id="unitList"></select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-2">
              <label class="form-label">{{ lang('Type').' '.lang('Supporting') }}</label>
              <select class="form-select" name="docsupportid" id="documentTypeSupportingList"></select>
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
          {{-- <th class="{{ hasPermission('old-admin-sdm' ? '' : 'd-none') }}"><input type="checkbox" id="checkAllDocument"></th> --}}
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
          {{-- <td class="{{ hasPermission('old-admin-sdm' ? '' : 'd-none') }}"><input type="checkbox"></td> --}}
          <td>{{ $item->type_name }}</td>
          <td>{{ $item->identify_number }}</td>
          <td>{{ $item->fullname }}</td>
          <td>{{ $item->document_date ? date('d-F-Y', strtotime($item->document_date)) : '' }}</td>
          <td>{{ $item->created_at ? date('d-F-Y', strtotime($item->created_at)) : '' }}</td>
          <td>{{ $item->approval_final_date ? date('d-F-Y', strtotime($item->approval_final_date)) : '' }}</td>
          <td class="text-center">{!! $item->approval_final_status == null ? '<span class="badge bg-secondary"><i class="fa-solid fa-minus"></i></span>' : ($item->approval_final_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>') !!}</td>
          <td>
            <a class="btn view-document px-2" href="{{ $item->url }}" data-fancybox><i class="text-secondary fa-solid fa-file"></i></a>
            <button class="btn detail-document px-0" data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}" data-identity="{{ $item->employee_identity_number }}" data-doc_category_id="{{ $item->document_category_id }}" data-doc_type_id="{{ $item->document_type_id }}" data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}" data-bs-toggle="tooltip" title="{{ lang('Detail') }}"><i class="text-info fas fa-info-circle"></i></button>
            {{-- @if ($item->approval_final_status == 0)
            <a class="btn" href="" data-bs-toggle="tooltip" title="{{ lang('Edit') }}">
              <i class="text-warning fas fa-pen"></i>
            </a>
            @endif --}}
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
