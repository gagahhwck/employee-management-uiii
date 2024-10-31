@extends('layouts/layoutMaster')
@section('title', lang('Manage Employee Status'))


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
    table_datatable('#classification-table');
    table_datatable('#academic-table');
    table_datatable('#inpassing-table');

    // MODAL SECTION
    $('#add-classification').click(function(){
      $('#classificationName').val($(this).data('employee_name'));
      $('#classificationNrp').val($(this).data('employee_identify'));
      $('#employeeIdentity').val($(this).data('employee_identity'));
      $('#endpointStatusHistory').val('/264e2674d0df7a97d6613775e5d50de4');
      $('#endpointDocumentStatusHistory').val('/d0d381539195952bebe3518c56db64da');
      $('#endpointEmployeeStatusDocument').val('/5c99d26b5320d28a5893593d34b244ee');
      $('#classificationNrp').val($(this).data('identify'));
      if ($('#classificationNrp').val() == '') {
        $('#classificationNrp').attr('readonly', false);
      }
      $('#methodStatusHistory').val('POST');
      $('#title-classification').text(`{{ lang('Add').' '.lang('Employee').' '.lang('Classification') }}`);
      $('#btn-submit-classification').text(`{{ lang('Submit') }}`);
      $('#btn-submit-classification').addClass('btn-primary');
      $('#classificationModal').modal('show');
    });

    $('.edit-classification').click(function(){
      loading();
      $.get(apiUrl + '/d07209edfe3cc7eff70dee0985469658/' + $(this).data('employee_identity') +'/'+ $(this).data('status_history_id') , function(response) {
        data = response.data[0];
        $.get(apiUrl + '/f0ea47a99c8f6b9d420bbfa284ba5c2d/0/' + data.employmentstatushistoryid +'/0/'+ data.employeeidentitynumber , function(res) {
          console.log(res);
          if (res.data.length > 0) {
            doc = res.data[0];
            $('#classificationDocumentId').val(doc.docid);
            $('#classificationEvidanceTitle').val(doc.docname);
            $('#classificationEvidanceNumber').val(doc.docnumber);
            $('#classificationEvidanceType').html(`<option value="${doc.docsubtypemappingid}" selected>${doc.docsubtypename}</option>`);
            $('#classificationEvidanceDesc').val(doc.docdesc);
            $('#classificationEvidanceDate').val(doc.docstartdate ? doc.docstartdate.split(' ')[0] : '');
            $('#classificationDocument').removeClass('d-none');
            $('#classificationDocument').attr('href', doc.docurl);
            Swal.close();
            $('#classificationModal').modal('show');
          } else {
            Swal.close();
            $('#classificationModal').modal('show');
          }
        }).fail(function(xhr, status, error) {
          Swal.close();
          $('#classificationModal').modal('show');
        });
        $('#employmentStatusHistoryId').val(data.employmentstatushistoryid);
        $('#classificationName').val(data.fullname);
        $('#classificationNrp').val(data.employeeidentifynumber);
        $('#employeeIdentity').val(data.employeeidentitynumber);
        $('#employeeClassificationDetails').html(`<option value="${data.employmentstatusid}" selected>${data.employmentstatusname}</option>`);
        $('#classificationStartDate').val(data.startdate ? data.startdate.split(' ')[0] : '');
        $('#classificationServantNip').val(data.civilservantnumber);
        $('#classificationNidnK').val(data.instidentitynumber);
        $('#employeeClassificationStatus').html(`<option value="${data.employmentcategoryid}" selected>${data.employmentcategoryname}</option>`);
        $('#classificationActiveStatus').val(data.activestatus);
        $('#classificationApprovalStatus').val(data.approvalstatus);
        $('#approveDate').html(data.approvaldate ? data.approvaldate.split(' ')[0] : '');
        $('#approveNotes').html(data.approvalcomment ?? '');
        $('#approveStatus').html(data.approvestatus == 1 ? 'Approved' : (data.approvestatus == 0 ? 'Decline' : '-'));
        $('#approval-info').removeClass('d-none');
        $('#approval-input').removeClass('d-none');
        $('#btnCollapseClassification').addClass('d-none');
        $('#endpointStatusHistory').val('/48a5284dd87feb48941873c18eef3f54');
        $('#endpointDocumentStatusHistory').val('/b9a9439be9bdf379c1779f598f78dbe8');
        $('#endpointEmployeeStatusDocument').val('/38c50bf1509b6c36a6f57028ce9ed432');
        $('#methodStatusHistory').val('PUT');
        $('#title-classification').text(`{{ lang('Edit').' '.lang('Employee').' '.lang('Classification') }}`);
        $('#btn-submit-classification').addClass('btn-warning');
        $('#btn-submit-classification').text(`{{ lang('Update') }}`);
      }).fail(function(xhr, status, error) {
        Swal.close();
        $('#classificationModal').modal('show');
      });
    });
    // END MODAL SECTION

    // SELECT2 SECTION
    $('#employeeClassificationStatus').select2(data_select2({
      placeholder: 'Employee Status',
      dropdownParent: '#classificationModal',
      url: apiUrl + '/d71df24d732f13050f0b2b3fab395786/0',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#employeeClassificationStatus').change(function() {
      if ($(this).val() == 1){
        $('#classificationServantNip').prop('required', true);
        $('.servant-nip').html('Civil Servant NIP <span class="text-danger">*</span>');
      } else {
        $('#classificationServantNip').prop('required', false);
        $('.servant-nip').html('Civil Servant NIP');
      }
    });

    $('#employeeClassificationDetails').select2(data_select2({
      placeholder: 'Employee Cassification Details',
      dropdownParent: '#classificationModal',
      url: apiUrl + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#classificationEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#classificationModal',
      url: apiUrl + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));
    // END SELECT2 SECTION

    // FORM SECTION
    $('#formClassificationEmployee').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const dataClassification = new FormData();
      const docClassification = new FormData();
      const nonActiveClassification = new FormData();
      dataClassification.append('employeeidentitynumber', $('#employeeIdentity').val()); // required create, update
      dataClassification.append('employeeidentifynumber', $('#classificationNrp').val()); // required create, update
      dataClassification.append('employmentstatusid', $('#employeeClassificationDetails').val()); // required create, update
      dataClassification.append('startdate', $('#classificationStartDate').val()); // required create, update
      dataClassification.append('employmentstatushistoryid', $('#employmentStatusHistoryId').val() ?? ''); // required update
      dataClassification.append('instidentitynumber', $('#classificationNidnK').val() ?? ''); // nullable create, update
      dataClassification.append('employmentcategoryid', $('#employeeClassificationStatus').val() ?? ''); // nullable create, update
      dataClassification.append('civilservantnumber', $('#classificationServantNip').val() ?? ''); // nullable create, update
      dataClassification.append('_method', $('#methodStatusHistory').val());
      dataClassification.append('activestatus',$('#classificationActiveStatus').val() ?? ''); // nullable create, update
      docClassification.append('docsubtypemappingid', $('#classificationEvidanceType').val()); // required create
      docClassification.append('name', $('#classificationEvidanceTitle').val()); // required create
      docClassification.append('number', $('#classificationEvidanceNumber').val()); // nullable create
      docClassification.append('employeeidentitynumber', $('#employeeIdentity').val()); // required create
      docClassification.append('description', $('#classificationEvidanceDesc').val()); // required create
      if ($("#classificationEvidanceFile")[0].files.length > 0) {
        docClassification.append('url', ($("#classificationEvidanceFile")[0].files[0])); // required create
      }
      let employmentstatushistoryid;
      let documentid;
      loading();
      $.ajax({
        url: apiUrl + $('#endpointStatusHistory').val(),
        type: 'POST',
        data: dataClassification,
        contentType: false,
        processData: false,
        success:function(res){
          employmentstatushistoryid = res.employmentstatushistoryid;
          if ($("#classificationEvidanceFile")[0].files.length > 0) {
            $.ajax({
              url: apiUrl + $('#endpointDocumentStatusHistory').val(),
              type: 'POST',
              async: false,
              data: docClassification,
              contentType: false,
              processData: false,
              success: function(response){
                documentid = response.docid;
                console.log(documentid);
                $.ajax({
                  url: apiUrl + $('#endpointEmployeeStatusDocument').val(),
                  type: 'POST',
                  async: false,
                  data: {
                    employmentstatushistoryid: employmentstatushistoryid,
                    docid: documentid,
                  },
                  success:function(){
                    Swal.close();
                    Swal.fire({
                      icon: 'success',
                      title: 'Success',
                      text: 'Status History Successfully Updated With Document',
                      showConfirmButton: false,
                      timer: 1500
                    });
                    location.reload();
                  },
                  error: function() {
                    Swal.close();
                  }
                });
              },
              error: function() {
                Swal.close();
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: 'Status History Failed Updated',
                  showConfirmButton: false,
                  timer: 1500
                });
              }
            });
          } else {
            Swal.close();
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: 'Status History Successfully Updated Without Document',
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          }
        },
        error: function(res) {
          Swal.close();
          console.log(res);
          Swal.fire({
            icon: 'failed',
            title: 'failed',
            text: 'Status History Failed!',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    });

    $('#classificationApprovalStatus').change(function(){
      loading();
      $.ajax({
        url: apiUrl + '/4b341b52e3424df25a5f173a01e421c2',
        type: 'POST',
        data: {
          employmentstatushistoryid: $('#employmentStatusHistoryId').val(),
          approvalstatus: $(this).val(),
          approvaldate: new Date().toISOString().split('T')[0],
          approvalcomment: 'APPROVED',
          _method: 'PUT'
        },
        success: function(response){
          Swal.close();
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: 'Approval Status Successfully Updated',
            showConfirmButton: false,
            timer: 1500
          });
        },
        error: function(res){
          Swal.close();
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to update approval status',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    });
    // END FORM SECTION
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
      <li class="breadcrumb-item">
          <a href="{{ route('home') }}">{{ lang('Home') }}</a>
      </li>
      <li class="breadcrumb-item">
          <a href="javascript:void(0);">{{ lang('Employee Status') }}</a>
      </li>
      <li class="breadcrumb-item">
        <a href="{{ route('employment-status.manage-status') }}">{{ lang('Manage Employee Status') }}</a>
    </li>
      <li class="breadcrumb-item active">{{ lang('Detail Employee Status') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-md-2 text-center">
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
      <div class="col-md-4 text-end">
        &nbsp;
      </div>
      <hr>
      <div class="d-inline-flex justify-content-around">
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
          <i class="fa-solid fa-cake-candles fa-2xl"></i>
          <p class="fs-normal my-2">{{ $personal->age ? Carbon\Carbon::parse($personal->birthdate)->diff(Carbon\Carbon::now())->y .' '. strtoupper(lang('Years')) : '-'}}</p>
        </div>
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Status') }}">
          <i class="fa-solid fa-users fa-2xl"></i>
          <p class="fs-normal my-2">{{ $personal->employmentcategoryname ? $personal->employmentcategoryname : '-' }}</p>
        </div>
        @if ($personal->employment_type_id == 1)
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Academic Position') }}">
          <i class="fa-solid fa-handshake fa-2xl"></i>
          <p class="fs-normal my-2">-</p>
        </div>
        @endif
        <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Inpassing') }}">
          <i class="fa-solid fa-ranking-star fa-2xl"></i>
          <p class="fs-normal my-2">{{ $rank == null ? '-' : $rank->employmentrankname }}</p>
        </div>
      </div>
      <hr>
    </div>
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#employee-classification-detail">{{ lang('Employee Classification Details') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#functional-position">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#inpassing-promotion">{{ lang('Inpassing and Promotion') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="employee-classification-detail" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-sm btn-success" id="add-classification"
            data-employee_identity="{{ $personal->employee_identity_number }}"
            data-employee_identify="{{ $personal->identify_number }}"
            data-employee_name="{{ $personal->name }}">
              <i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
          <table class="table table-bordered" id="classification-table">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Employee Classification Details') }}</th>
                <th>{{ lang('Employee Status') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Duration') }}</th>
                <th>{{ lang('Approval Status') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($clasifications as $item)
              <tr>
                <td>{{ no($clasifications, $loop) }}</td>
                <td>{{ $item->employmentstatusname }}</td>
                <td>{{ $item->employmentcategoryname }}</td>
                <td>{{ $item->startdate ? date('d M Y', strtotime($item->startdate)) : '-' }}</td>
                <td>{{ $item->duration ?? '-' }}</td>
                <td>{!! $item->approvalstatus === null ? '<span class="badge bg-secondary">-</span>' : ($item->approvalstatus == '1' ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-danger">Decline</span>') !!}</td>
                <td>{!! $item->activestatus === null ? '<span class="badge bg-secondary">-</span>' : ($item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Not Active</span>') !!}</td>
                <td>
                  <button class="btn edit-classification"
                  data-employee_identity="{{ $item->employeeidentitynumber }}"
                  data-status_history_id="{{ $item->employmentstatushistoryid }}">
                    <i class="text-warning fa-solid fa-pen-to-square"></i>
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="functional-position" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-sm btn-success" id="add-functional">
              <i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
          <table class="table table-bordered" id="academic-table">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Academic Position') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Duration') }}</th>
                <th>{{ lang('Functional Promotion') }}</th>
                <th>{{ lang('Approval Status') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="inpassing-promotion" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-sm btn-success" id="add-inpassing">
                <i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
          <table class="table table-bordered" id="inpassing-table">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Rank') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Duration') }}</th>
                <th>{{ lang('Approval Status') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($rank_histories as $item)
              <tr>
                <td>{{ no($rank_histories, $loop) }}</td>
                <td>{{ $item->employmentrankname }}</td>
                <td>{{ $item->startdate ? date('d M Y', strtotime($item->startdate)) : '-' }}</td>
                <td>{{ $item->duration ?? '-' }}</td>
                <td>{!! $item->approvalstatus == '1' ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-danger">Decline</span>'!!}</td>
                <td>{!! $item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Not Active</span>'!!}</td>
                <td>
                  <button class="btn edit-inpassing">
                    <i class="text-warning fa-solid fa-pen-to-square"></i>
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

{{-- classifications modal --}}
@include('content.employment-status.modals.classification-modal')

{{-- functional modal --}}

{{-- evidance classification modal --}}
<div class="modal fade" id="classificationEvidanceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="title-evidClassfi"></h5>
          <button type="button" class="btn-close-evid-class btn-close"></button>
        </div>
        <form id="formEvidanceClassifiction">
          @csrf
          <input type="hidden" id="methodEvidClassification">
          <div class="modal-body">
            <input type="hidden" name="employeeidentitynumber" id="classificationEvidanceIdentity" value="{{ $personal->employee_identity_number }}">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="classificationEvidanceTitle" placeholder="{{ lang('EVIDANCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="classificationEvidanceNumber" placeholder="{{ lang('EVIDANCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="classificationEvidanceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="classificationEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="classificationEvidanceFile">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Description') }} <span class="text-danger">*</span></label>
                  <textarea class="form-control" name="desc" id="classificationEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-evid-classfi-submit" type="submit"></button>
            </div>
          </div>
        </form>
      </div>
  </div>
</div>

{{-- functional --}}
<div class="modal fade" id="functionalModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-functional"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formFunctionalEmployee" method="post">
        @csrf
        <div class="modal-body">
          <input type="text" id="functionalActiveStatus" name="activestatus" placeholder="active status">
          <input type="text" id="endpointFunctional" placeholder="endpoint">
          <input type="text" name="docid" id="functionalDocId" placeholder="docid">
          <input type="text" id="permissionApprovalFunctional" placeholder="permission">
          <input type="text" id="endpointFunctionalMapping" placeholder="endpoint mapping">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="functionalName" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="employeeidentifynumber" id="functionalNrp" readonly>
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Functional Position') }}</label>
            <select class="form-select" name="employmentrankid" id="functionalPosition"></select>
          </div>
          <div class="mb-2 d-flex justify-content-between">
            <label class="form-label">{{ lang('Evidance Upload') }}</label>
            <a class="evidance-functional d-none" href="" data-fancybox><i class="text-info fa-solid fa-cloud-arrow-down"></i></a>
              <button class="btn btn-success btn-sm add-evid-inpass-btn" data-bs-toggle="modal" data-bs-target="#functionalEvidanceModal" type="button">add file</button>
          </div>
          <div class="row">
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('Start Date') }}</label>
              <input class="form-control" type="date" name="startdate" id="functionalStartDate">
            </div>
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('End Date') }}</label>
              <input class="form-control" type="date" name="enddate" id="functionalEndDate" readonly>
            </div>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
            <button class="btn btn-sm" id="btn-submit-functional" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- evidance functional modal --}}
<div class="modal fade" id="functionalEvidanceModal" data-bs-backdrop="static">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="title-evidFunctional"></h5>
          <button type="button" class="btn-close-evid-func btn-close"></button>
        </div>
        <form id="formEvidanceFunctional">
          @csrf
          <input type="hidden" id="methodEvidFunctional">
          <div class="modal-body">
            <input type="hidden" name="employeeidentitynumber" id="functionalEvidanceIdentity" value="{{ $personal->employee_identity_number }}">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="functionalEvidanceTitle" placeholder="{{ lang('EVIDANCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="functionalEvidanceNumber" placeholder="{{ lang('EVIDANCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="functionalEvidanceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="functionalEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="functionalEvidanceFile">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Description') }} <span class="text-danger">*</span></label>
                  <textarea class="form-control" name="desc" id="inpassingEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-evid-evidInpassing" type="submit"></button>
            </div>
          </div>
        </form>
      </div>
  </div>
</div>

{{-- inpassing atau rank --}}
<div class="modal fade" id="inpassingModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-inpassing"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formInpassingEmployee" method="post">
        @csrf
        <div class="modal-body">
          <input type="hidden" id="inpassingActiveStatus" name="activestatus">
          <input type="hidden" id="endpointInpassing">
          <input type="hidden" name="docid" id="inpassingDocId" placeholder="docid">
          <input type="hidden" id="permissionApprovalInpassing" placeholder="permission">
          <input type="hidden" id="endpointInpassingMapping">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="inpassingName" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="employeeidentifynumber" id="inpassingNrp" readonly>
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Rank') }}</label>
            <select class="form-select" name="employmentrankid" id="inpassingRank"></select>
          </div>
          <div class="mb-2 d-flex justify-content-between">
            <label class="form-label">{{ lang('Evidance Upload') }}</label>
            <a class="evidance-inpassing d-none" href="" data-fancybox><i class="text-info fa-solid fa-cloud-arrow-down"></i></a>
              <button class="btn btn-success btn-sm add-evid-inpass-btn" data-bs-toggle="modal" data-bs-target="#inpassingEvidanceModal" type="button">add file</button>
          </div>
          <div class="row">
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('Start Date') }}</label>
              <input class="form-control" type="date" name="startdate" id="inpassingStartDate">
            </div>
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('End Date') }}</label>
              <input class="form-control" type="date" name="enddate" id="inpassingEndDate" readonly>
            </div>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
            <button class="btn btn-sm" id="btn-submit-inpassing" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- evidance inpassing modal --}}
<div class="modal fade" id="inpassingEvidanceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="title-evidInpassing"></h5>
          <button type="button" class="btn-close-evid-inpass btn-close"></button>
        </div>
        <form id="formEvidanceInpassing">
          @csrf
          <input type="hidden" id="methodEvidInpassing">
          <div class="modal-body">
            <input type="hidden" name="employeeidentitynumber" id="inpassingEvidanceIdentity" value="{{ $personal->employee_identity_number }}">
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
                  <select class="form-select" name="docsubtypemappingid" id="inpassingEvidanceType"></select>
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
                  <label class="form-label">{{ lang('Evidance Description') }} <span class="text-danger">*</span></label>
                  <textarea class="form-control" name="desc" id="inpassingEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-evid-evidInpassing" type="submit"></button>
            </div>
          </div>
        </form>
      </div>
  </div>
</div>

@endsection
