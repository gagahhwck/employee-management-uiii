@extends('layouts/layoutMaster')
@section('title', lang('Manage Employee Positions'))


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
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
        $('#table-positions').DataTable({
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            order: [[0, 'asc']],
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

  function buttonMaintain() {
    alert("BELUM BISA, SABAR YA :)");
  }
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
    <li class="breadcrumb-item active">{{ lang('Manage Employee Positions') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline border-bottom mb-3">
    <div>{{ lang('List of Employee Positions') }}</div>
    <div>
      <form>
        <div class="input-group">
            <a class="btn btn-primary" href="{{ route('struktur-organisasi.create') }}"><i class="fas fa-plus"></i> {{ lang('Add Individual Data') }}</a>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover table-striped" id="table-positions">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('NRP') }}</th>
            <th>{{ lang('Employee Name') }}</th>
            <th>{{ lang('Position') }}</th>
            <th>{{ lang('Struktural Position of Lecturer') }}</th>
            <th>{{ lang('Delegation') }}</th>
            <th>{{ lang('Start Date Position') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($response->data as $item)
          <tr>
            <td>{{ no($response,$loop) }}</td>
            <td>{{ $item->employeeidentitynumber }}</td>
            <td>{{ $item->fullname }}</td>
            <td>{{ $item->positionname }}</td>
            <td>{{ $item->worklocationparentname ?? '-' }}</td>
            <td>{{ '-' }}</td>
            <td>{{ date('d F Y', strtotime($item->positionstartdate)) }}</td>
            <td>
              <a href="" data-bs-toggle="tooltip" title="Detail">
                <i class="text-info fas fa-circle-info mx-2"></i>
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
@endsection
