@extends('layouts.layoutMaster')
@section('title', lang('Manage Personal Documents'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  let identifyNumber = "{{ $identify_number }}";
  let identityNumber = "{{ $identity_number }}";

  console.log('ini KTP: ', identifyNumber);
  console.log('ini NRP: ', identityNumber);

  let dt_document;

  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  $(document).ready(function(){

    let filters = {
      documentCategoryId: null,
      documentTypeId: null,
      documentTypeSupportingId: null,
      documentApprovalStatus: null,
    };

    function hasActiveFilter() {
      return Object.values(filters).some(v => v);
    }

    $('#toggleFilterBtn').on('click', function () {
      const area = $('#filterDocumentArea');
      const icon = $('#filterIcon');

      if (hasActiveFilter()) {
        area.removeClass('d-none');
        icon.removeClass('fa-angle-down').addClass('fa-angle-up');
        return;
      }

      area.toggleClass('d-none');

      if (area.hasClass('d-none')) {
        icon.removeClass('fa-angle-up').addClass('fa-angle-down'); // area tertutup
      } else {
        icon.removeClass('fa-angle-down').addClass('fa-angle-up'); // area terbuka
      }
    });

    $('#documentCategory').change(function(){
      filters.documentCategoryId = $(this).val();
    });

    $('#documentType').change(function(){
      filters.documentTypeId = $(this).val();
    });

    $('#documentTypeSupporting').change(function(){
      filters.documentTypeSupportingId = $(this).val();
    });

    $('#documentApprovalStatus').change(function(){
      filters.documentApprovalStatus = $(this).val();
    });

    $('#documentCategory, #documentType, #documentTypeSupporting, #documentApprovalStatus').on('change', function(){
      loadPersonalDocument();
    });

    $('#documentCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/1e1d846660e051003dc76dd5385e19cf',
      callback: (response) => response.Data.filter(item => item.id >= 1 && item.id <= 5).map(function(item) {
        return {
        id: item.id,
        text: item.name,
        }
      })
    }));

    $('#documentCategory').change(function(){
      $('#documentType').val(null).trigger('change');
      $('#documentTypeSupporting').val(null).trigger('change');
      $('#documentType').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/' + $(this).val(),
        callback: (response) => response.Data.map(function(item) {
          return {
              id: item.type_id,
              text: item.type_name,
          }
        })
      }));
    });

    $('#documentType').change(function(){
      $('#documentTypeSupporting').val(null).trigger('change');
      $('#documentTypeSupporting').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/' + $(this).val() + '/0/1',
        callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
        })
      }));
    });

    $('#categoryDocument').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: $('#documentModal'),
      url: "{{ config('api.ema') }}" + '/1e1d846660e051003dc76dd5385e19cf',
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
        dropdownParent: $('#documentModal'),
        url: "{{ config('api.ema') }}" + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/' + $(this).val(),
        callback: (response) => response.Data.map(function(item) {
          return {
              id: item.type_id,
              text: item.type_name,
          }
        })
      }));
      $('#selectDocumentType').addClass('col-md-12').removeClass('col-md-6');
      if ($(this).val() == 1) { // pribadi
        $('#selectFamilyMember').hide();
        $('#selectDocumentCategory').addClass('col-md-12').removeClass('col-md-6');
        $('#selectDocumentType').addClass('col-md-12').removeClass('col-md-6');
        $('#familyMember').val(null).trigger('change');
        $('#selectEducationHistory').hide();
        $('#educationHistory').val(null).trigger('change');
        $('#typeDocument').val(null).trigger('change');
        $('#selectSupportingCategory').hide();
        $('#supportingCategory').val(null).trigger('change');
        $('#additionalDataSection').hide();
        $('#documentFormType').val('pribadi');
      } else if ($(this).val() == 2){ // keluarga
        $('#typeDocument').val(null).trigger('change');
        $.ajax({
          url: "{{ config('api.ema') }}" + '/9a01bca1e20f48f736f8238943518334/' + identityNumber + '/0/1',
          type: 'GET',
          success: function(families){
            if (families.length === 0) {
              const urlEmployeeData = '{{ route("employee-data.personal", ["identify_number" => $identify_number]) }}?form-id=5';
              Swal.fire({
                icon: 'warning',
                title: 'No Family Data',
                html: `
                  <p>{{ lang('Data not found. Family members can be added in the Employee Data menu') }}.</p>
                  <a href="` + urlEmployeeData + `" class="btn btn-maritime mt-3">
                    {{ lang('Employee Personal Data') }}
                  </a>
                `,
                showConfirmButton: false,
              });
              $('#documentModal').modal('hide');
            } else {
              $('#familyMember').select2(data_select2({
                placeholder: 'Select',
                dropdownParent: $('#documentModal'),
                url: "{{ config('api.ema') }}" + '/9a01bca1e20f48f736f8238943518334/' + identityNumber + '/0/1',
                callback: (response) => response.Data.map(function(item) {
                  return {
                  id: item.employee_family_id,
                  text: item.fullname_family,
                  }
                })
              }));
              $('#selectFamilyMember').show().addClass('col-md-6');
              $('#selectDocumentCategory').addClass('col-md-6').removeClass('col-md-12');
              $('#selectEducationHistory').hide();
              $('#educationHistory').val(null).trigger('change');
              $('#selectSupportingCategory').hide();
              $('#supportingCategory').val(null).trigger('change');
              $('#additionalDataSection').hide();
              $('#documentFormType').val('keluarga');
            }
          },
          error: function(err){
            Swal.fire({
              icon: 'error',
              title: 'Oops...',
              text: 'contact IT for support',
            });
          }
        })
      } else if ($(this).val() == 4){ // pendidikan
        $('#typeDocument').val(null).trigger('change');
        $.ajax({
          url: "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + identityNumber + '/0/0/0/1',
          type: 'GET',
          success: function(educations){
            if (educations.length === 0) {
              const urlEmployeeData = '{{ route("employee-data.personal", ["identify_number" => $identify_number]) }}?form-id=4';
              Swal.fire({
                icon: 'warning',
                title: 'No Education Data',
                html: `
                  <p>{{ lang('Data not found. Education history can be added in the Employee Data menu') }}.</p>
                  <a href="` + urlEmployeeData + `" class="btn btn-maritime mt-3">
                    {{ lang('Employee Personal Data') }}
                  </a>
                `,
                showConfirmButton: false,
              });
              $('#documentModal').modal('hide');
            } else {
              $('#educationHistory').select2(data_select2({
                placeholder: 'Select',
                dropdownParent: $('#documentModal'),
                url: "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + identityNumber + '/0/0/0/1',
                callback: (response) => response.Data.map(function(item) {
                  return {
                  id: item.education_history_id,
                  text: item.education_categories + ' - ' + item.school_name,
                  }
                })
              }));
              $('#selectEducationHistory').show().addClass('col-md-6');
              $('#selectDocumentCategory').addClass('col-md-6').removeClass('col-md-12');
              $('#selectFamilyMember').hide();
              $('#familyMember').val(null).trigger('change');
              $('#selectSupportingCategory').hide();
              $('#supportingCategory').val(null).trigger('change');
              $('#selectDocumentType').addClass('col-md-12').removeClass('col-md-6');
              $('#additionalDataSection').hide();
              $('#documentFormType').val('pendidikan');
            }
          },
          error: function(err){
            Swal.fire({
              icon: 'error',
              title: 'Oops...',
              text: 'contact IT for support',
            });
          }
        })
      } else if ($(this).val() == 5){ // penunjang
        $('#typeDocument').val(null).trigger('change');
        $('#typeDocument').change(function(){
          $('#supportingCategory').select2(data_select2({
            placeholder: 'Select',
            dropdownParent: $('#documentModal'),
            url: "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/' + $(this).val() + '/0/1',
            callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.id,
                  text: item.name,
              }
            })
          }));
        });
        $('#selectDocumentCategory').addClass('col-md-12').removeClass('col-md-6');
        $('#selectDocumentType').addClass('col-md-6').removeClass('col-md-12');
        $('#selectSupportingCategory').show().addClass('col-md-6').removeClass('col-md-12');
        $('#selectEducationHistory').hide();
        $('#educationHistory').val(null).trigger('change');
        $('#selectFamilyMember').hide();
        $('#familyMember').val(null).trigger('change');
        $('#additionalDataSection').show();
        $('#documentFormType').val('penunjang');
      }
    });

    $('#add-document').click(function(){
      $('#formDocumentPersonal')[0].reset();
      $('#categoryDocument').val(null).trigger('change');
      $('#typeDocument').val(null).trigger('change');
      $('#familyMember').val(null).trigger('change');
      $('#educationHistory').val(null).trigger('change');
      $('#supportingCategory').val(null).trigger('change');
      $('#selectFamilyMember').hide();
      $('#selectEducationHistory').hide();
      $('#selectSupportingCategory').hide();
      $('#additionalDataSection').hide();
      $('#selectDocumentCategory').addClass('col-md-12').removeClass('col-md-6');
      $('#selectDocumentType').addClass('col-md-12').removeClass('col-md-6');
      $('#nameDocument').val('');
      $('#descriptionDocument').val('');
      $('#numberDocument').val('');
      $('#documentDate').val('');
      $('#urlDocument').val('');
      $('#urlDocument').val(null);
      $('#activityName').val('');
      $('#activityDetail').val('');
      $('#activityStartDate').val('');
      $('#activityEndDate').val('');
      $('#documentModal').modal('show');
    });

    function buildSecondRequest(type, documentId) {
      switch (type) {
        case "pribadi":
          return {
            url: "{{ config('api.ema') }}" + '/bcd2f602ab8d9caa0bb79dea794f62f2', // CreateEmployeePersonalDoc
            payload: {
              employeeidentitynumber: $('#employeeIdentityNumber').val(),
              documentid: documentId
            }
          };
        case "keluarga":
          return {
            url: "{{ config('api.ema') }}" + '/9b771f92c1d4e3c6a51bf31bd6d500d2', // CreateFamilyDoc
            payload: {
              documentid: documentId,
              family_id: $('#familyMember').val()
            }
          };
        case "pendidikan":
          return {
            url: "{{ config('api.ema') }}" + '/26618ee2388a4805474c40963ded90d7', // CreateEducationDoc
            payload: {
              educationid: $('#educationHistory').val(),
              documentid: documentId
            }
          };
        case "penunjang":
        return {
          url: "{{ config('api.ema') }}" + '/cd6ee587a37bbe21342eebbb4a4e7325', // CreateEmployeeSupportingDoc
          payload: {
            employeeidentitynumber: $('#employeeIdentityNumber').val(),
            documentid: documentId,
            supportingtypeid: $('#supportingCategory').val(),
            programname: $('#activityName').val(),
            programdescription: $('#activityDetail').val(),
            startdate: $('#activityStartDate').val(),
            enddate: $('#activityEndDate').val()
          }
        };
        default:
          throw new Error("Unknown document type: " + type);
      }
    }

    $('#formDocumentPersonal').on('submit', async function (e) {
      e.preventDefault();
      const documentFormType = $('#documentFormType').val();

      Swal.fire({
        title: 'Saving...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
      });

      try {
        // CreateDocumentEmployeePersonal
        const mainUrl = "{{ config('api.ema') }}" + '/852691340a60f4cf23c00d3b8a2ea007';
        const mainForm = new FormData();
        mainForm.append('documentcategoryid', $('#categoryDocument').val());
        mainForm.append('identitynumber', $('#employeeIdentityNumber').val());
        mainForm.append('documenttypeid', $('#typeDocument').val());
        mainForm.append('detailname', $('#nameDocument').val());
        mainForm.append('description', $('#descriptionDocument').val());
        mainForm.append('letternumber', $('#numberDocument').val());
        mainForm.append('documentdate', $('#documentDate').val());
        if ($('#urlDocument')[0].files.length > 0) {
          mainForm.append('url', $('#urlDocument')[0].files[0]);
        }

        const mainResponse = await $.ajax({
          method: "POST",
          url: mainUrl,
          processData: false,
          contentType: false,
          data: mainForm
        });

        const documentId = mainResponse.id;

        // Second Request based on documentFormType
        const { url: secondUrl, payload: secondPayload } = buildSecondRequest(documentFormType, documentId);
        await $.ajax({
          method: "POST",
          url: secondUrl,
          data: secondPayload
        });

        Swal.fire({
          icon: 'success',
          title: 'Success',
          text: 'Document saved successfully.'
        });

        $('#documentModal').modal('hide');
        loadPersonalDocument();
      } catch (error) {
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: error.responseJSON?.message || 'An error occurred while saving the document.'
        });
      }
    });

    function loadPersonalDocument(){
      showLoading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/20764598aa9148dd2e81dff88ab7e247/' + identityNumber + '/'
        + (filters.documentCategoryId || 0) + '/'
        + (filters.documentTypeId || 0) + '/'
        + (filters.documentTypeSupportingId || 0) + '/'
        + (filters.documentApprovalStatus || null),
        type: 'GET',
        success: function(res){
          hideLoading();
          const data = res.Data;
          if (!dt_document) {
            dt_document = $('#documentPersonalTable').DataTable({
              data: data,
              columns: [
                { title: "{{ lang('Document Category') }}", data: 'category_name' },
                { title: "{{ lang('Type') }}", data: 'type_name' },
                { title: "{{ lang('Document Name') }}", data: null,
                  render: function(data, type, row){
                    return row.detail_name || '-';
                  }
                },
                {
                  title: "{{ lang('Document Date') }}",
                  data: 'document_date',
                  render: function(data) {
                    return data ? new Date(data).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '';
                  }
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
                  title: "{{ lang('Action') }}",
                  data: null,
                  render: function(data, type, row) {
                    const documentJSON = encodeURIComponent(JSON.stringify(row));
                    return `
                    <div class="d-flex justify-content-center">
                      <a class="btn" href="${row.url}" data-fancybox><i class="text-secondary fa-solid fa-file"></i></a>
                      <button class="btn px-0 detail-document" data-document='${documentJSON}' data-bs-toggle="tooltip"
                        title="{{ lang('Detail') }}">
                          <i class="text-info fas fa-info-circle"></i>
                      </button>
                    </div>
                    `;
                  }
                }
              ],
              responsive: true,
              order: [[0, 'desc']],
            });
          } else {
            dt_document.clear();
            dt_document.rows.add(data);
            dt_document.draw();
          }

        },
        error: function(err){
          hideLoading();
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'contact IT for support',
          });
        }
      });
    }

    $(document).on('click', '.detail-document', function(){
      const encoded = $(this).data('document');
      const documentData = JSON.parse(decodeURIComponent(encoded));
      console.log(documentData);
      $('#employeeIdentifyNumberText').text(documentData.identify_number || '-');
      $('#employeeClassificationDetailsText').text(documentData.employment_status_name || '-');
      $('#employeeFullnameText').text(documentData.fullname || '-');
      $('#employeeWorkLocationText').text(documentData.work_location_name || '-');
      $('#docCategoryText').text(documentData.category_name || '-');
      $('#docTypeText').text(documentData.type_name || '-');
      $('#docNameText').text(documentData.detail_name || '-');
      $('#docNumberText').text(documentData.letter_number || '-');
      $('#docDateText').text(documentData.document_date ? new Date(documentData.document_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-');
      $('#docDescText').text(documentData.description || '-');
      if (documentData.url) {
        const viewContent = `
            <label class="form-label fw-bold">{{ lang('Document View') }}</label><br>
            <a href="${documentData.url}" data-fancybox class="btn btn-maritime">
                <i class="fa-solid fa-eye me-2"></i>{{ lang('View Document') }}
            </a>
        `;

        $('.document-view-section').html(viewContent);
      } else {
        $('.document-view-section').html('');
      }
      if (documentData.approval_final_status === null) {
        $('#documentStatusInfo').html('<span class="badge bg-secondary">{{ lang("Proposed") }}</span>');
      } else if (documentData.approval_final_status == 1) {
        $('#documentStatusInfo').html('<span class="badge bg-success">{{ lang("Approved") }}</span>');
      } else if (documentData.approval_final_status == 0) {
        $('#documentStatusInfo').html('<span class="badge bg-danger">{{ lang("Rejected") }}</span>');
      }
      $('#documentApprovalInfo').val(documentData.approval_final_by || '-');
      $('#documentDateInfo').val(documentData.approval_final_date ? new Date(documentData.approval_final_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-');
      $('#documentNotesInfo').val(documentData.approval_final_comment || '-');
      $('#detailDocumentModal').modal('show');
    });

    loadPersonalDocument();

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
  <div class="card-header">
    <h5 class="card-title">{{ lang('Manage Personal Documents') }}</h5>
  </div>
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-baseline">
      <button class="btn btn-secondary" id="toggleFilterBtn">{{ lang('Filter') }} <i id="filterIcon" class="ms-1 fa-solid fa-angle-down"></i></button>
      <button class="btn btn-maritime" id="add-document">{{ lang('Add Document') }}</button>
    </div>
    <div class="d-none bg-light p-3 rounded mt-3" id="filterDocumentArea">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Document Category') }}</label>
          <select class="form-select" id="documentCategory"></select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Document Type') }}</label>
          <select class="form-select" id="documentType"></select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Type Supporting') }}</label>
          <select class="form-select" id="documentTypeSupporting"></select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">{{ lang('Approval Status') }}</label>
          <select class="form-select" id="documentApprovalStatus">
            <option value="">{{ lang('Select') }}</option>
            <option value="1">{{ lang('Accepted') }}</option>
            <option value="0">{{ lang('Rejected') }}</option>
          </select>
        </div>
      </div>
    </div>
    <div class="card-datatable text-nowrap">
      <table class="table table-bordered" id="documentPersonalTable">
        <thead class="table-maritime"></thead>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="documentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Add Document') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formDocumentPersonal">
        @csrf
        <input type="text" hidden id="documentFormType">
        <input type="text" hidden name="identifynumber" id="employeeIdentifyNumber" value="{{ $identify_number }}">
        <input type="text" hidden name="identitynumber" id="employeeIdentityNumber" value="{{ $identity_number }}">
        <div class="modal-body">
          <div class="row">
            <div class="mb-3 col-md-12" id="selectDocumentCategory">
              <label class="form-label">{{ lang('Document Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="documentcategoryid" id="categoryDocument"></select>
            </div>
            <div class="mb-3" id="selectFamilyMember" style="display: none;">
              <label class="form-label">{{ lang('Family Member') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="familyid" id="familyMember"></select>
            </div>
            <div class="mb-3" id="selectEducationHistory" style="display: none;">
              <label class="form-label">{{ lang('Education History') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="educationid" id="educationHistory"></select>
            </div>
            <div class="mb-3" id="selectDocumentType">
              <label class="form-label">{{ lang('Document Type') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="documenttypeid" id="typeDocument"></select>
            </div>
            <div class="mb-3" id="selectSupportingCategory" style="display: none;">
              <label class="form-label">{{ lang('Supporting Category') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="supportingtypeid" id="supportingCategory"></select>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="letternumber" id="numberDocument" oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Name') }} <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="detailname" id="nameDocument" oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
              <input type="date" class="form-control" name="documentdate" id="documentDate">
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Description') }}</label>
              <textarea class="form-control" name="description" id="descriptionDocument" rows="5" oninput="this.value = this.value.toUpperCase()"></textarea>
            </div>
            <div class="border border-3 border-dark rounded-3 p-3 mb-3" id="additionalDataSection" style="display: none;">
              <h5>{{ lang('Additional Data') }}</h5>
              <div class="mb-3">
                <label class="form-label">{{ lang('Activity Name') }} <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="programname" id="activityName" oninput="this.value = this.value.toUpperCase()">
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Activity Detail') }}</label>
                <textarea class="form-control" name="programdescription" id="activityDetail" rows="5" oninput="this.value = this.value.toUpperCase()"></textarea>
              </div>
              <div class="row">
                <div class="mb-3 col-md-6">
                  <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="startdate" id="activityStartDate">
                </div>
                <div class="mb-3 col-md-6">
                  <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="enddate" id="activityEndDate">
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Upload') }} <span class="text-danger">*</span></label>
              <input type="file" class="form-control" name="url" id="urlDocument">
            </div>
            <div class="mb-3">
              <small><i>{{ lang('Document formats are') }} jpg, jpeg, png, pdf, docx, doc {{ lang('and the maximum size per document is ') }} 2MB</i></small>
            </div>
          </div>
          </div>
        <div class="modal-footer">
          <button class="btn btn-maritime" type="submit">{{ lang('Submit') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="detailDocumentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Document Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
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
        <div class="row border-top border-2 mt-3 pt-3">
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

