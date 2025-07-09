@extends('layouts.layoutMaster')

@section('title', lang('Employee Position Data'))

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
@endsection

@section('page-script')
<script>
$('document').ready(function(){
  // HOMEBASE / JABATAN
  let positionCategoryId = `{{ $position_category->id ?? '0' }}`;
  $('#homebasePositionCategory').select2(data_select2({
    placeholder: 'Select',
    url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
    })
  }));

  if (positionCategoryId) {
    $('#homebasePosition').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/{{ $orgverid->orgverid }}/0/' + positionCategoryId + '/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.positionid,
          text: item.name,
          workLocation: item.worklocationname
        }
      })
    }));
  } else {
    $("#homebasePositionCategory").change(function () {
      $('#homebasePosition').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/{{ $orgverid->orgverid }}/0/' + $(this).val() + '/0/1',
        callback: (response) => response.data.map(function(item) {
          return {
            id: item.positionid,
            text: item.name,
            workLocation: item.worklocationname
          }
        })
      }));
      $('#homebasePosition').html('');
      $('#homebaseWorkLocationName').val('');
    });
  }

  $('#homebasePosition').change(function(){
    $('#homebaseWorkLocationName').val($(this).select2("data")[0].workLocation);
  });

  $('#homebaseEvidanceType').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: '#homebaseEvidanceModal',
    url: apiUrl + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.docsubtypemappingid,
            text: item.docsubtypename,
        }
    })
  }));

  $('#homebaseDisabledType').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: '#homebaseDisabledModal',
    url: apiUrl + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4/18',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.docsubtypemappingid,
            text: item.docsubtypename,
        }
    })
  }));

  $('#delegationDisabledType').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: '#delegationDisabledModal',
    url: apiUrl + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4/18',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.docsubtypemappingid,
            text: item.docsubtypename,
        }
    })
  }));

  $('#btn-disabled-homebase').click(function(){
    $('#homebasePositionHistoryId').val($(this).data('position_history_id'));
    $('#homebaseEmployeeIdentityNumber').val($(this).data('employee_identity'));
    $('#homebaseDisabledModal').modal('show');
  });

  $('#btn-disabled-delegation').click(function(){
    $('#delegationPositionHistoryId').val($(this).data('delegation_history_id'));
    $('#delegationEmployeeIdentityNumber').val($(this).data('employee_identity'));
    $('#delegationDisabledModal').modal('show');
  });

  $('#create-evidence-homebase').click(function(){
    $('#title-homebase').html(` {{ lang('Add Evidance') }}`);
    $('#submit-homebase').html(` {{ lang('Save') }}`);
    $("#submit-homebase").removeClass('btn-warning').addClass('btn-primary');
    $('#homebaseEvidanceId').val('');
    $('#homebaseEvidancePositionHistoryId').val('');
    $('#homebaseEvidanceEmployeeIdentify').val('');
    $('#homebaseEvidanceTitle').val('');
    $('#homebaseEvidanceNumber').val('');
    $('#homebaseEvidanceType').html('');
    $('#homebaseEvidanceDate').val('');
    $('#homebaseEvidanceDesc').html('');
    $('#homebaseEvidence').addClass('d-none');
    $('#homebaseEvidanceModal').modal('show');
  });

  $('.edit-evidence-homebase').click(function(){
    $('#title-homebase').html(` {{ lang('Edit Evidance') }}`);
    $('#submit-homebase').html(` {{ lang('Update') }}`);
    $("#submit-homebase").addClass('btn-warning').removeClass('btn-primary');
    $('#homebaseEvidanceId').val($(this).data('id'));
    $('#homebaseEvidancePositionHistoryId').val($(this).data('position_history_id'));
    $('#homebaseEvidanceEmployeeIdentify').val($(this).data('employee_identity'));
    $('#homebaseEvidanceTitle').val($(this).data('name'));
    $('#homebaseEvidanceNumber').val($(this).data('number'));
    $('#homebaseEvidanceType').html(`<option value="${$(this).data('subtype_mapping_id')}" selected>${$(this).data('subtype_mapping_name')}</option>`);
    $('#homebaseEvidanceDate').val(new Date($(this).data('date')).toISOString().split('T')[0]);
    $('#homebaseEvidanceDesc').html($(this).data('desc'));
    $('#homebaseEvidence').attr('href', $(this).data('file'));
    $('#homebaseEvidence').removeClass('d-none');
    $('#homebaseEvidanceModal').modal('show');
  });

  $('#formDisabledHomebase').submit(function(e){
    e.preventDefault();
    const form = $(this);
    const Disabled = new FormData();
    const PositionHistoryDocument = new FormData();
    PositionHistoryDocument.append('docsubtypemappingid', $('#homebaseDisabledType').val());
    PositionHistoryDocument.append('name', $('#homebaseTitle').val());
    PositionHistoryDocument.append('employeeidentitynumber', $('#homebaseEmployeeIdentityNumber').val());
    PositionHistoryDocument.append('url', $('#homebaseEvidanceDisabled')[0].files[0]);
    PositionHistoryDocument.append('number', $('#homebaseEvidanceNumber').val() ?? '');
    PositionHistoryDocument.append('desc', $('#homebaseEvidanceDesc').val() ?? '');
    Disabled.append('enddate', $('#homebaseEndDate').val());
    Disabled.append('activestatus', 0);
    Disabled.append('positionhistoryid', $('#homebasePositionHistoryId').val());
    Disabled.append('_method', 'PUT');
    $('#homebaseDisabledModal').modal('hide');
    loading();
    $.ajax({
      url: apiUrl + '/2a6c9948e4750924c0f8b37063f5b81d',
      type: 'POST',
      data: Disabled,
      contentType: false,
      processData: false,
      success: function(res){
        $.ajax({
          url: apiUrl + '/1706a7aaeeacd72074f364243a271dd9',
          type: 'POST',
          data: PositionHistoryDocument,
          async: false,
          contentType: false,
          processData: false,
          success: function(res){
            $.ajax({
              url: apiUrl + '/fe2c95096b1913e64661a5add605dd70',
              type: 'POST',
              async: false,
              data: {
                docid: res.docid,
                positionhistoryid: $('#homebasePositionHistoryId').val(),
              },
              success: function(res){
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: 'Data has been saved',
                });
                location.href = baseUrl + '/struktur-organisasi/kelola-posisi'
              },
              error: function(res){
                Swal.close();
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  html: 'Data failed to save<br>' + (JSON.parse(res.responseText).message ?? ''),
                });
              }
            });
          },
          error: function(){
            Swal.close();
            Swal.fire({
              icon: 'error',
              title: 'Error',
              html: 'Data failed to save<br>' + (JSON.parse(res.responseText).message ?? ''),
            });
          }
        });
      },
      error: function(res){
        Swal.close();
        Swal.fire({
          icon: 'error',
          title: 'Error',
          html: 'Data failed to save<br>' + (JSON.parse(res.responseText).message ?? ''),
        });
      }
    });
  });

  $('#formDisabledDelegation').submit(function(e){
    e.preventDefault();
    const form = $(this);
    const Disabled = new FormData();
    const PositionHistoryDocument = new FormData();
    PositionHistoryDocument.append('docsubtypemappingid', $('#delegationDisabledType').val());
    PositionHistoryDocument.append('name', $('#delegationTitle').val());
    PositionHistoryDocument.append('employeeidentitynumber', $('#delegationEmployeeIdentityNumber').val());
    PositionHistoryDocument.append('url', $('#delegationEvidanceDisabled')[0].files[0]);
    PositionHistoryDocument.append('number', $('#delegationEvidanceNumber').val() ?? '');
    PositionHistoryDocument.append('desc', $('#delegationEvidanceDesc').val() ?? '');
    Disabled.append('enddate', $('#delegationEndDate').val());
    Disabled.append('activestatus', 0);
    Disabled.append('delegationhistoryid', $('#delegationPositionHistoryId').val());
    Disabled.append('_method', 'PUT');
    $('#delegationDisabledModal').modal('hide');
    loading();
    $.ajax({
      url: apiUrl + '/6ec9505b9658033133974104a6275a7b',
      type: 'POST',
      data: Disabled,
      contentType: false,
      processData: false,
      success: function(res){
        $.ajax({
          url: apiUrl + '/e59c590b94400a3e35d13a35fcce58af',
          type: 'POST',
          data: PositionHistoryDocument,
          async: false,
          contentType: false,
          processData: false,
          success: function(res){
            $.ajax({
              url: apiUrl + '/99f411b3f19e6f880849cccea0536150',
              type: 'POST',
              async: false,
              data: {
                docid: res.docid,
                delegationhistoryid: $('#delegationPositionHistoryId').val(),
              },
              success: function(res){
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: 'Data has been saved',
                });
                location.href = baseUrl + '/struktur-organisasi/kelola-posisi'
              },
              error: function(res){
                Swal.close();
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  html: 'Data failed to save<br>' + (JSON.parse(res.responseText).message ?? ''),
                });
              }
            });
          },
          error: function(res){
            Swal.close();
            Swal.fire({
              icon: 'error',
              title: 'Error',
              html: 'Data failed to save<br>' + (JSON.parse(res.responseText).message ?? ''),
            });
          }
        });
      },
      error: function(res){
        Swal.close();
        Swal.fire({
          icon: 'error',
          title: 'Error',
          html: 'Data failed to save<br>' + (JSON.parse(res.responseText).message ?? ''),
        });
      }
    });
  });
  // STRUCTURE POSITION
  $('#struktural-category').select2(data_select2({
    placeholder: 'Select',
    url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b/0/1',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
    })
  }));

  $('#struktural-category').change(function(){
    $('#struktural-position').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/{{ $orgverid->orgverid }}/0/' + $(this).val() + '/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.positionid,
            text: item.name,
            strukturalWorklocation: item.worklocationname
        }
      })
    }));
  });
  // FUNCTIONAL ACADEMIC POSITION

  // FUNCTIONAL POSITION

  // DELEGATION
  let delegationPositionId = `{{ $delegation->position->position_category->id ?? '0' }}`;

  $('#delegation-type').select2(data_select2({
    placeholder: 'Select',
    url: apiUrl + '/bef29120a07c9c92cd0199599ae8f593',
    callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name + ' - ' + item.abbreviation,
        }
    })
  }));

  $('#delegation-category').select2(data_select2({
  placeholder: 'Select',
  url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b/0/1',
  callback: (response) => response.data.map(function(item) {
      return {
          id: item.id,
          text: item.name,
      }
  })
}));

