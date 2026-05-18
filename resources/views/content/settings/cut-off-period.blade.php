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
      <a href="{{ route('settings.users') }}">{{ lang('Users') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-body">
    <h5 class="card-title">{{ lang('Users') }}</h5> 
    <table class="table table-bordered" id="tableUsers">
      <thead class="table-maritime">
        <tr class="text-center">
          <th style="width: 10px;">#</th>
          <th>NRP</th>
          <th>{{ lang('Name') }}</th>
          <th>{{ lang('Email') }}</th>
          <th>{{ lang('Status') }}</th>
          <th>{{ lang('Created At') }}</th>
          <th>{{ lang('Updated At') }}</th>
        </tr>
    </table>
  </div>
</div>
@endsection
