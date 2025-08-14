@extends('layouts.layoutMaster')

@section('title', lang('SOTK Data'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
@endsection

@section('page-style')
<style>
.pdf-body {
      background-image: url('/assets/img/loading.gif');
      background-repeat: no-repeat;
      background-position: center;
  }
</style>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    table_datatable('#table-sotk');
    $('.switch-status').click(function(){
      Swal.fire({
        title: 'Are you sure?',
        text: "You want to change the status of this SOTK?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
      }).then((result) => {
        if (result.isConfirmed) {
          let id = $(this).data('id');
          $.ajax({
            url: apiUrl + '/03923427980908b80954fec7be52daa8',
            type: 'POST',
            data: {
              orgverid: $(this).data('id'),
              activestatus: $(this).prop('checked') ? 1 : 0,
              _method: 'PUT'
            },
            success: function(response) {
              Swal.fire(
                'Success!',
                response.message,
                'success'
              );
              console.log(response);
              location.reload();
            },
            error: function(res){
              Swal.fire(
                'Error!',
                res.responseJSON.message,
                'error'
              );
              location.reload();
            }
          });
        }
      });
    });

    $('.duplicate-sotk').click(function() {
      $('#prevId').val($(this).data('prev_id'));
      $('#duplicateModal').modal('show');
    });

    $('#formDuplicate').submit(function(e) {
      e.preventDefault();
      const form = $(this);
      const formDataDuplicate = new FormData();
      formDataDuplicate.append('name', $('#structureName').val());
      formDataDuplicate.append('description', $('#structureDesc').val() ?? '');
      formDataDuplicate.append('active_status', 0);
      loading();
      $.ajax({
        url: apiUrl + '/duplicate-sotk/'+ $('#prevId').val() +'/duplicate',
        type: 'POST',
        data: formDataDuplicate,
        processData: false,
        contentType: false,
        success: function(response) {
          Swal.close();
          toastr.success(response.message);
          $('#duplicateModal').modal('hide');
          location.reload();
        },
        error: function(res){
          Swal.close();
          $.each((JSON.parse(res.responseText).errors), function(i, e) {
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
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('SOTK Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('SOTK List') }}
        </h5>
    </div>
    <div>
      <form>
        <div>
          <a class="btn btn-sm btn-success" href="{{ route('struktur-organisasi.create') }}"><i class="fas fa-plus"></i> {{ lang('Add SOTK') }}</a>
          <a class="btn btn-sm btn-primary" href="{{ route('organizational-structure.detail-chart') }}"><i class="fas fa-bezier-curve"></i> {{ lang('View Chart') }}</a>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover table-striped" id="table-sotk">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('SOTK Name') }}</th>
            <th>{{ lang('SOTK Description') }}</th>
            <th>{{ lang('Active Status') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response as $item)
          <tr>
            <td>{{ no($response, $loop) }}</td>
            <td>{{ $item->orgvername }}</td>
            <td>{{ $item->orgverdesc }}</td>
            <td class="text-center">{!! $item->activestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <label class="switch">
                <input type="checkbox" class="switch-input switch-status" data-id="{{ $item->orgverid }}" {{ $item->activestatus == 1 ? 'checked' : '' }}>
                <span class="switch-toggle-slider">
                </span>
                <span class="switch-label">&nbsp;</span>
              </label>
              <a href="{{ route('struktur-organisasi.edit', $item->orgverid) }}" data-bs-toggle="tooltip" title="Edit">
                <i class="text-warning fas fa-pen"></i>
              </a>
              <button class="btn duplicate-sotk" data-bs-toggle="tooltip" title="{{ lang('Duplicate') }}" data-prev_id="{{ $item->orgverid }}"><i class="text-black fa-solid fa-clone"></i></button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center">{{ lang('No data available') }}</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Duplikasi --}}
<div class="modal fade" id="duplicateModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header align-items-baseline pt-2" style="margin-bottom: -10px;">
        <h5>{{lang('Duplicate SOTK')}}</h5>
      </div>
      <form id="formDuplicate">
        @csrf
        <input type="hidden" id="prevId">
        <div class="modal-body" style="padding-top: 0px;">
          <div>
            <label class="form-label">{{ lang('New Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="name" id="structureName" placeholder="{{ lang('New Name') }}" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" name="description" id="structureDesc"></textarea>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-success" type="submit">{{lang('Save')}}</button>
            <button type="button" class="btn btn-sm btn-light shadow-none" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
