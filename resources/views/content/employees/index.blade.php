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
      $('#table-employees').DataTable({
          lengthMenu: [
              [10, 25, 50, 100, -1],
              [10, 25, 50, 100, "All"]
          ],
          order: [[0, 'desc']],
          dom: 'Bfrtip',
          // buttons: [
              // {
              //     text: "{{ lang('Add') }}",
              //     className: "btn btn-primary",
              //     action: function (e, dt, node, config) {
              //         window.location.href = baseUrl + "/data-pegawai/create";
              //     }
              // },
              // {
              //     text: "{{ lang('Edit') }}",
              //     className: "btn btn-warning",
              //     action: function (e, dt, node, config) {
              //         window.location.href = baseUrl + "/data-pegawai/" + $response.employee_identity_number + '/edit';
              //     }
              // },
              // {
              //     extend: 'collection',
              //     text: "{{ lang('Export') }}",
              //     className: "btn btn-secondary",
                  // buttons: [
                  //     'copy',
                  //     'excel',
                  //     'csv',
                  //     'print'
                  // ]
              // },
          // ],
          responsive: true,
          language: {
              searchPlaceholder: "{{ lang('Search') }}",
              search: "",
              lengthMenu: "MENU",
              paginate: {
                  previous: "<i class='fa-solid fa-less-than'></i>",
                  next: "<i class='fa-solid fa-greater-than'></i>"
              }
          },
      });

      setTimeout(() => {
          $(".dt-button").removeClass('dt-button');
          $(".buttons-html5").addClass('btn');
          $(".buttons-html5").addClass('btn-secondary');
          $(".buttons-print").addClass('btn');
          $(".buttons-print").addClass('btn-secondary');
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
            <a class="btn btn-primary" href="{{ route('data-pegawai.create') }}"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</a>
        </div>
      </form>
    </div>
  </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-striped" id="table-employees">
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
            @php
                $work_start_date = Carbon\Carbon::parse($item->work_start_date)->diff(Carbon\Carbon::now());
            @endphp
            <tr>
              <td>{{ $item->identify_number }}</td>
              <td>{{ $item->name }}</td>
              <td>{{ $item->employee_status }}</td>
              <td>{{ $work_start_date->y }} Tahun {{ $work_start_date->m }} Bulan {{ $work_start_date->d }} Hari</td>
              <td>{{ Carbon\Carbon::parse($item->birthdate)->diff(Carbon\Carbon::now())->y }}</td>
              <td class="text-center">{!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              <td>
                <a href="{{ route('data-pegawai.show', $item->employee_identity_number) }}" data-bs-toggle="tooltip" title="detail">
                  <i class="text-info fas fa-circle-info mx-2"></i>
                </a>
                <a href="{{ route('data-pegawai.edit', $item->employee_identity_number) }}" data-bs-toggle="tooltip" title="Edit">
                  <i class="text-warning fas fa-pen"></i>
                </a>
                <a href="{{ api_url('/') }}"></a>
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

@endsection