if (delegationPositionId) {
  $('#delegation-position').select2(data_select2({
    placeholder: 'Select',
    url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/{{ $orgverid->orgverid }}/0/' + delegationPositionId + '/0/1',
    callback: (response) => response.data.map(function(item) {
      return {
        id: item.positionid,
        text: item.name,
        delegationWorklocation: item.worklocationname
      }
    })
  }));
} else {
  $('#delegation-category').change(function(){
    $('#delegation-position').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/{{ $orgverid->orgverid }}/0/' + $(this).val() + '/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.positionid,
            text: item.name,
            delegationWorklocation: item.worklocationname
        }
      })
    }));
  });
}

$('#delegation-position').change(function(){
  $('#delegation-work-location').val($(this).select2("data")[0].delegationWorklocation);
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
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <a class="btn btn-sm btn-secondary" href="{{ route('organizational-structure.struktur-organisasi') }}">{{ lang('Back') }}</a>
    </div>
    <div>
      <a class="btn btn-sm btn-primary" href="{{ route('organizational-structure.employee-position-sotk', $data->employment_status_history->employee_identify_number) }}">{{ lang('View Employee Position History') }}</a>
    </div>
  </div>
  <div class="card-body">
    <div class="card">
      <div class="card-header border-bottom mb-3 pb-3">
        <h5 class="mb-0">{{ lang('Employee Data') }}</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="{{ $data->position_structural_history ? 'col-md-6' : 'col-md-12' }}">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Name') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" value="{{ $data->fullname }}" readonly>
            </div>
          </div>
          <div class="col-md-6 {{ $data->position_structural_history ? '' : 'd-none' }}">
            <div class="mb-3">
              <label class="form-label">{{ lang('Structural Position') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" value="{{ $data->position_structural_history?->position?->detail_name ?? '' }}" readonly>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('NRP') }}</label>
              <input type="text" class="form-control" value="{{ $data->employment_status_history->employee_identify_number }}" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }}</label>
              <textarea class="form-control" readonly>{!! $data->position_history?->position?->detail_name ?? '' !!}</textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }}</label>
              <input type="text" class="form-control" value="{{ $data->employment_status_history?->employment_status?->detail_name ?? '' }}" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <textarea class="form-control" readonly>{!! $data->position_history?->position?->work_location?->detail_name ?? '' !!}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card expanded-card-trigger mt-4">
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#homebase">{{ lang('Homebase') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#structure">{{ lang('Structure Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-academic" role="tab" data-bs-toggle="tab" data-bs-target="#functional-academic">{{ lang('Functional Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-employment" role="tab" data-bs-toggle="tab" data-bs-target="#functional">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        {{-- HOMEBASE --}}
        <div class="tab-pane fade show active" id="homebase" role="tabpanel">
          @if ($data->position_history)
            @include('content.employment-position.nav-edit.edit-homebase')
          @else
            @include('content.employment-position.nav-edit.no-position')
          @endif
        </div>
        {{-- STRUCTURE POSITION --}}
        <div class="tab-pane fade" id="structure" role="tabpanel">
          @if ($data->position_structural_history)
            @include('content.employment-position.nav-edit.edit-structure')
          @else
            @include('content.employment-position.nav-edit.no-position')
          @endif
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional-academic" role="tabpanel">
          @if ($data->position_academic_history)
            @include('content.employment-position.nav-edit.edit-functional-academic')
          @else
            @include('content.employment-position.nav-edit.no-position')
          @endif
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional" role="tabpanel">
          @if ($data->position_functional_history)
            @include('content.employment-position.nav-edit.edit-functional')
          @else
            @include('content.employment-position.nav-edit.no-position')
          @endif
        </div>
        {{-- DELEGATION --}}
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          @if ($data->position_delegation_history)
            @include('content.employment-position.nav-edit.edit-delegation')
          @else
            @include('content.employment-position.nav-edit.no-position')
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL HOMEBASE EVIDANCE --}}
@include('content.employment-position.modals.homebase-evidance')

{{-- MODAL HOMEBASE DISABLED --}}
@include('content.employment-position.modals.homebase-disabled')

{{-- FUNCTIONAL ACADEMIC EVIDANCE MODAL --}}
@include('content.employment-position.modals.functional-ac-evidance')

{{-- FUNCTIONAL EVIDANCE MODAL --}}
@include('content.employment-position.modals.functional-evidance')

{{-- STRUKTURAL EVIDANCE MODAL --}}
@include('content.employment-position.modals.struktural-evidance')

{{-- DELEGATION EVIDANCE MODAL --}}
@include('content.employment-position.modals.delegation-evidance')

{{-- MODAL DELEGATION DISABLED --}}
@include('content.employment-position.modals.delegation-disabled')

@endsection
