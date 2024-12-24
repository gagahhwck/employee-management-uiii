@extends('layouts/layoutMaster')

@section('title', lang('Manage Discharge'))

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
  table_datatable('#discharge');
  $('document').ready(function(){
    $('#dischargeType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: $('#employeeDischargeForm'),
      url: apiUrl + '/fe2cc71d11bac0895bf4239e055d7faf/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.id,
          text: item.name,
        }
      })
    }));

    $('.edit-discharge').on('click', function(){
      $('#fullname').val($(this).data('fullname'));
      $('#position').val($(this).data('position'));
      $('#nrp').val($(this).data('id'));
      $('#start-date').val($(this).data('start_work'));
      $('#work-duration').val($(this).data('duration_work'));
      $.ajax({
        url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + $(this).data('id'),
        type: 'GET',
        success: function(res){
          const data = res.Data[0];
          console.log(data);
          $('#date-of-birth').val(new Date(data.birthdate).toISOString().split('T')[0]);
          $('#workEndDate').val(data.work_end_date ? new Date(data.work_end_date).toISOString().split('T')[0] : '');
          $('#employeeDischargeForm').modal('show');
        }
      });
    });
  })
</script>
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
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover text-wrap" id="discharge">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('No') }}</th>
                            <th>{{ lang('Fullname') }}</th>
                            <th>{{ lang('Last Position') }}</th>
                            <th>{{ lang('Work Location') }}</th>
                            <th>{{ lang('Profession') }}</th>
                            <th>{{ lang('Retiring') }}</th>
                            <th>{{ lang('Discharge Category') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                              <td>{{ no($response,$loop) }}</td>
                              <td>
                                <p class="mb-0">{{ $item->fullname }}</p>
                                <small>{{ $item->employeeidentifynumber }}</small>
                              </td>
                              <td>{{ $item->positionname }}</td>
                              <td>{{ $item->worklocation }}</td>
                              <td>{{ $item->employeetypename }}</td>
                              <td>{{ $item->workduration }}</td>
                              <td>{{ $item->employeedischargetypename }}</td>
                              <td>
                                <button class="btn edit-discharge"
                                type="button"
                                data-id="{{ $item->employeeidentifynumber }}"
                                data-fullname="{{ $item->fullname }}"
                                data-position="{{ $item->positionname }}"
                                data-start_work="{{ date('Y-m-d', strtotime($item->workstartdate)) }}"
                                data-duration_work="{{ $item->workduration }}">
                                  <i class="text-danger fa-solid fa-ban"></i>
                                </button>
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

    <div class="modal fade" id="employeeDischargeForm" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h5>{{ lang('Employee Discharge Form') }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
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
                      <label class="form-label">{{ lang('Functional Position') }}</label>
                      <input type="text" class="form-control" id="functional-position" readonly>
                    </div>
                  </div>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Discharge Category') }}</label>
                  <select class="form-select" name="employeedischargetypeid" id="dischargeType"></select>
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
                      <label class="form-label">{{ lang('Work End Date') }}</label>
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
                      <input type="text" class="form-control" name="start_date" id="evidenceDate">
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
