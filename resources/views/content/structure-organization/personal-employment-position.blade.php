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
        table_datatable('#table-position-history');

        $('.detail-position').click(function(){
          Swal.fire({
            title: 'Loading...',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading()
            },
          });
          $.ajax({
            url: apiUrl + '/54a1ed72613fe023c6d66921ee66844f/1/'+ $(this).data('employee_indentity')+'/'+ $(this).data('position_history_id'),
            type: 'GET',
            success: function(response){
              console.log(response);
              Swal.close();
              $('#detailPositionModal').modal('show');
              $('#nrp').val(response.data[0].employeeidentifynumber);
              $('#name').val(response.data[0].fullname);
              $('#position').val(response.data[0].positionname);
              $('#parent').val(response.data[0].worklocationparentname);
              $('#work-location').val(response.data[0].worklocationname);
              $('#start-date').val(new Date(response.data[0].positionstartdate).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }));
            }
          })
          $.ajax({
            url: apiUrl + '/adeed74755a2e3adb6589e6c96e656d2/0/'+$(this).data('position_history_id')+'/0/'+$(this).data('employee_indentity'),
            type: 'GET',
            success: function(response){
              if (response.data.length > 0) {
                $('.sk-content').attr('src', response.data[0].docurl + '#toolbar=0&navpanes=0&scrollbar=0');
                $('.sk-content').removeClass('d-none');
                $('.no-data-doc').addClass('d-none');
              } else {
                $('.sk-content').addClass('d-none');
                $('.no-data-doc').removeClass('d-none');
              }
            }
          })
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
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-md-2 text-center align-content-around">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p>{{ $personal->identify_number ?? 'No NRP yet'}}</p>
        <p>{{ $personal->positionname ?? lang('No Position yet') }}</p>
        <div class="d-inline-block mb-2">
          {{ $personal->employee_status ?? lang('No Employee Classification yet') }}
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
    </div>
    <div class="card">
      <div class="card-header border-bottom">
        <h5 class="mb-0">{{ lang('Chart of Organizational Structure') }}</h5>
      </div>
      <div class="card-body pt-3">
        <a class="btn btn-sm btn-primary" href="{{ route('organizational-structure.detail-chart') }}">{{ lang('View Chart') }}</a>
      </div>
    </div>
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-positions">{{ lang('Position') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="nav-positions" role="tabpanel">
          <table class="table table-hover table-striped" id="table-position-history">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Position') }}</th>
                <th>{{ lang('Position Type') }}</th>
                <th>{{ lang('Work Location') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($response as $item)
              <tr>
                <td>{{ no($response, $loop) }}</td>
                <td>{{ $item->positionname }}</td>
                <td>{{ $item->positiontypename ?? '-' }}</td>
                <td>{{ $item->worklocationname }}</td>
                <td>{{ date('d M Y', strtotime($item->positionstartdate)) }} - {{ $item->positionenddate != null ? date('d M Y', strtotime($item->positionenddate)) : lang('Now') }}</td>
                <td>{!! $item->positionhistoryactivestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                <td>
                  <button class="btn detail-position"
                  data-employee_indentity="{{ $item->employeeidentitynumber }}"
                  data-position_history_id="{{ $item->positionhistoryid }}"
                  data-position_id="{{ $item->positionid }}">
                    <i class="text-info fas fa-info-circle"></i>
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="detailPositionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Position Detail') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="card mb-3">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('Employee Data') }}</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('NRP') }}</label>
                    <input class="form-control" type="text" id="nrp" disabled>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Employee Name') }}</label>
                    <input class="form-control" type="text" id="name" disabled>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card mb-3">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('Position Data') }}</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Position') }}</label>
                    <input class="form-control" type="text" id="position" disabled>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Parent Structure') }}</label>
                    <input class="form-control" type="text" id="parent" disabled>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Work Location') }}</label>
                    <input class="form-control" type="text" id="work-location" disabled>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">{{ lang('Work Start Date') }}</label>
                    <input class="form-control" type="text" id="start-date" disabled>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header border-bottom pb-0 mb-3">
              <h5>{{ lang('SK Data') }}</h5>
            </div>
            <div class="card-body text-center">
              <div class="embed-responsive embed-responsive-16by9">
                <iframe class="embed-responsive-item sk-content" src="" style="height:400px;width:100%;border:none;overflow:hidden;"></iframe>
              </div>
              <span class="no-data-doc d-none">{{ lang('No Data Available') }}</span>
            </div>
          </div>
        </div>
      </div>
  </div>
</div>
@endsection
