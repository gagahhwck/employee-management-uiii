@extends('layouts.layoutMaster')

@section('title', lang('Personal Discharge History'))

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
<script>
  $('#addDischarge').on('click', function(){
    loading();
    console.log($(this).data('id'));
    $.ajax({
      url: "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + $(this).data('id'),
      type: 'GET',
      success: function(response) {
        if (response.Data.length > 0) {
          let employeeData = response.Data[0];
          Swal.close();
          console.log(employeeData);
          $('#fullname').val(employeeData.name);
          $('#nrp').val(employeeData.identify_number);
          $('#position').val(employeeData.positionname);
          $('#work-location').val(employeeData.worklocationname);
          $('#date-of-birth').val(employeeData.birthdate ? moment(employeeData.birthdate).format('DD MMMM YYYY') : '');
          $('#start-date').val(employeeData.work_start_date ? moment(employeeData.work_start_date).format('DD/MM/YYYY') : '');
          $('#work-duration').val(employeeData.lamakerja);
          $('#WorkEndDate').val(moment().format('YYYY-MM-DD'));
          $('#employeeDischargeForm').modal('show');
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: response.message,
          });
        }
      },
      error: function(xhr, status, error) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'An error occurred while fetching data.',
        });
      }
    })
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
                <a href="{{ route('discharge.personal') }}">{{ lang('Personal Discharge') }}</a>
            </li>
        </ol>
    </nav>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    {{ lang('Personal Discharge History') }}
                </h5>
            </div>
            <div>
                <button class="btn btn-primary" id="addDischarge" type="button" data-id="{{ $employeeidentitynumber }}">
                  <i class="fa-solid fa-plus"></i>
                </button>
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
                                <button class="btn info-employee" type="button" data-id="{{ $item->employeeidentitynumber }}" data-discharge="{{ $item->employeedischargetypename ?? '' }}"><i class="text-primary fa-solid fa-info-circle"></i></button>
                              </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center">{{ lang('No Data Available') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="employeeDischargeForm" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h5>{{ lang('Personal Discharge Form') }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="employeeDischargeForm" method="post">
              <input type="hidden" name="docsubtypemappingid" id="docSubTypeMappingId">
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
                      <input type="text" class="form-control" id="nrp" name="employeeidentitynumber" readonly>
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Work Location') }}</label>
                      <input type="text" class="form-control" id="work-location" readonly>
                    </div>
                  </div>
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
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Work End Date') }}<span class="text-danger">*</span></label>
                      <input type="date" class="form-control" id="WorkEndDate" name="workenddate">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Evidence Number') }}</label>
                      <input type="text" class="form-control" name="number" id="evidenceNumber">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Evidence Title') }}</label>
                      <input type="text" class="form-control" name="name" id="evidenceTitle">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Evidence Date') }}</label>
                      <input type="date" class="form-control" name="start_date" id="evidenceDate">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Evidence') }}</label>
                      <input type="file" class="form-control" name="url" id="evidence">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Description') }}</label>
                      <textarea type="text" class="form-control" name="description" id="description"></textarea>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-sm btn-success">{{ lang('Save') }}</button>
              </div>
            </form>
          </div>
      </div>
    </div>

@endsection
