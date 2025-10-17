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
  $(document).ready(function() {
    const orgverid = @json(isset($orgverid) ? $orgverid : null);

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // ===================================== section select and change =====================================
    $('#employees').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/1353810d1a39470bf97548c0999801d0', // GetEmployeeActive
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.userid,
          text: item.fullname
        };
      })
    }));

    $('#homebasePositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b', // GetPositionCategory
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#homebasePositionCategory').change(function () {
      $('#homebasePosition').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e' + (orgverid != null ? '/' + orgverid : '') + '/0/' + $(this).val() + '/0/1', // GetPosition
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.positionid,
            text: item.name,
            worklocationname: item.worklocationname
          };
        })
      }));
    });

    $('#homebasePosition').on('select2:select', function (e) {
      let data = e.params.data;
      $('#homebaseWorkLocationName').val(data.worklocationname);
    });

    $('#employees').on('change', function () {
      showLoading();
      const selectedUsrId = $(this).val();

      $.get(apiUrl + '/1353810d1a39470bf97548c0999801d0/' + selectedUsrId, function (response) { // GetEmploymentStatusHistory
        if (response.data.length === 0) {
          // Handle no data case
          hideLoading();
          Swal.fire({
            position: "center",
            icon: "question",
            title: "{{ lang('Confirmation') }}",
            text: "{{ lang('This employee does not yet have professional data. Do you want to add your profession first to the employee status menu') }}?",
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonText: "{{ lang('OK') }}",
            cancelButtonText: "{{ lang('Cancel') }}",
            allowOutsideClick: false,
            confirmButtonColor: "#007bff",
            cancelButtonColor: "#dc3545"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = baseUrl + "/status-pegawai/kelola-status/detail-status-pegawai/" + selectedUsrId;
            } else {
              location.reload();
            }
          });
        } else {
          $.get(apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + selectedUsrId, function (res) { // GetEmployee
            hideLoading();
            const emp = res.Data[0];
            console.log(emp);

            $('.position-delegation').removeClass('d-none');
            $('.expanded-card-trigger').removeClass('d-none');
            if (emp.positionname) {
              $('.structure-option-1').removeClass('d-none');
              $('.structure-option-2').addClass('d-none');
            } else {
              $('.structure-option-1').addClass('d-none');
              $('.structure-option-2').removeClass('d-none');
            }
            if (emp.employment_type_id == 1) {
              $('#employee-list').removeClass('col-md-12');
              $('.structural-position').removeClass('d-none');
              $('.functional-academic').removeClass('disabled');
              $('.functional-employment').addClass('disabled');
            } else {
              $('#employee-list').addClass('col-md-12');
              $('.structural-position').addClass('d-none');
              $('.functional-academic').addClass('disabled');
              $('.functional-employment').removeClass('disabled');
            }

            $('#employeePositionHistory').attr('href', baseUrl + '/struktur-organisasi/kelola-posisi/sotk-pegawai/' + emp.identify_number);
            $('#employeePositionHistory').removeClass('disabled');
            $('#employee-classification').val(emp.employee_status);
            $('#employee-position').val(emp.positionname);
            $('#employee-work-location').val(emp.worklocationname);
            $('#employee-nrp').val(emp.identify_number);
            $('#structural-position').val(emp.stucturalpositionname);
          });
        }
      });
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
      <a class="btn btn-sm btn-primary disabled" id="employeePositionHistory" href="">{{ lang('View Employee Position History') }}</a>
    </div>
  </div>
  <div class="card-body">
    <div class="card">
      <div class="card-header border-bottom mb-3 pb-3">
        <h5 class="mb-0">{{ lang('Employee Data') }}</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 col-md-12" id="employee-list">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Name') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="employees"></select>
            </div>
          </div>
          <div class="structural-position col-md-6 d-none">
            <div class="mb-3">
              <label class="form-label">{{ lang('Structural Position') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" id="structural-position" readonly>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('NRP') }}</label>
              <input type="text" class="form-control" id="employee-nrp" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }}</label>
              <textarea class="form-control" id="employee-position" readonly></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }}</label>
              <input type="text" class="form-control" id="employee-classification" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <textarea class="form-control" id="employee-work-location" readonly></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card expanded-card-trigger d-none mt-4">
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
          @include('content.employment-position.navs.homebase')
        </div>
        {{-- STRUCTURE POSITION --}}
        <div class="tab-pane fade" id="structure" role="tabpanel">
          <div class="structure-option-1">
            @include('content.employment-position.navs.structure')
          </div>
          <div class="structure-option-2 badge bg-warning text-dark p-3 d-none">
            <h5>{{ lang('Attention') }}</h5>
            <p>{{ lang('This employee does not yet have original position data, please add the original position data first before adding the structural position data.') }}</p>

          </div>
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional-academic" role="tabpanel">
          @include('content.employment-position.navs.functional-academic')
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional" role="tabpanel">
          @include('content.employment-position.navs.functional')
        </div>
        {{-- DELEGATION --}}
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          @include('content.employment-position.navs.delegation')
        </div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL HOMEBASE EVIDANCE --}}
@include('content.employment-position.modals.homebase-evidance')

{{-- FUNCTIONAL ACADEMIC EVIDANCE MODAL --}}
@include('content.employment-position.modals.functional-ac-evidance')

{{-- FUNCTIONAL EVIDANCE MODAL --}}
@include('content.employment-position.modals.functional-evidance')

{{-- STRUKTURAL EVIDANCE MODAL --}}
@include('content.employment-position.modals.struktural-evidance')

{{-- DELEGATION EVIDANCE MODAL --}}
@include('content.employment-position.modals.delegation-evidance')

<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>

@endsection
