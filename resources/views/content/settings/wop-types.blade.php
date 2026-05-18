@extends('layouts.layoutMaster')

@section('title', lang('WOP Types'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    // $('#tableUsers').DataTable({
    //   serverSide: true,
    //   processing: true,
    //   responsive: true,
    //   paging: true,
    //   searching: true,
    //   ordering: true,
    //   info: true,
    //   order: [[ 1, 'asc' ]],
    //   ajax: {
    //     url: '{{ route("settings.users.get") }}',
    //     type: 'GET',
    //     data: function(d) {
    //       // Convert search[value] to q parameter
    //       if (d.search && d.search.value) {
    //         d.q = d.search.value;
    //         delete d.search;
    //       }
    //       return d;
    //     },
    //     error: function(xhr, error, thrown) {
    //       console.error('Error loading users:', error, thrown);
    //       alert('Gagal memuat data users');
    //     }
    //   },
    //   columns: [
    //     { 
    //       data: null, 
    //       orderable: false,
    //       searchable: false,
    //       render: function(data, type, row, meta) {
    //         return meta.row + meta.settings._iDisplayStart + 1;
    //       }
    //     },
    //     { 
    //       data: 'mapping_employee_user.employee.employment_status_history.employee_identify_number',
    //       name: 'nik'
    //     },
    //     { 
    //       data: 'name',
    //       name: 'name'
    //     },
    //     { 
    //       data: 'email',
    //       name: 'email'
    //     },
    //     { 
    //       data: 'status',
    //       orderable: false,
    //       searchable: false,
    //       render: function(data, type, row) {
    //         return data == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
    //       }
    //     },
    //     { 
    //       data: 'created_at',
    //       name: 'created_at',
    //       render: function(data, type, row) {
    //         return data ? new Date(data).toLocaleString() : '-';
    //       }
    //     },
    //     { 
    //       data: 'updated_at',
    //       name: 'updated_at',
    //       render: function(data, type, row) {
    //         return data ? new Date(data).toLocaleString() : '-';
    //       }
    //     },
    //   ],
    // });

    $('#add-rhk').on('click', function() {
      $('#typeForm')[0].reset();
      $('#typeModal .modal-title').text('{{ lang("Add WOP Type") }}');
      $('#typeModal .btn-submit').text('{{ lang("Save") }}').addClass('btn-primary').removeClass('btn-success');
      $('#typeModal').modal('show');
    });

    $('#typeForm').on('submit', function(e) {
      e.preventDefault();
      // Implement form submission logic here (e.g., AJAX request to save WOP Type)
      Swal.fire({
        icon: 'success',
        title: '{{ lang("Success") }}',
        text: '{{ lang("WOP Type updated successfully") }}',
      }).then(() => {
        $('#typeModal').modal('hide');
        // Optionally, reload the DataTable or update the table with the new/updated WOP Type
      });
    });
  })
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0)">{{ lang('Settings') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('settings.users') }}">{{ lang('WOP Types') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="card-title">{{ lang('WOP Types') }}</h5>
      <button class="btn btn-primary" id="add-rhk">{{ lang('Add WOP Type') }}</button>
    </div>
    <table class="table table-bordered" id="tableWopTypes">
      <thead class="table-maritime">
        <tr class="text-center">
          <th>{{ lang('Code') }}</th>
          <th>{{ lang('WOP Type') }}</th>
          <th>{{ lang('Description') }}</th>
          <th>{{ lang('Status') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="5" class="text-center">{{ lang('No WOP Types available') }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="typeModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="typeForm" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">{{ lang('WOP Type') }} <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="wop_type" id="wopType" placeholder="{{ lang('WOP Type') }}">
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">{{ lang('Status') }} <span class="text-danger">*</span></label>
              <select name="status" id="status" class="form-select">
                <option value="">{{ lang('Select') }}</option>
                <option value="1">{{ lang('Active') }}</option>
                <option value="0">{{ lang('Inactive') }}</option>
              </select>
              <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">{{ lang('Description') }} <span class="text-danger">*</span></label>
              <textarea name="description" id="description" class="form-control" placeholder="{{ lang('Description') }}"></textarea>
              <div class="invalid-feedback"></div>
            </div>

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-primary btn-submit"></button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
