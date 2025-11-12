@extends('layouts.layoutMaster')

@section('title', 'Manage Document Types')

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
  $('document').ready(function(){
    $('.searching').change(function(){
      let search = $(this).val();
      let url = "{{ route('employee-document.document-types') }}";
      if (search) {
        url += '?q=' + search;
      }
      window.location.href = url;
    })

    $('.add-type').click(function(){
      $('#title-type').text(`{{ lang('Add Document Type') }}`);
      $('.btn-type').text(`{{ lang('Save') }}`);
      $('#document-type-id').val('');
      $('#document-category').html('');
      $('#document-type-name').val('');
      $('#document-type-desc').val('');
      $('#document-type-method').val('POST');
      $('#document-endpoint').val("{{ config('api.ema') }}" + '/2cdad01d71e88b092ad223449ff33e8f');
    });

    $('.edit-type').click(function(){
      $('#title-type').text(`{{ lang('Edit Document Type') }}`);
      $('.btn-type').text(`{{ lang('Update') }}`);
      $('#document-category').html(`<option value=`+$(this).data('document_category_id')+` selected>`+$(this).data('document_category_name')+`</option>`);
      $('#document-type-name').val($(this).data('document_type'));
      $('#document-type-desc').val($(this).data('desc'));
      $('#document-type-id').val($(this).data('type_id'));
      $('#document-type-method').val('POST');
      $('#document-endpoint').val("{{ config('api.ema') }}" + '/fd1394d9a3bbfcdfc35396e39472e967');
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

    $('#form-document-type').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formType = new FormData();
      formType.append('id', $('#document-type-id').val() ?? '');
      formType.append('categoryid', $('#document-category').val());
      formType.append('typename', $('#document-type-name').val());
      formType.append('description', $('#document-type-desc').val());
      formType.append('_method', $('#document-type-method').val());
      loading();
      $.ajax({
        url: $('#document-endpoint').val(),
        type: 'POST',
        data: formType,
        processData: false,
        contentType: false,
        success: function(response){
          Swal.close();
          if ($('#document-type-method').val() == 'POST') {
            Swal.fire({
              position: "center",
              icon: "success",
              title: response.message,
              showConfirmButton: false,
              timer: 1500
            });
          } else {
            Swal.fire({
              position: "center",
              icon: "warning",
              title: response.message,
              showConfirmButton: false,
              timer: 1500
            });
          }
          location.reload();
        },
        eror: function(response){
          Swal.fire({
            position: "center",
            icon: "danger",
            title: response.message,
            showConfirmButton: false,
            timer: 1500
          });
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
  <div class="card-header d-flex justify-content-between">
    <div>
      <h4 class="card-title">{{ lang('Manage Document Types') }}</h4>
    </div>
    <div>
      <div class="input-group">
        <input class="form-control searching" type="text" placeholder="{{ lang('Search') }}">
        @permission('ema.admin-document-supporting-type-create')
        <button class="btn btn-primary add-type" data-bs-toggle="modal" data-bs-target="#documentTypeModal"><i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}</button>
        @endpermission
      </div>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-sm table-hover table-striped table-bordered">
        <thead class="table-dark text-center">
          <tr>
            <th>{{ lang('Document Category') }}</th>
            <th>{{ lang('Document Type') }}</th>
            <th>{{ lang('Input Date') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($response->Data as $item)
            <tr>
              <td>{{ $item->category_name }}</td>
              <td>{{ $item->type_name }}</td>
              <td>{{ date('d F Y H:i:s', strtotime($item->created_at)) }}</td>
              <td class="p-0 text-center">
                @permission('ema.admin-document-supporting-type-edit')
                <button class="btn px-1 edit-type"
                data-bs-target="#documentTypeModal"
                data-bs-toggle="modal"
                data-bs-toggle="tooltip"
                data-type_id="{{ $item->type_id }}"
                data-document_type="{{ $item->type_name }}"
                data-document_category_id="{{ $item->category_id }}"
                data-document_category_name="{{ $item->category_name }}"
                data-desc="{{ $item->description }}"
                title="{{ lang('Edit Periode') }}"><i class="text-warning fa-solid fa-pen-to-square"></i></button>
                @endpermission
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="documentTypeModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-type"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-document-type">
        @csrf
        <input type="hidden" id="document-type-id" name="id">
        <input type="hidden" id="document-type-method">
        <input type="hidden" id="document-endpoint">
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
            <textarea class="form-control" name="description" id="document-type-desc"></textarea>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-primary btn-type" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

