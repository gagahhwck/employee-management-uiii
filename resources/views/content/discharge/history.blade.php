@extends('layouts/layoutMaster')

@section('title', lang('Manage Discharge History'))

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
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
    @include('content.discharge.scripts')
@endsection

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-style1">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}">{{ lang('Home') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <a href="{{ route('discharge.manage') }}">{{ lang('Manage Discharge') }}</a>
            </li>
        </ol>
    </nav>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    {{ lang('Manage Discharge') }}
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('No') }}</th>
                            <th>{{ lang('NRP') }}</th>
                            <th>{{ lang('Fullname') }}</th>
                            <th>{{ lang('Last Position') }}</th>
                            <th>{{ lang('Work Location') }}</th>
                            <th>{{ lang('Profession') }}</th>
                            <th>{{ lang('Functional Position') }}</th>
                            <th>{{ lang('Retiring') }}</th>
                            <th>{{ lang('Discharge Category') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                              <td>{{ no($response,$loop) }}</td>
                              <td>{{ $item->employeeidentitynumber }}</td>
                              <td>{{ $item->fullname ?? '-' }}</td>
                              <td>{{ $item->positionname ?? '-' }}</td>
                              <td>{{ $item->worklocationname ?? '-' }}</td>
                              <td>{{ $item->employeetypename ?? '-' }}</td>
                              <td>{{ $item->employmentfunctionname ?? '-' }}</td>
                              <td>{{ $item->workduration ?? '-' }}</td>
                              <td>{{ $item->employeedischargetypename ?? '-' }}</td>
                              <td>
                                <button class="btn info-employee" type="button" data-id="{{ $item->employeeidentitynumber }}"><i class="text-primary fa-solid fa-info-circle"></i></button>
                              </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ lang('No Data Available') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="employeeDischarge" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h5>{{ lang('Employee Discharge Form') }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Fullname') }}</label>
                    <input type="text" class="form-control" id="fullname" readonly>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Position') }}</label>
                    <input type="text" class="form-control" id="position" readonly>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('NRP') }}</label>
                    <input type="text" class="form-control" id="nrp" readonly>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Functional Position') }}</label>
                    <input type="text" class="form-control" id="functional-position" readonly>
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Discharge Category') }}</label>
                <p id="discharge-category"></p>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-4">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Date of Birth') }}</label>
                    <input type="text" class="form-control" id="date-of-birth" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Start Date') }}</label>
                    <input type="text" class="form-control" id="start-date" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Work Duration') }}</label>
                    <input type="text" class="form-control" id="work-duration" readonly>
                  </div>
                </div>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Work End Date') }}</label>
                <input type="text" class="form-control" id="end-date" readonly>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Work End Date') }}</label>
                    <input type="text" class="form-control" id="WorkEndDate" readonly>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence Number') }}</label>
                    <input type="text" class="form-control" id="evidenceNumber" readonly>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence Title') }}</label>
                    <input type="text" class="form-control" id="evidenceTitle" readonly>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence Date') }}</label>
                    <input type="text" class="form-control" id="evidenceDate" readonly>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Description') }}</label>
                    <input type="text" class="form-control" id="description" readonly>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence') }}</label>
                    <a class="btn" href="" data-fancybox></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
      </div>
    </div>

@endsection
