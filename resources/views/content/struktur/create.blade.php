@extends('layouts/layoutMaster')
@section('title', lang('Employee Position Data'))

{{-- vendor css --}}
@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

{{-- vendor javascript --}}
@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/jquery-ui/jquery-ui.js') }}"></script>
@endsection


@section('page-script')
<script>
  $('document').ready(function(){
    const data_employee = [];
            $.ajax({
                url: apiUrl +
                '/employees?include=mapping_employee_user,employment_status_history,position_history.position&get_all=true',
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + authorization,
                    'key': apiKey
                },
                beforeSend: function() {
                    Swal.fire({
                        title: 'Please Wait !',
                        html: 'Processing Data',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                },
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        $.each(response.data, function(index, value) {
                            let employeeindentify = '';
                            let employeeposition = '';
                            let employeecategory = '';
                            let disabledposition = '';
                            let employeetruktural = '';
                            if (value.employment_status_history) {
                                if (value.employment_status_history.employee_identify_number) {
                                  employeeindentify = value.employment_status_history.employee_identify_number
                                  employeecategory = value.employment_status_history.employment_status_id
                                  disabledposition = value.employment_status_history
                                }

                            }
                            if (value.position_history) {
                              if (value.position_history.position) {
                                employeeposition = value.position_history.position.detail_name
                                employeetruktural = value.position_history
                              }

                            }
                            data_employee.push({
                                id: employeeindentify,
                                label: value.fullname,
                                position: employeeposition,
                                category: employeecategory,
                                positionhistory : disabledposition,
                            });
                        });
                    }
                }
            });

            $(`#id_lecturer`).autocomplete({
                source: data_employee,
                minLength: 3,
                select: function(event, ui) {
                    $(this).val(ui.item.label);
                    $('#lecturer').val(ui.item.id);
                    $('#faculty').val(ui.item.value);
                    $('#nrp').val(ui.item.id);
                    $('#employeePosition').val(ui.item.position);
                    $('#structuralPosition').val(ui.item.position);
                    $('#tabsHomebase').removeClass('d-none');
                    console.log(ui.item.positionhistory);
                    if (ui.item.category >= 1 && ui.item.category <= 3) {
                      $('.position').addClass('d-none');
                      $('.lecturer').removeClass('d-none');
                    } else {
                      $('.lecturer').addClass('d-none');
                      $('.position').removeClass('d-none');
                    }
                    if (ui.item.positionhistory) {
                      $('.position-history').removeClass('disabled');
                    }else{
                      $('.position-history').addClass('disabled');
                      Swal.fire({
                        title: "Confirmation",
                        text: "This employee does not yet have professional data. Do you want to add your profession first to the employee status menu?",
                        icon: "info",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#8799ae",
                        confirmButtonText: "OK"
                      }).then((result) => {
                        if (result.isConfirmed) {
                          window.location.href = baseUrl + "/data-wambo";
                        }
                      });

                    }
                    return false;
                }
            }).focus(function() {
                $(this).autocomplete("search", "");
            });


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
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-baseline border-bottom mb-3">
    <div><a class="btn btn-secondary" href="{{ route('organizational-structure.struktur-organisasi') }}">Back</a></div>
    <div><a class="btn btn-primary disabled position-history" href="">{{ lang('View Employee Position History') }}</a></div>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label">{{lang('Employee Name')}} <span class="text-danger">*</span></label>
          <input class="form-control" type="text" id="id_lecturer" placeholder="search lecturer name">
        </div>
        <div class="mb-3">
          <label class="form-label">{{lang('NRP')}}</label>
          <input class="form-control" type="text" id="nrp" placeholder="{{ lang('NRP') }}" readonly>
        </div>
        <div class="mb-3 position">
          <label class="form-label">{{lang('Position')}}</label>
          <input class="form-control" type="text" id="employeePosition" placeholder="{{ lang('Position') }}" readonly>
        </div>
        <div class="mb-3 lecturer d-none">
          <label class="form-label">{{lang('Homebase')}}</label>
          <input class="form-control" type="text" id="employeehomebase" readonly>
        </div>
      </div>
      <div class="col-md-6">
        <div class="mb-3 lecturer d-none">
          <label class="form-label">{{lang('Structural Position')}} <span class="text-danger">*</span></label>
          <input class="form-control" type="text" id="structuralPosition" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">{{lang('Employee Classification Details')}}</label>
          <input class="form-control" type="text" id="employeeClassification" placeholder="{{lang('Employee Classification Details')}}"  readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">{{lang('Work Location')}}</label>
          <input class="form-control" type="text" id="workLocation" placeholder="{{lang('Work Location')}}" readonly>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card d-none" id="tabsHomebase">
  <div class="card-body">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-homebase">{{ lang('Homebase') }}</button>
        </li>
        <li class="nav-item lecturer d-none">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#nav-struktural-position">{{ lang('Structural Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#nav-delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="nav-homebase" role="tabpanel">
          @include('content.struktur.tabs.homebase')
        </div>
        <div class="tab-pane fade" id="nav-struktural-position" role="tabpanel">
          @include('content.struktur.tabs.struktural-position')
        </div>
        <div class="tab-pane fade" id="nav-delegation" role="tabpanel">
          @include('content.struktur.tabs.delegation')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
