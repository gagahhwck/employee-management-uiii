@extends('layouts.layoutMaster')

@section('title', lang('SOTK Data'))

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
  $(document).ready(function() {
    $('#homebaseEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#homebaseEvidanceModal',
      url: "{{ config('api.ema') }}" + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

    $('#homebasePositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#homebasePosition').select2(data_select2({
      placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/0/0/{{ $homebase_history->category ?? '' }}',
        callback: (response) => response.data.map(function(item) {
          return {
            id: item.positionid,
            text: item.name,
            workLocation: item.worklocationname
          }
        })
      }));

    $('#delegation-type').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/bef29120a07c9c92cd0199599ae8f593',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name + ' - ' + item.abbreviation,
          }
      })
    }));

    $('#delegation-position-category').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#delegationPosition').select2(data_select2({
      placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e/0/0',
        callback: (response) => response.data.map(function(item) {
          return {
            id: item.positionid,
            text: item.name,
            workLocation: item.worklocationname
          }
        })
      }));

    $('.evidance-homebase-btn').click(function(){
      $('#homebaseEvidanceEmployeeIdentify').val($(this).data('employee_idenfify'));
      $('#homebaseEvidanceModal').modal('show');
    });

    $('#formEvidanceHomebase').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const DocEviHomebase = new FormData();
      DocEviHomebase.append('name', $('#homebaseEvidanceTitle').val());
      DocEviHomebase.append('employeeidentitynumber', $('.employee-identity').val());
      DocEviHomebase.append('letternumber', $('#homebaseEvidanceNumber').val());
      DocEviHomebase.append('docsubtypemappingid', $('#homebaseEvidanceType').val());
      DocEviHomebase.append('start_date', $('#homebaseEvidanceDate').val());
      DocEviHomebase.append('desc', $('#homebaseEvidanceDesc').val());
      if ($('#homebaseEvidanceFile')[0].files.length > 0) {
        DocEviHomebase.append('url', $('#homebaseEvidanceFile')[0].files[0]);
      }
      DocEviHomebase.append('_method', 'post');
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: "{{ config('api.ema') }}" + '/1706a7aaeeacd72074f364243a271dd9',
        type: 'POST',
        data: DocEviHomebase,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "success",
            title: response.message,
            showConfirmButton: false,
            timer: 1500
          });
          $('#homebaseDocumentId').val(response.docid);
          $('#homebaseEvidanceModal').modal('hide');
        },
      })
    });

    $('.btn-disabled').click(function(){
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      const formDisabledPosition = new FormData();
      const formDisabledDelegation = new FormData();
      formDisabledPosition.append('positionhistoryid', $('#homebasePositionHistoryId').val());
      formDisabledPosition.append('enddate', "{{ now() }}" );
      formDisabledPosition.append('activestatus', 0);
      formDisabledPosition.append('_method', 'put');
      formDisabledDelegation.append('delegationhistoryid', $('#delegationHistoryId').val());
      formDisabledDelegation.append('enddate', "{{ now() }}" );
      formDisabledDelegation.append('activestatus', 0);
      formDisabledDelegation.append('_method', 'put');
      // DISABLE POSITION
      $.ajax({
        url: "{{ config('api.ema') }}" + '/2a6c9948e4750924c0f8b37063f5b81d',
        type: 'POST',
        data: formDisabledPosition,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "success",
            title: response.message,
            showConfirmButton: false,
            timer: 1500
          });
          location.href = baseUrl + '/kelola-posisi';
        },
        error: function(response){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "error",
            title: response.responseJSON.message,
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
      // DISABLE DELEGATION
      $.ajax({
        url : "{{ config('api.ema') }}" + '/6ec9505b9658033133974104a6275a7b',
        type: 'POST',
        data: formDisabledDelegation,
        contentType: false,
        processData: false,
        success: function(response){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "success",
            title: response.message,
            showConfirmButton: false,
            timer: 1500
          });
          location.href = baseUrl + '/kelola-posisi';
        },
        error: function(response){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "error",
            title: response.responseJSON.message,
            showConfirmButton: false,
            timer: 1500
          });
        }
      })
    });

    $('#form-homebase').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const formDataHomebase = new FormData();
      formDataHomebase.append('positionhistoryid', $('#homebasePositionHistoryId').val());
      formDataHomebase.append('positionid', $('#homebasePosition').val());
      formDataHomebase.append('employeeidentitynumber', $('.employee-identity').val());
      formDataHomebase.append('startdate', $('#homebaseStartdate').val());
      formDataHomebase.append('activestatus', 1);
      formDataHomebase.append('homebasestatus', $('#homebaseHomebaseStatus').val());
      formDataHomebase.append('_method', 'put');
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      // UPDATE POSITION HISTORY
      $.ajax({
        url: "{{ config('api.ema') }}" + '/c113d920fca25d02d24aaf7cdb1d419c',
        type: 'POST',
        data: formDataHomebase,
        contentType: false,
        processData: false,
        success: function(response){
          const formMappingDoc = new FormData();
          const formUpdateActivePosition = new FormData();
          formMappingDoc.append('docid', $('#homebaseDocumentId').val());
          formMappingDoc.append('positionhistoryid', response.positionhistoryid);
          formUpdateActivePosition.append('positionhistoryid', $('#homebasePositionHistoryId').val());
          formUpdateActivePosition.append('enddate', "{{ now() }}" );
          formUpdateActivePosition.append('activestatus', 0);
          formUpdateActivePosition.append('_method', 'put');
          // UPDATE ACTIVE POSITION BY ID RIWAYAT POSISI
          $.ajax({
            url: "{{ config('api.ema') }}" + '/2a6c9948e4750924c0f8b37063f5b81d',
            type: 'POST',
            data: formUpdateActivePosition,
            contentType: false,
            processData: false,
            success: function(res){
              console.log(res);
            }
          });

          // MAPPING DOC
          $.ajax({
            url: "{{ config('api.ema') }}" + '/fe2c95096b1913e64661a5add605dd70',
            type: 'POST',
            data: formMappingDoc,
            contentType: false,
            processData: false,
            success: function(res){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: res.message,
                showConfirmButton: false,
                timer: 1500
              });
            }
          });
          location.reload();
        },
        error: function(res){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "error",
            title: res.responseJSON.message,
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    })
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
      <a class="btn btn-sm btn-primary" href="{{ route('organizational-structure.employee-position-sotk', $data->identifynumber) }}">{{ lang('View Employee Position History') }}</a>
    </div>
  </div>
  <div class="card-body">
    <div class="card">
      <div class="card-header border-bottom mb-3 pb-3">
        <h5 class="mb-0">{{ lang('Employee Data') }}</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="{{ $data->stucturalpositionid == null ? 'col-md-12' : 'col-md-6' }}">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Name') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" value="{{ $data->fullname }}" disabled>
            </div>
          </div>
          <div class="col-md-6 {{ $data->stucturalpositionid == null ? 'd-none' : '' }}">
            <div class="mb-3">
              <label class="form-label">{{ lang('Structural Position') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" value="{{ $data->stucturalpositionname }}" disabled>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('NRP') }}</label>
              <input type="text" class="form-control" value="{{ $data->identifynumber }}" disabled>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }}</label>
              <textarea class="form-control" disabled>{!! $data->positionname !!}</textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }}</label>
              <input type="text" class="form-control" value="{{ $data->employmentstatusname }}" disabled>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <textarea class="form-control"  disabled>{!! $data->worklocationname !!}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card mt-4">
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#homebase">{{ lang('Homebase') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#structure-position">{{ lang('Structure Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="homebase" role="tabpanel">
          @include('content.structure-organization.navs.edit-homebase')
        </div>
        <div class="tab-pane fade" id="structure-position" role="tabpanel">
          @include('content.structure-organization.navs.edit-structure')
        </div>
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          @include('content.structure-organization.navs.edit-delegation')
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
