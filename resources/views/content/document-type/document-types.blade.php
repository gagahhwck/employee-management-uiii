@extends('layouts.layoutMaster')

@section('title', 'Manage Document Types')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-script')
<script>
let filters = {
  documentCategory: null,
};
let dt_documentType;
function showLoading() {
  $('#loadingOverlay').fadeIn(200);
}

function hideLoading() {
  $('#loadingOverlay').fadeOut(200);
}

function loadDocumentTypeTable() {
  showLoading();
  $.ajax({
    url: "{{ config('api.ema') }}" + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/'
    + (filters.documentCategory || 0),
    type: 'GET',
    dataType: 'json',
    success: function(res){
      hideLoading();
      const data = res.Data;
      if (!dt_documentType) {
        dt_documentType = $('#documentTypeTable').DataTable({
          data: data,
          columns: [
            { title: "{{ lang('Document Category') }}", data: 'category_name' },
            { title: "{{ lang('Document Type') }}", data: 'type_name' },
            { title: "{{ lang('Input Date') }}", data: 'created_at', render: function(data) {
                const date = new Date(data);
                const months = [
                  'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                const day = String(date.getDate()).padStart(2, '0');
                const month = months[date.getMonth()];
                const year = date.getFullYear();
                const hour = String(date.getHours()).padStart(2, '0');
                const minute = String(date.getMinutes()).padStart(2, '0');
                const second = String(date.getSeconds()).padStart(2, '0');

                return `${day} ${month} ${year} ${hour}:${minute}:${second}`;
              }
            },
            {
              title: "{{ lang('Actions') }}",
              data: null,
              render: function(data, type, row) {
                const documentTypeJSON = encodeURIComponent(JSON.stringify(row));
                return `
                  <button class="btn btn-edit-type" data-type="${documentTypeJSON}"><i class="text-warning fas fa-pen-to-square"></i></button>
                `;
              }
            }
          ],
          responsive: true,
          order: [[0, 'asc']],
        });
      } else {
        dt_documentType.clear().rows.add(data).draw();
      }
    },
    error: function(err){
      hideLoading();
      toastr.error("{{ lang('Failed to load document types') }}");
    }
  });
}

$(document).ready(function() {
  hideLoading();
  loadDocumentTypeTable();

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

  $('#documentCategory').on('change', function() {
    filters.documentCategory = $(this).val();
    loadDocumentTypeTable();
  });

  $('#document-category').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: $('#documentTypeModal'),
    url: "{{ config('api.ema') }}" + '/1e1d846660e051003dc76dd5385e19cf',
    callback: (response) => response.Data.map(function(item) {
        return {
          id: item.id,
          text: item.name,
        }
    })
  }));

  $('#btn-add-type').on('click', function() {
    $('#title-type').text("{{ lang('Add Document Type') }}");
    $('#document-type-id').val('');
    $('#document-category').val(null).trigger('change');
    $('#document-type-name').val('');
    $('#document-type-desc').val('');
    $('#formMode').val('add');
    $('.btn-type').text("{{ lang('Add') }}").addClass('btn-maritime').removeClass('btn-warning');
    $('#documentTypeModal').modal('show');
  });

  $(document).on('click', '.btn-edit-type', function() {
    const typeData = $(this).data('type');
    const documentType = JSON.parse(decodeURIComponent(typeData));
    $('#title-type').text("{{ lang('Edit Document Type') }}");
    $('#document-type-id').val(documentType.type_id);
    $('#document-category').append(new Option(documentType.category_name, documentType.category_id, true, true)).trigger('change');
    $('#document-type-name').val(documentType.type_name);
    $('#document-type-desc').val(documentType.description);
    $('#formMode').val('edit');
    $('.btn-type').text("{{ lang('Update') }}").addClass('btn-warning').removeClass('btn-maritime');
    $('#documentTypeModal').modal('show');
  });

  $('#form-document-type').on('submit', function(e) {
    e.preventDefault();
    const formMode = $('#formMode').val();

    const url = formMode === 'add'
      ? "{{ config('api.ema') }}/2cdad01d71e88b092ad223449ff33e8f"
      : "{{ config('api.ema') }}/fd1394d9a3bbfcdfc35396e39472e967";

    // base data
    let formData = {
      categoryid: $('#document-category').val(),
      typename: $('#document-type-name').val(),
      description: $('#document-type-desc').val(),
    };

    // kalau edit -> tambahkan id
    if (formMode === 'edit') {
      formData.id = $('#document-type-id').val();
    }

    showLoading();
    $.ajax({
      url: url,
      type: 'POST',
      dataType: 'json',
      data: formData,
      success: function(res) {
        hideLoading();
        toastr.success(res.message);
        $('#documentTypeModal').modal('hide');
        loadDocumentTypeTable();
      },
      error: function(err) {
        hideLoading();
        toastr.error(err.responseJSON ? err.responseJSON.message : "{{ lang('Failed to save document type') }}");
      }
    });
  });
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
      <a href="{{ route('employee-document.document-types') }}">{{ lang('Manage Document Types') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between">
    <h5 class="card-title">{{ lang('Manage Document Types') }}</h5>
    <button class="btn btn-maritime" id="btn-add-type"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</button>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-3 mb-3">
        <label class="form-label">{{ lang('Document Category') }}</label>
        <select class="form-select" id="documentCategory"></select>
      </div>
    </div>
    <div class="card-datatable table-responsive pt-0">
      <table class="datatables-basic table table-bordered" id="documentTypeTable">
        <thead class="table-maritime">
        </thead>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="documentTypeModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-type"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-document-type">
        @csrf
        <input type="hidden" id="document-type-id" name="id">
        <input type="hidden" id="formMode">
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">{{ lang('Document Category') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="categoryid" id="document-category"></select>
          </div>
            <div class="mb-2">
            <label class="form-label"></label>{{ lang('Document Type Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="typename" id="document-type-name" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="description" id="document-type-desc" oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-type" type="submit"></button>
          </div>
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


