@extends('layouts.layoutMaster')
@section('title', lang((Route::currentRouteName() == 'employee-document.index' ? 'Manage' : 'Approval').' Employee Documents'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
<script>
  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  $('.bs-datepicker-daterange').each(function () {
    // init datepicker
    $(this).datepicker('destroy').datepicker({
      todayHighlight: true,
      autoclose: true,
      format: 'dd/mm/yyyy',
      orientation: isRtl ? 'auto right' : 'auto left'
    });

    const inputs = $(this).find('input');

    inputs.on('keydown', function (e) {
      e.preventDefault();
    });

    inputs.on('changeDate', function (e) {
      const year = $('#yearSelect').val();
      if (!year) return;

      const date = e.date;
      date.setFullYear(year);

      $(this).datepicker('update', date);
    });
  });

  $(document).ready(function(){
    let orgverid = "{{ $orgverid }}";
    let filters = {
      documentcategory: null,
      documenttype: null,
      typesupporting: null,
      approvalstatus: null,
      worklocation: null,
      startInputDate: null,
      endInputDate: null,
      startApprovalDate: null,
      endApprovalDate: null,
    };
    let dt_approval;
    let selectedIds = [];

    $('#documentCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/1e1d846660e051003dc76dd5385e19cf',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#documentCategory').change(function(){
      $('#documentType').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/' + $(this).val(),
        callback: (response) => response.Data.map(function(item) {
            return {
                id: item.type_id,
                text: item.description,
            }
        })
      }));
    });

    $('#documentType').change(function(){
      $('#categorySupporting').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/' + $(this).val(),
        callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
        })
      }));
    });

    $('#documentCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/1e1d846660e051003dc76dd5385e19cf',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#workLocation').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/' + orgverid + '/0/0/1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.worklocationid,
              text: item.name,
          }
      })
    }));

    $('#documentCategory').change(function(){
      filters.documentcategory = $(this).val();
    });

    $('#documentType').change(function(){
      filters.documenttype = $(this).val();
    });

    $('#categorySupporting').change(function(){
      filters.typesupporting = $(this).val();
    });

    $('#approvalStatus').change(function(){
      filters.approvalstatus = $(this).val();
    });

    $('#workLocation').change(function(){
      filters.worklocation = $(this).val();
    });

    function loadApprovalDocument(){
      showLoading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/20764598aa9148dd2e81dff88ab7e247/0/'
        + (filters.documentcategory || 0) + '/'
        + (filters.documenttype || 0) + '/'
        + (filters.typesupporting || 0) + '/'
        + (filters.approvalstatus || null) + '/'
        + (filters.worklocation || 0),
        type: 'GET',
        dataType: 'json',
        success: function(res){
          hideLoading();
          const data = res.Data;
          console.log(data);
          if (!dt_approval) {
            dt_approval = $('#employeeDocumentTable').DataTable({
              data: data,
              columns: [
                {
                  title: "<input type='checkbox' id='selectAll' />",
                  data: null,
                  orderable: false,
                  render: function(data, type, row) {
                    const checked = selectedIds.includes(row.document_id) ? 'checked' : '';
                    if (row.approval_final_status === "0") {
                      return ``;
                    } else {
                      return `<input type="checkbox" class="selectRow" data-id="${row.document_id}" ${checked} />`;
                    }
                  }
                },
                {
                  title: "{{ lang('Type') }}",
                  data: 'type_name',
                  className: 'px-2',
                },
                {
                  title: "NRP",
                  data: 'identify_number',
                },
                {
                  title: "{{ lang('Employee Name') }}",
                  data: 'fullname',
                },
                {
                  title: "{{ lang('Document Name') }}",
                  data: 'detail_name'
                },
                {
                  title: "{{ lang('Input Date') }}",
                  data: 'created_at',
                  className: 'px-2',
                  render: function(data, type, row, meta){
                    const date = new Date(data);
                    const day = String(date.getDate()).padStart(2, '0');
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const year = date.getFullYear();
                    return day + '/' + month + '/' + year;
                  }
                },
                {
                  title: "{{ lang('Approval Date') }}",
                  data: 'approval_final_date',
                  className: 'px-2',
                  render: function(data, type, row, meta){
                    if (!data) return '-';
                    const date = new Date(data);
                    const day = String(date.getDate()).padStart(2, '0');
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const year = date.getFullYear();
                    return day + '/' + month + '/' + year;
                  }
                },
                {
                  title: "{{ lang('Approval Status') }}",
                  data: 'approval_final_status',
                  className: 'text-center p-1',
                  render: function(data, type, row){
                    if (type === 'display') {
                      // hanya untuk tampilan
                      if (data === null) {
                        return '<span class="badge bg-secondary"><i class="fas fa-hourglass-half"></i></span>';
                      } else if (data == 1) {
                        return '<span class="badge bg-success"><i class="fas fa-check"></i></span>';
                      } else if (data == 0) {
                        return '<span class="badge bg-danger"><i class="fas fa-times"></i></span>';
                      }
                    }
                    return data;
                  }
                },
                {
                  title: "{{ lang('Actions') }}",
                  data: null,
                  orderable: false,
                  className: 'text-center',
                  render: function (data, type, row, meta) {
                    const documentJSON = encodeURIComponent(JSON.stringify(row));
                    return `
                      <div class="d-flex justify-content-center gap-0">
                        <a class="btn btn-view px-2" href="${row.url}" title="View" data-fancybox>
                          <i class="text-info fas fa-info-circle"></i>
                        </a>
                        <button class="btn btn-approval px-2" data-document="${documentJSON}" title="Edit">
                          <i class="text-warning fas fa-edit"></i>
                        </button>
                      </div>
                    `;
                  }
                }
              ],
              responsive: false,
              order: [[6, 'asc']],
            });
          } else {
            dt_approval.clear();
            dt_approval.rows.add(data);
            dt_approval.draw();
          }
        },
        error: function(){
          hideLoading();
          alert("{{ lang('Failed to load data. Please try again.') }}");
        }
      })
    }

    function toggleApprovalButton() {
      if (selectedIds.length > 0) {
          $('#btn-approval-selected').removeClass('disabled');
      } else {
          $('#btn-approval-selected').addClass('disabled');
      }
    }

    $('#employeeDocumentTable').on('draw.dt', function () {
      $('.selectRow').each(function() {
          let id = $(this).data('id');
          $(this).prop('checked', selectedIds.includes(id));
      });
      $('#selectAll').prop(
          'checked',
          $('.selectRow').length === $('.selectRow:checked').length
      );
      toggleApprovalButton();
    });

    $(document).on('change', '.selectRow', function () {
      let id = $(this).data('id');

      if ($(this).is(':checked')) {
          if (!selectedIds.includes(id)) {
              selectedIds.push(id);
          }
      } else {
          selectedIds = selectedIds.filter(x => x !== id);
      }

      $('#selectAll').prop(
          'checked',
          $('.selectRow').length === $('.selectRow:checked').length
      );

      toggleApprovalButton();
    });

    $(document).on('change', '#selectAll', function () {
      let checked = $(this).is(':checked');

      $('.selectRow').prop('checked', checked);
      $('.selectRow').each(function () {
        let id = $(this).data('id');
        if (checked) {
            if (!selectedIds.includes(id)) {
                selectedIds.push(id);
            }
        } else {
            selectedIds = selectedIds.filter(x => x !== id);
        }
      });

      toggleApprovalButton();
    });

    $(document).on('click', '#btn-approval-selected', function () {
      if ($(this).hasClass('disabled')) return;
      if (selectedIds.length === 0) return;
      Swal.fire({
        title: "Processing...",
        html: `Selesai: <b id="swal-progress">0%</b>`,
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        }
      });

      let done = 0;
      let total = selectedIds.length;
      selectedIds.forEach((id) => {
        $.ajax({
          url: "{{ config('api.ema') }}" + '/301bb908670825c97abed4baa0051bfb',
          type: 'POST',
          data: {
            id: id,
            approval_final_status: 1,
            approval_final_comment: 'APPROVED BY {{ session("user")->name }}'
          },
          success: updateProgress,
          error: updateProgress
        });
      });

      function updateProgress() {
          done++;

          let percent = Math.round((done / total) * 100);
          $('#swal-progress').text(percent + "%");
          if (done === total) {
            selectedIds = [];
            Swal.close();
            setTimeout(() => {
              loadApprovalDocument();
            }, 300);
          }
      }
  });

    $(document).on('click', '.btn-approval', function(){
    const encodedDocument = $(this).data('document');
    const documentData = JSON.parse(decodeURIComponent(encodedDocument));
    const documentDate = documentData.document_date ? new Date(documentData.document_date) : null;
    console.log(documentData);
    $('#docId').val(documentData.document_id);
    $('#employeeIdentifyNumberText').text(documentData.identify_number || '-');
    $('#employeeClassificationDetailsText').text(documentData.employment_status_name || '-');
    $('#employeeFullnameText').text(documentData.fullname || '-');
    $('#employeeWorkLocationText').text(documentData.work_location_name || '-');
    $('#docCategoryText').text(documentData.category_name || '-');
    $('#docTypeText').text(documentData.type_name || '-');
    $('#docNameText').text(documentData.detail_name || '-');
    $('#docNumberText').text(documentData.letter_number || '-');
    $('#docDateText').text(documentDate ? documentDate.toISOString().split('T')[0] : '-');
    $('#docDescText').text(documentData.description_doc || '-');
    $('#approvalDocumentStatus').val(documentData.approval_final_status);
    $('#approvalDocumentComment').val(documentData.approval_final_comment || '');
    if (documentData.url) {
      $('.document-view-section').html(`
        <label class="form-label fw-bold">{{ lang('Document View') }}</label>
        <br>
        <a href="${documentData.url}" class="btn btn-sm btn-primary" data-fancybox><i class="fa-solid fa-file"></i></a>
      `);
    } else {
      $('.document-view-section').html('<span class="text-muted">{{ lang("No document available") }}</span>');
    }
    if (documentData.approval_final_status && documentData.approval_final_date) {
      $('#documentApprovalInfoSection').removeClass('d-none');
      $('#documentStatusInfo').text(
        documentData.approval_final_status == '1' ? "{{ lang('Accepted') }}" : "{{ lang('Rejected') }}"
      );
      $('#documentApprovalInfo').val(documentData.approval_final_by || '-');
      const approvalDate = new Date(documentData.approval_final_date);
      $('#documentApprovalDateInfo').val(
        approvalDate.getDate().toString().padStart(2, '0') + '/' +
        (approvalDate.getMonth() + 1).toString().padStart(2, '0') + '/' +
        approvalDate.getFullYear()
      );
    } else {
      $('#documentApprovalInfoSection').addClass('d-none');
      $('#documentStatusInfo').text('');
      $('#documentApprovalInfo').val('');
      $('#documentApprovalDateInfo').val('');
    }
    $('#viewDocument').attr('href', documentData.url);
    $('#detailDocumentModal').modal('show');
    });

    loadApprovalDocument();

    $('#applyFilter').click(function(){
      loadApprovalDocument();
    });

    $('#resetFilter').click(function(){
      $('#documentCategory').val(null).trigger('change');
      $('#documentType').val(null).trigger('change');
      $('#categorySupporting').val(null).trigger('change');
      $('#approvalStatus').val(null).trigger('change');
      $('#workLocation').val(null).trigger('change');

      filters = {
        documentcategory: null,
        documenttype: null,
        typesupporting: null,
        approvalstatus: null,
        worklocation: null,
      };
      loadApprovalDocument();
    });

    $('#formApprovalDocument').submit(function(e){
      e.preventDefault();
      $('#detailDocumentModal').modal('hide');
      showLoading();
      let comment = $('#approvalDocumentComment').val();
      $('#approvalDocumentComment').val(comment || 'TIDAK DIBERIKAN KOMENTAR OLEH {{ session("user")->name }}');
      const formData = $(this).serialize();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/301bb908670825c97abed4baa0051bfb',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(res){
          hideLoading();
          Swal.fire({
            icon: 'success',
            title: "{{ lang('Success') }}",
            text: "{{ lang('Document approval updated successfully.') }}",
          });
          loadApprovalDocument();
        },
        error: function(res){
          $('#detailDocumentModal').modal('show');
          hideLoading();
          Swal.fire({
            icon: 'success',
            title: "{{ lang('Success') }}",
            text: "{{ lang('Document approval updated successfully.') }}",
          }).then(() => {
            $('#detailDocumentModal').modal('hide');
            loadApprovalDocument();
          });
          const json = res.responseJSON || {};
          const errors = json.data || {};
          if (Object.keys(errors).length > 0) {
              Object.entries(errors).forEach(([field, messages]) => {
                toastr.error(messages);
              });
          }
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
    <li class="breadcrumb-item ">{{ lang('Manage Employee Documents') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between pb-0">
    <h5 class="card-title">{{ lang('Manage Employee Documents') }}</h5>
    <button class="btn btn-success disabled " id="btn-approval-selected">{{ lang('Data Approval') }}</button>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-12">
        <div class="row g-3">
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="documentCategory" class="form-label">{{ lang('Document Category') }}</label>
            <select id="documentCategory" name="document_category" class="form-select"></select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="documentType" class="form-label">{{ lang('Document Type') }}</label>
            <select id="documentType" name="document_type" class="form-select"></select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="categorySupporting" class="form-label">{{ lang('Type Supporting') }}</label>
            <select id="categorySupporting" name="category_supporting" class="form-select"></select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="approvalStatus" class="form-label">{{ lang('Approval Status') }}</label>
            <select id="approvalStatus" name="approval_status" class="form-select">
              <option value="">{{ lang('All') }}</option>
              <option value="1">{{ lang('Accepted') }}</option>
              <option value="0">{{ lang('Rejected') }}</option>
              <option value="null">{{ lang('Proposed') }}</option>
            </select>
          </div>
          <div class="col-12 col-sm-6 col-lg-4">
            <label for="workLocation" class="form-label">{{ lang('Units') }}</label>
            <select id="workLocation" name="work_location" class="form-select"></select>
          </div>
          {{-- <div class="row g-3">
            <div class="col-md-6 col-12 mb-4">
              <label for="dateRangePicker" class="form-label">{{ lang('Input Date Range') }}</label>
              <div class="input-group input-daterange bs-datepicker-daterange">
                <input type="text" id="startInputDate" placeholder="MM/DD/YYYY" class="form-control" />
                <span class="input-group-text">to</span>
                <input type="text" id="endInputDate" placeholder="MM/DD/YYYY" class="form-control" />
              </div>
            </div>
            <div class="col-md-6 col-12 mb-4">
              <label for="dateRangePicker" class="form-label">{{ lang('Approval Date Range') }}</label>
              <div class="input-group input-daterange bs-datepicker-daterange">
                <input type="text" id="startApprovalDate" placeholder="MM/DD/YYYY" class="form-control" />
                <span class="input-group-text">to</span>
                <input type="text" id="endApprovalDate" placeholder="MM/DD/YYYY" class="form-control" />
              </div>
            </div>
          </div> --}}
          <div class="col-12 text-end">
            <button type="button" id="applyFilter" class="btn btn-maritime">{{ lang('Apply Filter') }}</button>
            <button type="button" id="resetFilter" class="btn btn-secondary">{{ lang('Reset Filter') }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card-datatable table-responsive pt-0">
    <table class="datatables-basic table table-bordered" id="employeeDocumentTable">
      <thead class="table-maritime">
      </thead>
    </table>
  </div>
</div>

<div class="modal fade" id="detailDocumentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Document Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formApprovalDocument">
        @csrf
        <input type="hidden" name="id" id="docId">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Employee Registration Number') }} (NRP)</label>
                <p class="text-nowrap" id="employeeIdentifyNumberText"></p>
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Employee Classifications Details') }}</label>
                <p class="text-nowrap" id="employeeClassificationDetailsText"></p>
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document Category') }}</label>
                <p class="text-nowrap" id="docCategoryText"></p>
              </div>
              <div class="col-md-6">
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Document Number') }}</label>
                  <p class="text-nowrap" id="docNumberText"></p>
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Document Date') }}</label>
                  <p class="text-nowrap" id="docDateText"></p>
                </div>
                <div class="mb-1 document-view-section">

                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Full Name') }}</label>
                <p class="text-nowrap" id="employeeFullnameText"></p>
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Work Location') }}</label>
                <p class="text-nowrap" id="employeeWorkLocationText"></p>
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document Type') }}</label>
                <p class="text-nowrap" id="docTypeText"></p>
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document Name') }}</label>
                <p class="text-wrap" id="docNameText"></p>
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Description') }}</label>
                <p class="text-nowrap" id="docDescText"></p>
              </div>
            </div>
          </div>
          <div>
            <div class="mb-1">
              <label class="form-label">{{ lang('Approval Status') }}</label>
              <select class="form-select" name="approvalstatus" id="approvalDocumentStatus">
                <option value="null">{{ lang('Choose') }}</option>
                <option value="1">{{ lang('Accepted') }}</option>
                <option value="0">{{ lang('Rejected') }}</option>
              </select>
            </div>
            <div class="mb-1">
              <label class="form-label">{{ lang('Notes') }}</label>
              <textarea class="form-control" name="approvalcomment" id="approvalDocumentComment" oninput="this.value = this.value.toUpperCase()"></textarea>
            </div>
          </div>
          <div id="documentApprovalInfoSection" class="mt-4 d-none">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Status') }}</label>
                  <br>
                  <span id="documentStatusInfo"></span>
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Approved').'/'.lang('Rejected').' '.lang('by') }}</label>
                  <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentApprovalInfo">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Date') }}</label>
                  <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentDateInfo">
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Notes') }}</label>
                  <textarea class="form-control-plaintext pt-0" id="documentNotesInfo"></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="submit">{{ lang('Submit') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
