@extends('layouts.layoutMaster')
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
        $('.detail-position').click(function(){
          Swal.fire({
            title: 'Loading...',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading()
            },
          });
          $.ajax({
            url: "{{ config('api.ema') }}" + '/54a1ed72613fe023c6d66921ee66844f/1/'+ $(this).data('employee_indentity')+'/'+ $(this).data('position_history_id'),
            type: 'GET',
            success: function(response){
              Swal.close();
              $('#detailPositionModal').modal('show');
              $('#nrp').val(response.data[0].employeeidentifynumber);
              $('#name').val(response.data[0].fullname);
              $('#position').val(response.data[0].positionname);
              $('#parent').val(response.data[0].positionparentname);
              $('#work-location').val(response.data[0].worklocationname);
              $('#start-date').val(new Date(response.data[0].positionstartdate).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }));
            }
          })
          $.ajax({
            url: "{{ config('api.ema') }}" + '/adeed74755a2e3adb6589e6c96e656d2/0/'+$(this).data('position_history_id')+'/0/'+$(this).data('employee_indentity'),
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
    <li class="breadcrumb-item">
      <a href="{{ route('organizational-structure.struktur-organisasi') }}">{{ lang('Manage Employee Positions') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail Positions') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row mb-5">
      <div class="col-md-2 text-center">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p>{{ $personal->employee_identity_number }}</p>
        <p>{{ $personal->positionname }}</p>
        <div class="d-inline-block mb-2">
          {{ $personal->employee_status }}
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
      <div class="col-md-4 text-end">
        &nbsp;
      </div>
    </div>
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-positions">{{ lang('Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#nav-structurals">{{ lang('Structural') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#nav-functionals">{{ lang('Functional') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#nav-delegations">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="nav-positions" role="tabpanel">
          <table class="table table-hover table-striped ">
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
              @forelse ($status_histories as $history)
              <tr>
                <td>{{ no($status_histories, $loop) }}</td>
                <td>{{ $history->positionname }}</td>
                <td>{{ $history->positiontypename ?? '-' }}</td>
                <td>{{ $history->worklocationname }}</td>
                <td>{{ date('d M Y', strtotime($history->positionstartdate)) }}</td>
                <td>{!! $history->positionhistoryactivestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                <td>
                  <button class="btn detail-position"
                  data-employee_indentity="{{ $history->employeeidentitynumber }}"
                  data-position_history_id="{{ $history->positionhistoryid }}"
                  data-position_id="{{ $history->positionid }}">
                    <i class="text-info fas fa-info-circle"></i>
                  </button>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center">{{ lang('No Data Available') }}</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="nav-structurals" role="tabpanel">
          <table class="table table-hover table-striped">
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
              @forelse ($status_structurals as $structural)
              <tr>
                <td>{{ no($status_structurals, $loop) }}</td>
                <td>{{ $structural->positionname }}</td>
                <td>{{ $structural->positiontypename ?? '-' }}</td>
                <td>{{ $structural->worklocationname }}</td>
                <td>{{ date('d M Y', strtotime($structural->positionstartdate)) }}</td>
                <td>{!! $structural->positionhistoryactivestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                <td>
                  <button class="btn detail-position"
                  data-employee_indentity="{{ $structural->employeeidentitynumber }}"
                  data-position_history_id="{{ $structural->positionhistoryid }}"
                  data-position_id="{{ $structural->positionid }}">
                    <i class="text-info fas fa-info-circle"></i>
                  </button>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center">{{ lang('No Data Available') }}</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="nav-functionals" role="tabpanel">
          <table class="table table-hover table-striped ">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Functional Position') }}</th>
                <th>{{ lang('Functional') }}</th>
                <th>{{ lang('Functional Type') }}</th>
                <th>{{ lang('Functional Category') }}</th>
                <th>{{ lang('SK Document') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($functional_history as $data)
              <tr>
                <td>{{ no($functional_history, $loop) }}</td>
                <td>{{ $data->academic_status == '1' ? lang('Functional Academic') : lang('Functional Employee') }}</td>
                <td>{{ $data->functional->name ?? '-' }}</td>
                <td>{{ $data->functional_type->name ?? '-' }}</td>
                <td>{{ $data->functional_category->name ?? '-' }}</td>
                <td>
                  @if ($data->functional_document)
                    <a class="btn mx-0" href="{{ $data->functional_document->humanresource_document->url }}" data-fancybox><i class="text-secondary fas fa-file"></i></a>
                  @else
                  -
                  @endif
                </td>
                <td>{{ date('d M Y', strtotime($data->start_date)) }}</td>
                <td>{!! $data->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                <td>
                  <button class="btn detail-functional"
                  data-id="{{ $data->id }}">
                    <i class="text-info fas fa-info-circle"></i>
                  </button>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center">{{ lang('No Data Available') }}</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="nav-delegations" role="tabpanel">
          <table class="table table-hover table-striped ">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Position Type') }}</th>
                <th>{{ lang('Work Location') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Active Status') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($status_delegations as $delegation)
              <tr>
                <td>{{ no($status_delegations, $loop) }}</td>
                <td>{{ $delegation->positiontypename ?? '-' }}</td>
                <td>{{ $delegation->worklocationname }}</td>
                <td>{{ date('d M Y', strtotime($delegation->startdate)) }}</td>
                <td>{!! $delegation->activestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center">{{ lang('No Data Available') }}</td>
              </tr>
              @endforelse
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
