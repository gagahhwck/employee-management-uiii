@extends('layouts.layoutMaster')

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
      url: "{{ config('api.ema') }}" + '/fe2cc71d11bac0895bf4239e055d7faf/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.id,
          text: item.name,
        }
      })
    }));

    $('.edit-discharge').click(function(){
      console.log('clicked');
      loading();
      $('#fullname').val($(this).data('fullname'));
      $('#position').val($(this).data('position'));
      $('#nrp').val($(this).data('id'));
      $('#start-date').val($(this).data('start_work'));
      $('#work-duration').val($(this).data('duration_work'));
      $.ajax({
        // GetEmployee
        url: "{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + $(this).data('id'),
        type: 'GET',
        success: function(res){
          const data = res.Data[0];
          console.log(data);
          $('#date-of-birth').val(new Date(data.birthdate).toISOString().split('T')[0]);
          $('#workEndDate').val(data.work_end_date ? new Date(data.work_end_date).toISOString().split('T')[0] : '');
          $.ajax({
            // GetDocumentSubtypeForEmploymentStatus
            url: "{{ config('api.ema') }}" + '/cc19f6e0694086f8288e60000159b80e/0/0/' + data.employee_status_id + '/0/1',
            type: 'GET',
            success: function(res){
              Swal.close();
              if (res.data.length > 0) {
                $('#docSubTypeMappingId').val(res.data[0].docsubtypemappingid);
              } else {
                $('#docSubTypeMappingId').val('');
              }
              $('#employeeDischargeForm').modal('show');
            },
            error: function(){
              Swal.close();
              $('#employeeDischargeForm').modal('show');
            }
          });
        },
        error: function(response){
          Swal.close();
          console.log(response);
          Swal.fire({
            title: 'Error',
            text: 'Failed to load employee data',
            icon: 'error',
            confirmButtonText: 'OK'
          });
        }
      });
    });

    $('#employeeDischargeForm').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const dischargeEmployee = new FormData();
      const dischargeEvidence = new FormData();
      const nonActive = new FormData();
      dischargeEmployee.append('employeeidentitynumber', $('#nrp').val());
      dischargeEmployee.append('workenddate', $('#WorkEndDate').val());
      dischargeEmployee.append('employeedischargetypeid', $('#dischargeType').val());
      dischargeEmployee.append('_method', 'POST');
      if ($("#evidence")[0].files.length > 0) {
        dischargeEvidence.append('url', ($("#evidence")[0].files[0]));
      }
      nonActive.append('employeeidentitynumber', $('#nrp').val());
      nonActive.append('activestatus', 0);
      nonActive.append('_method', 'PUT');
      dischargeEvidence.append('docsubtypemappingid', $('#docSubTypeMappingId').val());
      dischargeEvidence.append('name', $('#evidenceTitle').val());
      dischargeEvidence.append('number', $('#evidenceNumber').val() ?? '');
      dischargeEvidence.append('start_date', $('#evidenceDate').val() ?? '');
      dischargeEvidence.append('description', $('#description').val() ?? '');
      dischargeEvidence.append('_method', 'POST');
      loading();
      $('#employeeDischargeForm').modal('hide');
      if ($("#evidence")[0].files[0]) {
        $.ajax({
          // CreateHumanresourceDocumentEmployeeDischarge
          url: "{{ config('api.ema') }}" + '/c06eff225ba6a8cd24a20cdbda0dfcf7',
          type: 'POST',
          data: dischargeEvidence,
          contentType: false,
          processData: false,
          success: function(response){
            console.log(response);
            $.ajax({
              // CreateEmployeeDischargeDocument
              url: "{{ config('api.ema') }}" + '/c6d586c75217dcbd913f6f20482e2b74',
              type: 'POST',
              data: {
                employeeidentitynumber: $('#nrp').val(),
                docid: response.docid,
              },
              async: false,
              success: function(res){
                console.log(res);
              },
              error: function(res){
                console.log(res);
              }
            });
          },
          error: function(response){
            console.log(response);
          }
        });
      }
      $.ajax({
        // UpdateEmployeeDischarge
        url: "{{ config('api.ema') }}" + '/9077a5bda76b1292f4322b3b1b7416ad',
        type: 'POST',
        data: dischargeEmployee,
        async: false,
        contentType: false,
        processData: false,
        success: function(response){
          console.log(response);
        },
        error: function(response){
          console.log(response);
        }
      });
      $.ajax({
        // UpdateEmployeeNonActive
        url: "{{ config('api.ema') }}" + '/3cfa1fdcc3d7ca67612e4b7e82fdf4cc',
        type: 'POST',
        data: nonActive,
        async: false,
        contentType: false,
        processData: false,
        success: function(response){
          console.log(response);
          Swal.fire({
            title: 'Success',
            text: 'Data has been saved',
            icon: 'success',
            confirmButtonText: 'OK'
          });
          location.reload();
        },
        error: function(response){
          $('#employeeDischargeForm').modal('show');
          Swal.close();
          console.log(response);
          Swal.fire({
            title: 'Error',
            text: 'Data failed to save',
            icon: 'error',
            confirmButtonText: 'OK'
          });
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
            {{-- <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div> --}}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover text-wrap">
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
                              @permission('ema.admin-discharge-disabled')
                              <td>
                                <button class="btn edit-discharge"
                                type="button"
                                data-id="{{ $item->employeeidentitynumber }}"
                                data-fullname="{{ $item->fullname }}"
                                data-position="{{ $item->positionname }}"
                                data-start_work="{{ date('Y-m-d', strtotime($item->workstartdate)) }}"
                                data-duration_work="{{ $item->workduration }}">
                                  <i class="text-danger fa-solid fa-ban"></i>
                                </button>
                              </td>
                              @endpermission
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
                      <label class="form-label">{{ lang('Functional Position') }}</label>
                      <input type="text" class="form-control" id="functional-position" readonly>
                    </div>
                  </div>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Discharge Category') }}<span class="text-danger">*</span></label>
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
