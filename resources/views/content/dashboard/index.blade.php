@extends('layouts/layoutMaster')
@section('title', lang('Home'))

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

@section('page-script')
<script>
  $('document').ready(function(){
    $('.edit-data').click(function(){
      $('#increaseDocumentModal').modal('show');
    });

    $('#evidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#increaseDocumentModal',
      url: apiUrl + '/6e0a2791ef2515a50a5e2d76c2ad84c6/35/6',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.type_id,
              text: item.type_name,
          }
      })
    }));
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item active">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
  </ol>
</nav>
@role('Admin OKH')
<div class="accordion mt-3 accordion-header-primary" id="accordionStyle1">
  <div class="card accordion-item active">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#attendance-according" aria-expanded="true">
        {{ lang('Attendance') }}
      </button>
    </h2>
    <div id="attendance-according" class="accordion-collapse collapse show" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        <div class="row justify-content-center">
          @foreach ($response->present_by_status as $item)
          <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6 mb-4">
            <div class="card">
              <div class="card-body text-center">
                <span class="d-block mb-1 text-nowrap">{{ $item->name }}</span>
                <h2 class="mb-0">{{ $item->count }}</h2>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <div class="card">
          <div class="card-header">
            <h5 class="m-0 pt-1 font-weight-bold float-left">{{ lang('Attendance') }}</h5>
          </div>
          <div class="card-body">
            <form class="mb-4">
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">{{ lang('Date') }}</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" name="date" id="date" value="{{ request('date', date('Y-m-d')) }}">
                </div>
              </div>
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">{{ lang('Search') }}</label>
                <div class="col-sm-10">
                  <input type="search" class="form-control" name="q" id="q" placeholder="Search ..." value="{{ request('q') }}">
                </div>
              </div>
              <div class="text-end">
                  <button class="btn btn-outline-primary btn-loading" type="submit" style="z-index: 0;">
                      <i class="fas fa-search"></i>
                  </button>
                  <a target="_blank" href="" class="btn btn-success" data-toggle="tooltip" title="Export Excel"><i class="fas fa-download"></i></a>
                  <a href="" class="btn btn-outline-info btn-loading" data-toggle="tooltip" title="Reset"><i class="fas fa-undo"></i></a>
              </div>
            </form>
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" >
                  <thead>
                      <tr>
                          <th>{{ lang('NRP') }}</th>
                          <th>
                              {{ lang('Name') }}
                          </th>
                          <th><a class="th-link text-body" href="#" data-sort="present_status_id">{{ lang('Status') }}</a></th>
                          <th><a class="th-link text-body" href="#" data-sort="check_in">{{ lang('Check In') }}</a></th>
                          <th><a class="th-link text-body" href="#" data-sort="check_out">{{ lang('Check Out') }}</a></th>
                          <th>{{ lang('Working Hours') }}</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse ($response->data as $present)
                          <tr>
                              <td><a href="{{ route('presents.user', $present->user_id) }}">{{ $present->user->mapping_employee_user?->employment_status_history?->employee_identify_number ?? '-' }}</a></td>
                              <td>{{ $present->user->name }}</td>
                              <td>{{ $present->present_status->name }}</td>
                              @if ($present->check_in)
                                  <td>{{ date('H:i:s', strtotime($present->check_in)) }}</td>
                              @else
                                  <td>-</td>
                              @endif
                              @if($present->check_out)
                                  <td>{{ date('H:i:s', strtotime($present->check_out)) }}</td>
                                  <td>{{ $present->working_hours_frmtd }}</td>
                              @else
                                  <td>-</td>
                                  <td>-</td>
                              @endif
                          </tr>
                      @empty
                          <tr>
                              <td colspan="6" class="text-center">{{ lang('No Data Available') }}</td>
                          </tr>
                      @endforelse
                  </tbody>
              </table>
          </div>
          @include('_partials.pagination', ['paginator' => $response])
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="accordion-item card">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button collapsed hide-arrow" data-bs-toggle="collapse" data-bs-target="#reminder-employee" aria-expanded="false">
        {{ lang('salary increase reminder') }}
        <span class="badge bg-danger rounded-pill position-absolute" style="left: 195px; top:3px;">1</span>
      </button>
    </h2>

    <div id="reminder-employee" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        <table class="table table-bordered table-striped">
          <thead>
          <tr>
            <th>No</th>
            <th>Employee</th>
            <th>Position</th>
            <th>Before Gapok</th>
            <th>After Gapok</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Nur Alief Gagah Wicaksono</td>
            <td>Pelaksana pada Pusat Teknologi Informasi</td>
            <td>2.875.000</td>
            <td>2.990.000</td>
            <td><span class="badge bg-secondary">Pending</span></td>
            <td>
              <button class="btn edit-data">
                <i class="text-warning fa-solid fa-pen-to-square"></i>
              </button>
            </td>
            {{-- <td colspan="7" class="text-center">{{ lang('No Data Available') }}</td> --}}
          </tr>
        </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- <div class="accordion-item card">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionStyle1-2" aria-expanded="false">
        Header Option 2
      </button>
    </h2>
    <div id="accordionStyle1-2" class="accordion-collapse collapse" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake dragée ice
        cream
        halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies. Jelly beans candy canes carrot
        cake.
        Fruitcake chocolate chupa chups.
      </div>
    </div>
  </div> --}}
</div>

<div class="modal fade" id="increaseDocumentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Upload Document Evidance') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formEvidanceDocument">
          @csrf
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="inpassingEvidanceTitle" placeholder="{{ lang('EVIDANCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="inpassingEvidanceNumber" placeholder="{{ lang('EVIDANCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="evidanceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="inpassingEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="inpassingEvidanceFile">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Description') }}</label>
                  <textarea class="form-control" name="desc" id="inpassingEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-primary" type="submit">{{ lang('Save') }}</button>
            </div>
          </div>
        </form>
      </div>
  </div>
</div>
@endrole
@endsection
