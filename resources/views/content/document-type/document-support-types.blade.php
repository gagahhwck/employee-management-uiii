@extends('layouts.layoutMaster')

@section('title', 'Manage Document Types')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>

$(document).ready(function() {
  let dt_category;
  let dt_type;
  let filters = {
    documentcategory: '',
    documentsupporttype: '',
    activestatus: ''
  };

  function showLoading() {
    $('#loadingOverlay').fadeIn(200);
  }

  function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
  }

  function fetchSupportingCategories() {
    let url = "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/' + (filters.documentcategory || 0) + '/0/' + (filters.activestatus || null);
    return $.getJSON(url);
  }

  function fetchSupportingTypes() {
    let url = "{{ config('api.ema') }}" + '/01cddede390fe09a46d99d888af1df8a/' + (filters.documentsupporttype || 0) + '/' + (filters.activestatus || null);
    return $.getJSON(url);
  }

  function initDataPage(){
    showLoading();
    Promise.allSettled([
      fetchSupportingCategories(),
      fetchSupportingTypes()
    ]).then(results => {
      if (results[0].status === 'fulfilled') {
        renderSupportingCategories(results[0].value.Data);
      } else {
        console.warn('Lecturer gagal diambil:', results[0].reason);
      }

      if (results[1].status === 'fulfilled') {
        renderSupportingTypes(results[1].value.Data);
      } else {
        console.warn('Tipe gagal diambil:', results[1].reason);
      }
    }).finally(() => {
      hideLoading();
    });
  }

  function renderSupportingCategories(category){
    dt_category = initDataTable('#categoryTable', category || []);
  }

  function renderSupportingTypes(type){
    dt_type = initDataTable('#typeTable', type || []);
  }

  function initDataTable(selector, data) {
    const defaultOrderMap = {
      '#categoryTable': [[0, 'asc']],
    };

    const columnMap = {
      '#categoryTable': [
        { data: 'document_type_name',
          title: '{{ lang("Document Type") }}'
        },
        { data: 'name',
          title: '{{ lang("Supporting Category") }}'
        },
        {
          data: 'created_at',
          title: '{{ lang("Input Date") }}',
          render: function (data, type, row) {
            if (data) {
              const date = new Date(data);
              return date.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
              });
            }
            return '';
          }
        },
        {
          data: 'active_status',
          title: '{{ lang("Active Status") }}',
          className: 'text-center',
          render: function (data, type, row) {
            if (data === '0') {
              return '<span class="badge bg-danger"><i class="fa fa-times"></i></span>';
            } else if (data == '1') {
              return '<span class="badge bg-success"><i class="fa fa-check"></i></span>';
            }
          }
        },
        {
          data: null,
          title: '{{ lang("Action") }}',
          render: function (data, type, row) {
            const categoryJSON = encodeURIComponent(JSON.stringify(row));
            return `
              <button type="button" class="btn btn-category-edit"
                      data-category="${categoryJSON}">
                <i class="text-warning fa-solid fa-pen-to-square"></i>
              </button>
            `;
          }
        }
      ],
      '#typeTable': [
        { data: 'supporting_category_name', title: '{{ lang("Supporting Category") }}' },
        { data: 'name', title: '{{ lang("Supporting Type") }}' },
        {
          data: 'created_at',
          title: '{{ lang("Input Date") }}',
          render: function (data, type, row) {
            if (data) {
              const date = new Date(data);
              return date.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
              });
            }
            return '';
          }
        },
        {
          data: 'active_status',
          title: '{{ lang("Active Status") }}',
          className: 'text-center',
          render: function (data, type, row) {
            if (data === '0') {
              return '<span class="badge bg-danger"><i class="fa fa-times"></i></span>';
            } else if (data == '1') {
              return '<span class="badge bg-success"><i class="fa fa-check"></i></span>';
            }
          }
        },
        {
          data: null,
          title: '{{ lang("Action") }}',
          render: function (data, type, row) {
            const typeJSON = encodeURIComponent(JSON.stringify(row));
            return `
              <button type="button" class="btn btn-type-edit"
                      data-type="${typeJSON}">
                <i class="text-warning fa-solid fa-pen-to-square"></i>
              </button>
            `;
          }
        }
      ]
    };

    const order = defaultOrderMap[selector] || [[0, 'asc']];
    const columns = columnMap[selector] || [];

    let table;
    if (!$.fn.DataTable.isDataTable(selector)) {
      table = $(selector).DataTable({
        autoWidth: true,
        data: data,
        columns: columns,
        order: order,
        dom: '<<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0">><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        displayLength: 10,
        lengthMenu: [10, 25, 50, 75, 100],
        responsive: {
          details: {
            display: $.fn.dataTable.Responsive.display.modal({
              header: function (row) {
                const data = row.data();
                return 'Details of ' + (data['fullname'] ?? '');
              }
            }),
            type: 'column',
            renderer: function (api, rowIdx, columns) {
              const data = $.map(columns, function (col) {
                return col.title !== ''
                  ? `<tr data-dt-row="${col.rowIndex}" data-dt-column="${col.columnIndex}">
                      <td>${col.title}:</td>
                      <td>${col.data}</td>
                    </tr>`
                  : '';
              }).join('');
              return data ? $('<table class="table"/><tbody />').append(data) : false;
            }
          }
        }
      });
    } else {
      table = $(selector).DataTable();
      table.clear();
      if (Array.isArray(data) && data.length) {
          table.rows.add(data);
      }
      table.draw();
    }

    return table;
  }

  $('#documentType').select2(data_select2({
    placeholder: 'Select',
    url: "{{ config('api.ema') }}" + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/5', // GetDocumentType
    callback: (response) => response.Data.map(function (item) {
      return {
        id: item.type_id,
        text: item.type_name
      };
    })
  }));

  $('#supportingCategory').select2(data_select2({
    placeholder: 'Select',
    url: "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/0/0/1', // GetSupportingCategories
    callback: (response) => response.Data.map(function (item) {
      return {
        id: item.id,
        text: item.name
      };
    })
  }));

  $('#supporting-category2').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: $('#supportingTypeModal'),
    url: "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/0/0/1', // GetSupportingCategories
    callback: (response) => response.Data.map(function (item) {
      return {
        id: item.id,
        text: item.name
      };
    })
  }));

  $('#supportingCategory').select2(data_select2({
    placeholder: 'Select',
    url: "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/0/0/1', // GetSupportingCategories
    callback: (response) => response.Data.map(function (item) {
      return {
        id: item.id,
        text: item.name
      };
    })
  }));

  $('#document-category').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: $('#supportingCategoryModal'),
    url: "{{ config('api.ema') }}" + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/5', // GetDocumentType
    callback: (response) => response.Data.map(function (item) {
      return {
        id: item.type_id,
        text: item.type_name
      };
    })
  }));

  $('#documentType').on('change', function() {
    filters.documentcategory = $(this).val();
    initDataPage();
  });

  $('#supportingCategory').on('change', function() {
    filters.documentsupporttype = $(this).val();
    initDataPage();
  });

  $('#add-category').on('click', function() {
    $('#supportingCategoryModalTitle').text('{{ lang("Add Supporting Category") }}');
    $('#supportingCategoryId').val('');
    $('#document-category').val(null).trigger('change');
    $('#supporting-category').val('');
    $('#supporting-category-description').val('');
    $('#supporting-category-status').val('');
    $('#formModeCategory').val('add');
    $('.btn-category-save').text('{{ lang("Add") }}').addClass('btn-maritime').removeClass('btn-primary');
    $('#supportingCategoryModal').modal('show');
  });

  $('#add-type').on('click', function() {
    $('#supportingTypeModalTitle').text('{{ lang("Add Supporting Type") }}');
    $('#supportingTypeId').val('');
    $('#supporting-category2').val(null).trigger('change');
    $('#supporting-type').val('');
    $('#supporting-type-description').val('');
    $('#supporting-type-status').val('');
    $('#formModeType').val('add');
    $('.btn-category-save').text('{{ lang("Add") }}').addClass('btn-maritime').removeClass('btn-primary');
    $('#supportingTypeModal').modal('show');
  });

  $(document).on('click', '.btn-type-edit', function() {
    const typeData = JSON.parse(decodeURIComponent($(this).data('type')));
    $('#supportingTypeModalTitle').text('{{ lang("Edit Supporting Type") }}');
    $('#supportingTypeId').val(typeData.id);
    $('#supporting-category2').append(new Option(typeData.supporting_category_name, typeData.supporting_category_id, true, true)).trigger('change');
    $('#supporting-type').val(typeData.name);
    $('#supporting-type-description').val(typeData.description);
    $('#supporting-type-status').val(typeData.active_status);
    $('#formModeType').val('edit');
    $('.btn-type-save').text('{{ lang("Save Changes") }}').addClass('btn-warning').removeClass('btn-maritime');
    $('#supportingTypeModal').modal('show');
  });

  $(document).on('click', '.btn-category-edit', function() {
    const categoryData = JSON.parse(decodeURIComponent($(this).data('category')));
    $('#supportingCategoryModalTitle').text('{{ lang("Edit Supporting Category") }}');
    $('#supportingCategoryId').val(categoryData.id);
    $('#document-category').append(new Option(categoryData.document_type_name, categoryData.document_type_id, true, true)).trigger('change');
    $('#supporting-category').val(categoryData.name);
    $('#supporting-category-description').val(categoryData.description);
    $('#supporting-category-status').val(categoryData.active_status);
    $('#formModeCategory').val('edit');
    $('.btn-category-save').text('{{ lang("Save Changes") }}').addClass('btn-warning').removeClass('btn-maritime');
    $('#supportingCategoryModal').modal('show');
  });

  $('#formSupportCategory').on('submit', function(e){
    e.preventDefault();
    const formModeCategory = $('#formModeCategory').val();
    const urlCategory = formModeCategory === 'add' ? "{{ config('api.ema') }}" + '/b1d1a693a48a25c7f99edf99cbc89403' // CreateSupportingCategory
      : "{{ config('api.ema') }}" + '/b2b8154fb51b8f7650e8c4d53091c421'; // UpdateSupportingCategory
    let formData = {
      name: $('#supporting-category').val(),
      description: $('#supporting-category-description').val(),
      documenttypeid: $('#document-category').val(),
      activestatus: $('#supporting-category-status').val()
    };

    if (formModeCategory === 'edit') {
      formData.id = $('#supportingCategoryId').val();
    }

    showLoading();
    $.ajax({
      url: urlCategory,
      type: 'POST',
      dataType: 'json',
      data: formData,
      success: function(res) {
        hideLoading();
        toastr.success(res.message);
        $('#supportingCategoryModal').modal('hide');
        initDataPage();
      },
      error: function(err) {
        hideLoading();
        toastr.error(err.responseJSON ? err.responseJSON.message : "{{ lang('Failed to save document type') }}");
      }
    });
  });

  $('#formSupportType').on('submit', function(e){
    e.preventDefault();
    const formModeType = $('#formModeType').val();
    const urlCategory = formModeType === 'add' ? "{{ config('api.ema') }}" + '/3dee9510c2617e01b15c37f96b9b0f2c' // CreateSupportingType
      : "{{ config('api.ema') }}" + '/5c87f8a6d498d3301e7ed6405ee9a6c7'; // UpdateSupportingType
    let formData = {
      name: $('#supporting-type').val(),
      description: $('#supporting-type-description').val(),
      supportingcategoryid: $('#supporting-category2').val(),
      activestatus: $('#supporting-type-status').val()
    };

    if (formModeType === 'edit') {
      formData.id = $('#supportingTypeId').val();
    }

    showLoading();
    $.ajax({
      url: urlCategory,
      type: 'POST',
      dataType: 'json',
      data: formData,
      success: function(res) {
        hideLoading();
        toastr.success(res.message);
        $('#supportingTypeModal').modal('hide');
        initDataPage();
      },
      error: function(err) {
        hideLoading();
        toastr.error(err.responseJSON ? err.responseJSON.message : "{{ lang('Failed to save document type') }}");
      }
    });
  });

  initDataPage();
});
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Documents') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('employee-document.document-support-types') }}">{{ lang('Manage Supporting Document Types') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
    <h5 class="mb-0">{{ lang('Manage Supporting Document Types') }}</h5>
  </div>
  <ul class="nav nav-tabs tabs-line" role="tablist">
    <li class="nav-item">
      <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-category" aria-controls="nav-category" aria-selected="true">{{ lang('Category') }}</button>
    </li>
    <li class="nav-item">
      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#nav-type" aria-controls="nav-type" aria-selected="false">{{ lang('Type') }}</button>
    </li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" id="nav-category" role="tabpanel">
      <div class="d-flex justify-content-between align-items-end">
        <div style="min-width: 250px;">
          <label class="form-label">{{ lang('Document Type') }}</label>
          <select class="form-select" name="documentType" id="documentType"></select>
        </div>
        <button class="btn-maritime ms-3" id="add-category">
          <i class="fas fa-plus"></i> {{ lang('Add Data') }}
        </button>
      </div>
      <div class="card-datatable table-responsive pt-0">
        <table class="datatables-basic table table-bordered" id="categoryTable">
          <thead class="table-maritime">
          </thead>
        </table>
      </div>
    </div>
    <div class="tab-pane fade" id="nav-type" role="tabpanel">
      <div class="d-flex justify-content-between align-items-end">
        <div style="min-width: 250px;">
          <label class="form-label">{{ lang('Supporting Category') }}</label>
          <select class="form-select" name="supportingCategory" id="supportingCategory"></select>
        </div>
        <button class="btn-maritime ms-3" id="add-type">
          <i class="fas fa-plus"></i> {{ lang('Add Data') }}
        </button>
      </div>
      <div class="card-datatable table-responsive pt-0">
        <table class="datatables-basic table table-bordered" id="typeTable">
          <thead class="table-maritime">
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="supportingCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="supportingCategoryModalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formSupportCategory">
        @csrf
        <input type="text" id="supportingCategoryId" name="supportingCategoryId" hidden>
        <input type="text" id="formModeCategory" hidden>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Document Category') }}</label>
            <select class="form-select" name="documenttypeid" id="document-category"></select>
          </div>
          <div class="mb-3">
            <label for="supportingCategory" class="form-label">{{ lang('Supporting Category') }}</label>
            <input type="text" id="supporting-category" name="supportingCategory" class="form-control" placeholder="{{ lang('Supporting Category') }}" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-3">
            <label for="supportingCategoryDescription" class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" name="supportingCategoryDescription" id="supporting-category-description"  oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="mb-3">
            <label for="supportingCategoryDescription" class="form-label">{{ lang('Status Active') }}</label>
            <select name="activestatus" id="supporting-category-status" class="form-select">
              <option value="">{{ lang('Select Status') }}</option>
              <option value="1">{{ lang('Active') }}</option>
              <option value="0">{{ lang('Inactive') }}</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-type-save"></button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="supportingTypeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="supportingTypeModalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formSupportType">
        @csrf
        <input type="text" id="supportingTypeId" name="supportingTypeId" hidden>
        <input type="text" id="formModeType" hidden>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Supporting Category') }}</label>
            <select class="form-select" name="" id="supporting-category2"></select>
          </div>
          <div class="mb-3">
            <label for="supportingType" class="form-label">{{ lang('Supporting Type') }}</label>
            <input type="text" id="supporting-type" name="supportingType" class="form-control" placeholder="{{ lang('Supporting Type') }}" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-3">
            <label for="supportingTypeDescription" class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" name="supportingTypeDescription" id="supporting-type-description"  oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="mb-3">
            <label for="supportingTypeDescription" class="form-label">{{ lang('Status Active') }}</label>
            <select name="activestatus" id="supporting-type-status" class="form-select">
              <option value="">{{ lang('Select Status') }}</option>
              <option value="1">{{ lang('Active') }}</option>
              <option value="0">{{ lang('Inactive') }}</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{  lang('Close') }}</button>
          <button type="submit" class="btn btn-category-save"></button>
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

