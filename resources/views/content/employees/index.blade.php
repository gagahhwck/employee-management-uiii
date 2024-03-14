@extends('layouts/layoutMaster')

@section('title', lang('Manage Employees'))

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
  // let table = $('#employee-table').DataTable({
  //         data: @json($response),
  //         columns: [
  //             {data: 'employee_identity_number', name: 'employee_identity_number'},
  //             {data: 'fullname', name: 'fullname'},
  //             {data: 'employee_status', name: 'employee_status'},
  //             {data: 'lamakerja', name: 'lamakerja'},
  //             {data: 'age', name: 'age'},
  //             {data: 'active_status', name: 'active_status'},
  //             {data: 'action', name: 'action', orderable: false, searchable: false},
  //         ],
  //         columnDefs: [{
  //             "defaultContent": "-",
  //             "targets": "_all"
  //         }],
  //         // show entries on table
  //         lengthMenu: [
  //             [25, 50, 100, -1],
  //             [25, 50, 100, "All"]
  //         ],
  //         order: [[0, 'asc']],
  //         dom: 'Bfrtip',
  //         // buttons: [
  //         //     // {
  //         //     //     text: "{{ lang('Add') }}",
  //         //     //     className: "btn btn-primary",
  //         //     //     action: function (e, dt, node, config) {
  //         //     //         window.location.href = baseUrl + "/data-pegawai/create";
  //         //     //     }
  //         //     // },
  //         //     // {
  //         //     //     text: "{{ lang('Edit') }}",
  //         //     //     className: "btn btn-warning",
  //         //     //     action: function (e, dt, node, config) {
  //         //     //         window.location.href = baseUrl + "/data-pegawai/" + $response.employee_identity_number + '/edit';
  //         //     //     }
  //         //     // },
  //         //     // {
  //         //     //     extend: 'collection',
  //         //     //     text: "{{ lang('Export') }}",
  //         //     //     className: "btn btn-secondary",
  //         //     //     buttons: [
  //         //     //         'copy',
  //         //     //         'excel',
  //         //     //         'csv',
  //         //     //         'print'
  //         //     //     ]
  //         //     // },
  //         // ],
  //         responsive: true,
  //         // language: {
  //         //     searchPlaceholder: "{{ lang('Search') }}",
  //         //     search: "",
  //         //     lengthMenu: "MENU",
  //         //     paginate: {
  //         //         previous: "<i class='fa-solid fa-less-than'></i>",
  //         //         next: "<i class='fa-solid fa-greater-than'></i>"
  //         //     }
  //         // },
  //     });

      setTimeout(() => {
          $(".dt-button").removeClass('dt-button');
      }, 100);
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('employee-data.data-pegawai') }}">{{ lang('Manage Employees') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Manage Employees') }}
        </h5>
    </div>
    <div>
      <form>
        <div class="input-group">
          <input type="text" class="form-control" name="q" placeholder="Search"
              value="{{ request()->q }}">
            <button class="btn btn-outline-secondary" type="submit">
                <i class="fas fa-search"></i>
            </button>
            <a class="btn btn-primary" href="{{ route('data-pegawai.create') }}"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</a>
        </div>
      </form>
    </div>
  </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-responsive table-borderless">
          <thead class="table-dark">
            <tr>
              <th>{{ lang('NRP') }}</th>
              <th>{{ lang('Fullname') }}</th>
              <th>{{ lang('Employee Classification Detail') }}</th>
              <th>{{ lang('Periode of Employment') }}</th>
              <th>{{ lang('Age') }}</th>
              <th>{{ lang('Active Status') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($response as $item)
            <tr>
              <td>{{ $item->identify_number }}</td>
              <td>{{ $item->name }}</td>
              <td>{{ $item->employee_status }}</td>
              <td>{{ $item->lamakerja }}</td>
              <td>{{ $item->age }}</td>
              <td class="text-center">{!! $item->active_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>
                <a href="{{ route('data-pegawai.show', $item->employee_identity_number) }}" data-bs-toggle="tooltip" title="Edit">
                  <i class="text-info fas fa-circle-info mx-2"></i>
                </a>
                <a href="{{ route('data-pribadi-pegawai.edit', $item->employee_identity_number) }}" data-bs-toggle="tooltip" title="Edit">
                  <i class="text-warning fas fa-pen"></i>
                </a>
              </td>
            </tr>
            @empty

            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
{{-- <div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table table-bordered" id="employee-table">
      <thead class="table-dark">
        <tr>
          <th>{{ lang('NRP') }}</th>
          <th>{{ lang('Fullname') }}</th>
          <th>{{ lang('Employee Classification Detail') }}</th>
          <th>{{ lang('Periode of Employment') }}</th>
          <th>{{ lang('Age') }}</th>
          <th>{{ lang('Active Status') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div> --}}

@endsection
