@extends('layouts/layoutMaster')
@section('title', lang('Manage Employee Documents'))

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
    $('document').ready(function(){
      table_datatable('#table-documents', 0 , 'desc', 20);

      $('.detail-document').click(function(){
        loading();
        $.ajax({
          url: apiUrl + '/20764598aa9148dd2e81dff88ab7e247/' + $(this).data('identity') + '/' + $(this).data('doc_category_id') + '/' + $(this).data('doc_type_id'),
          type: 'GET',
            success: function(res){
            Swal.close();
            documentData = res.Data[0];
            console.log(documentData);
            $('#detailDocumentModal').modal('show');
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
        const formData = new FormData();
        formData.append('id', $('#documentId').val());
        formData.append('approvalstatus', $('#approvalDocumentStatus').val());
        formData.append('approvalcomment', $('#approvalDocumentComment').val() ?? '');
        formData.append('approvalby', $('#documentApproval').val());
        formData.append('approvaldate', new Date().toISOString());
        formData.append('_method', 'PUT');
        loading();
        $.ajax({
          url: apiUrl + '/301bb908670825c97abed4baa0051bfb',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response){
            Swal.close();
            Swal.fire({
              position: "center",
              icon: "success",
              title: response.message,
              showConfirmButton: false,
              timer: 1500
            });
            $('#detailDocumentModal').modal('hide');
            location.reload();
          },
          error: function(res){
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
        })
      })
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
    <li class="breadcrumb-item active">{{ lang('Manage Employee Documents') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Manage Employee Documents') }}</h5>
    </div>
    <div>
      <form>
        <div class="input-group">
            <input type="text" class="form-control" name="q" placeholder="Search"
              value="{{ request()->q }}">
              <button class="btn btn-outline-secondary" type="submit">
                  <i class="fas fa-search"></i>
              </button>
              <a class="btn btn-primary" href="{{ route('manage-dokumen-pribadi.create') }}">
                  <i class="fas fa-plus"></i>
                  {{ lang('Add') }}
              </a>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <table class="table table-bordered" id="table-documents">
      <thead class="table-dark">
        <tr>
          <th><input type="checkbox" id="checkAllDocument"></th>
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
          <td><input type="checkbox"></td>
          <td>{{ $item->type_name }}</td>
          <td>{{ $item->identify_number }}</td>
          <td>{{ $item->fullname }}</td>
          <td>{{ $item->document_date ? date('d-F-Y', strtotime($item->document_date)) : '' }}</td>
          <td>{{ $item->created_at ? date('d-F-Y', strtotime($item->created_at)) : '' }}</td>
          <td>{{ $item->approval_final_date ? date('d-F-Y', strtotime($item->approval_final_date)) : '' }}</td>
          <td class="text-center">{!! $item->approval_final_status == null ? '<span class="badge bg-secondary"><i class="fa-solid fa-minus"></i></span>' : ($item->approval_final_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>') !!}</td>
          <td>
            <button class="btn detail-document" data-identity="{{ $item->employee_identity_number }}" data-doc_category_id="{{ $item->document_category_id }}" data-doc_type_id="{{ $item->document_type_id }}" data-bs-toggle="tooltip" title="{{ lang('Detail') }}"><i class="text-info fas fa-info-circle"></i></button>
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

<div class="modal fade" id="detailDocumentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Document') .' '.lang('Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-document">
        <input type="hidden" name="id" id="documentId">
        <input type="hidden" name="approvalby" id="documentApproval" value="{{ session('user')->mapping_employee_user->employee_identity_number }}">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Employee').' '.lang('Registration').' '.lang('Number') }} (NRP)</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="employeeIdentifyNumber">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Employee Classifications Details') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="employeeClassificationDetails">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document').' '.lang('Category') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentCategory">
              </div>
              <div class="col-md-6">
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Document').' '.lang('Number') }}</label>
                  <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentNumber">
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Document').' '.lang('Date') }}</label>
                  <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentDate">
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Document').' '.lang('View') }}</label>
                  <br>
                  <a href="" class="btn btn-sm btn-primary" id="viewDocument" data-fancybox><i class="fa-solid fa-file"></i></a>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Full Name') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="employeeFullname">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Work Location') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="employeeFullname">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document').' '.lang('Type') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentType">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document').' '.lang('Name') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentName">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Description') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentDesc">
              </div>
            </div>
          </div>
          <div class="mb-1">
            <label class="form-label">{{ lang('Approval').' '.lang('Status') }}</label>
            <select class="form-select" name="approvalstatus" id="approvalDocumentStatus">
              <option value="null">{{ lang('Choose') }}</option>
              <option value="1">{{ lang('Accepted') }}</option>
              <option value="0">{{ lang('Rejected') }}</option>
            </select>
          </div>
          <div class="mb-1">
            <label class="form-label">{{ lang('Notes') }}</label>
            <textarea class="form-control" name="approvalcomment" id="approvalDocumentComment"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-sm btn-primary" id="btnSubmit">{{ lang('Submit') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
