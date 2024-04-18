@extends('layouts/layoutMaster')
@section('title', lang('Employee Position Data'))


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
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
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
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row mb-5">
      <div class="col-md-2 text-center">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ $personal->fullname }}</p>
        <p class="mb-0">{{ $personal->employee_identity_number }}</p>
        <p class="mb-0">{{ $personal->positionname }}</p>
        <div class="row mb-2">
          <div class="col">
            <div class="d-inline-block">
              {{ $personal->employee_status }}
            </div>
          </div>
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
    </div>
    <div class="table-responsive mb-5">
      <table class="table table-bordered">
        <tr>
          <th>{{ lang('Chart of Organizational Structure') }}</th>
        </tr>
        <tr>
          <td><button class="btn btn-primary" type="button" onclick="buttonMaintain()">View Chart</button></td>
        </tr>
      </table>
    </div>
    <div class="table-responsive">
      <p class="fs-5">{{ lang('Position History and Work Location of Employees') }}</p>
      <table class="table table-hover table-striped" id="table-employees">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('Position') }}</th>
            {{-- <th>{{ lang('Position Type') }}</th>| --}}
            <th>{{ lang('Work Location') }}</th>
            <th>{{ lang('Work Start Date') }}</th>
            <th>{{ lang('Active Status') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($data as $item)
          <tr>
            <td>{{ $item->positionname }}</td>
            {{-- <td>{{ $item->positiontypename == null ? 'Definitive' : $item->positiontypename }}</td> --}}
            <td>{{ $item->worklocationname }}</td>
            <td>{{ date('d-F-Y', strtotime($item->positionstartdate)).' - Now' }}</td>
            <td>{!! $item->positionhistoryactivestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            <td>
              <a href="{{ route('data-pegawai.show', $item->employeeidentifynumber) }}" data-bs-toggle="tooltip" title="Detail">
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
