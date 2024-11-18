@extends('layouts/layoutMaster')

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
    let orgverid;
    $.ajax({
      url: apiUrl + '/4c76e10c981326a6fa92231afd15d068/0/1',
      type: 'GET',
      success: function(res){
        let orgverid = res.data[0].orgverid;
        toastr.success(res.data[0].orgvername + ' DIGUNAKAN');

        $('#employees').select2(data_select2({
          placeholder: 'Select',
          url: apiUrl + '/1353810d1a39470bf97548c0999801d0',
          callback: (response) => response.data.map(function(item) {
            return {
              id: item.userid,
              text: item.fullname,
              usrid: item.userid,
            }
          })
        }));

        $('#employees').change(function(){
          Swal.fire({
            title: 'Loading...',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading()
            },
          });
          let selectedUsrId = $(this).select2("data")[0].usrid;
          $.get(apiUrl + '/d07209edfe3cc7eff70dee0985469658/' + selectedUsrId, function(response){
            if (response.data.length == 0) {
              Swal.fire({
                position: "center",
                icon: "question",
                title: "Confirmation",
                text: "This employee does not yet have professional data. Do you want to add your profession first to the employee status menu?",
                showConfirmButton: true,
                showCancelButton: true,
                confirmButtonText: "OK",
                cancelButtonText: "Cancel",
                allowOutsideClick: false,
                confirmButtonColor: "#007bff",
                cancelButtonColor: "#dc3545",
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = baseUrl + "/status-pegawai/kelola-status/detail-status-pegawai/" + selectedUsrId;
                }
              });
            } else {
              $.ajax({
                url : apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + selectedUsrId,
                type: 'GET',
                success: function(response) {
                  $('.position-delegation').removeClass('d-none');
                  $('.expanded-card-trigger').removeClass('d-none');
                  if (response.Data[0].employment_type_id == 1) {
                    $('.employee-list').removeClass('col-md-12');
                    $('.structural-position').removeClass('d-none');
                    $('.functional-academic').removeClass('disabled');
                    $('.functional-employment').addClass('disabled');
                  } else {
                    $('.employee-list').addClass('col-md-12');
                    $('.structural-position').addClass('d-none');
                    $('.functional-academic').addClass('disabled');
                    $('.functional-employment').removeClass('disabled');
                  }
                  $('#employeePositionHistory').attr('href', baseUrl + '/kelola-posisi/sotk-pegawai/'+ response.Data[0].identify_number);
                  $('#employeePositionHistory').removeClass('disabled');
                  $('.employee-classification').val(response.Data[0].employee_status);
                  $('.employee-position').val(response.Data[0].positionname);
                  $('.employee-work-location').val(response.Data[0].worklocationname);
                  $('.employee-nrp').val(response.Data[0].identify_number);
                  $('.employeeIdentityNumber').val(response.Data[0].employee_identity_number);
                  $('#structural-position').val(response.Data[0].stucturalpositionname);
                  // POSITION HISTORY
                  $.ajax({
                    url: apiUrl + '/54a1ed72613fe023c6d66921ee66844f/0/'+ selectedUsrId +'/0/1',
                    type: 'GET',
                    success: function(response){
                      Swal.close();
                      if (response.data.length > 0) {
                        const prevHomebasePosition = response.data.filter(item => item.homebasestatus == 1);
                        const prevStructurePosition = response.data.filter(item => item.homebasestatus == 0);
                        $('#prevPositionHistoryId').val(prevHomebasePosition.length > 0 ? prevHomebasePosition[0].positionhistoryid : '');
                        $('#prevStructureHistoryId').val(prevStructurePosition.length > 0 ? prevStructurePosition[0].positionhistoryid : '');
                        $('.position-history').removeClass('disabled');
                        $('.position-history').attr('href', baseUrl + '/kelola-posisi/sotk-pegawai/'+ response.data[0].employeeidentitynumber);
                      } else {
                        $('.position-history').addClass('disabled');
                      }
                    }
                  });
                  // DELEGATION HISTORY
                  $.ajax({
                    url: apiUrl + '/2200e114e171737b3588a912a77db23d/0/'+ selectedUsrId + '/1/0',
                    type: 'GET',
                    success: function(res){
                      if (res.data.length > 0) {
                        $('#prevDelegationHistoryId').val(res.data[0].id);
                      } else {
                        $('#prevDelegationHistoryId').val('');
                      }
                    }
                  });
                }
              });
            }
          });
        });

        // HOMEBASE / JABATAN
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

        $("#homebasePositionCategory").change(function () {
          $('#homebasePosition').select2(data_select2({
            placeholder: 'Select',
              url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/'+orgverid+'/0/' + $(this).val() + '/0/1',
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

        $('#homebasePosition').change(function(){
          $('#homebaseWorkLocationName').val($(this).select2("data")[0].workLocation);
        });
        // END HOMEBASE / JABATAN

        // STRUTURAL JABATAN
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
            url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/'+orgverid+'/0/' + $(this).val() + '/0/1',
            callback: (response) => response.data.map(function(item) {
              return {
                  id: item.positionid,
                  text: item.name,
                  strukturalWorklocation: item.worklocationname
              }
            })
          }));
        });

        $('#struktural-position').change(function(){
          $('#struktural-work-location').val($(this).select2("data")[0].strukturalWorklocation);
        });
        // END STRUTURAL JABATAN

        // DELEGATION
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

        $('#delegation-category').change(function(){
          $('#delegation-position').select2(data_select2({
            placeholder: 'Select',
            url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/'+orgverid+'/0/' + $(this).val() + '/0/1',
            callback: (response) => response.data.map(function(item) {
              return {
                  id: item.positionid,
                  text: item.name,
                  delegationWorklocation: item.worklocationname
              }
            })
          }));
        });

        $('#delegation-position').change(function(){
          $('#delegation-work-location').val($(this).select2("data")[0].delegationWorklocation);
        });
        // END DELEGATION
      }
    });

    // EVIDANCE HOMEBASE TYPE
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

    // STRUKTURAL EVIDANCE TYPE
    $('#structuralEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#strukturalEvidanceModal',
      url: apiUrl + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

    // FUNCTIONAL TYPE
    $('#functionalType').change(function(){
      if ($(this).val() == 1) {
        $('#functionalSkill').removeClass('d-none');
        $('#functionalTalent').addClass('d-none');
      } else {
        $('#functionalSkill').addClass('d-none');
        $('#functionalTalent').removeClass('d-none');
      }
    });

    // HOMEBASE / JABATAN FORM
    $('#form-homebase').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const Homebase = new FormData();
      Homebase.append('positionid', $('#homebasePosition').val());
      Homebase.append('employeeidentitynumber', $('.employeeIdentityNumber').val());
      Homebase.append('startdate', $('#homebaseStartdate').val());
      Homebase.append('activestatus', 1);
      Homebase.append('homebasestatus', 1);
      loading();
      if ($('#prevPositionHistoryId').val()) {
        $.ajax({
          url: apiUrl + '/2a6c9948e4750924c0f8b37063f5b81d',
          type: 'POST',
          data: {
            positionhistoryid : $('#prevPositionHistoryId').val(),
            activestatus: 0,
            enddate: new Date().toISOString().split('T')[0],
            _method: 'PUT'
          },
          success: function(){
            toastr.success('Previous position has been successfully ended');
          },
          error: function(err){
            toastr.error('Failed to end the previous position');
          }
        });
      }
      $.ajax({
        url: apiUrl + '/8156e5d87e6526ec96b2f15fc1881917',
        type: 'POST',
        data: Homebase,
        contentType: false,
        processData: false,
        success: function(res){
          $.ajax({
            url: apiUrl + '/fe2c95096b1913e64661a5add605dd70',
            type: 'POST',
            async: false,
            data: {
              positionhistoryid: res.positionhistoryid,
              docid: $('#homebaseDocumentId').val()
            },
            success: function(){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Employee Homebase Successfully Added",
                showConfirmButton: false,
                timer: 1500
              });
              location.reload();
            },
            error: function(err){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "error",
                title: "Failed to add employee homebase",
                showConfirmButton: false,
                timer: 1500
              });
            }
          });
        },
        error: function(err){
          Swal.close();
          toastr.error('Failed to add employee homebase');
        }
      });
    });

    // EVIDANCE HOMEBASE
    $('#formEvidanceHomebase').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const HomebaseEvidance = new FormData();
      HomebaseEvidance.append('name', $('#homebaseEvidanceTitle').val());
      HomebaseEvidance.append('employeeidentitynumber', $('#employeeIdentityNumber').val());
      HomebaseEvidance.append('letternumber', $('#homebaseEvidanceNumber').val());
      HomebaseEvidance.append('docsubtypemappingid', $('#homebaseEvidanceType').val());
      HomebaseEvidance.append('start_date', $('#homebaseEvidanceDate').val());
      HomebaseEvidance.append('desc', $('#homebaseEvidanceDesc').val());
      if ($('#homebaseEvidanceFile')[0].files.length > 0) {
        HomebaseEvidance.append('url', $('#homebaseEvidanceFile')[0].files[0]);
      }
      HomebaseEvidance.append('_method', 'post');
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/1706a7aaeeacd72074f364243a271dd9',
        type: 'POST',
        data: HomebaseEvidance,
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
          $('.evidance-btn').addClass('disabled');
        },
        error: function(res){
          Swal.close();
          $.each((JSON.parse(res.responseText).data), function(i, e) {
            toastr.error(e);
            if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
              $(form).find("[name='" + i + "']").addClass('is-invalid');
              $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
              if ($(form).find("[name='" + i + "']").is(':radio')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if (focus) {
                  $(form).find("[name='" + i + "']").focus();
                  focus = false;
              }
            }
          });
        }
      })
    });
    // END HOMEBASE / JABATAN FORM

    // STRUKTURAL FORM
    $('#form-structural').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const Structural = new FormData();
      Structural.append('positionid', $('#struktural-position').val());
      Structural.append('employeeidentitynumber', $('.employeeIdentityNumber').val());
      Structural.append('startdate', $('#strukturalStartdate').val());
      Structural.append('activestatus', 1);
      Structural.append('homebasestatus', 0);
      loading();
      if ($('#prevStructureHistoryId').val()) {
        $.ajax({
          url: apiUrl + '/2a6c9948e4750924c0f8b37063f5b81d',
          type: 'POST',
          data: {
            positionhistoryid : $('#prevStructureHistoryId').val(),
            activestatus: 0,
            enddate: new Date().toISOString().split('T')[0],
            _method: 'PUT'
          },
          success: function(){
            toastr.success('Previous Structural Position has been successfully ended');
          },
          error: function(err){
            toastr.error('Failed to end the previous position');
          }
        });
      }
      $.ajax({
        url: apiUrl + '/8156e5d87e6526ec96b2f15fc1881917',
        type: 'POST',
        data: Structural,
        contentType: false,
        processData: false,
        success: function(res){
          $.ajax({
            url: apiUrl + '/fe2c95096b1913e64661a5add605dd70',
            type: 'POST',
            async: false,
            data: {
              positionhistoryid: res.positionhistoryid,
              docid: $('#strukturalDocumentId').val()
            },
            success: function(){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Employee Structural Successfully Added",
                showConfirmButton: false,
                timer: 1500
              });
              location.reload();
            },
            error: function(err){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "error",
                title: "Failed to add employee Structural",
                showConfirmButton: false,
                timer: 1500
              });
            }
          });
        },
        error: function(err){
          Swal.close();
          toastr.error('Failed to add employee Structural');
        }
      });
    });

    // EVIDANCE STRUKTURAL
    $('#form-evidance-struktural').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const StructuralEvidance = new FormData();
      StructuralEvidance.append('name', $('#strukturalEvidanceTitle').val());
      StructuralEvidance.append('employeeidentitynumber', $('#employeeIdentityNumber').val());
      StructuralEvidance.append('letternumber', $('#strukturalEvidanceNumber').val());
      StructuralEvidance.append('docsubtypemappingid', $('#structuralEvidanceType').val());
      StructuralEvidance.append('start_date', $('#strukturalEvidanceDate').val());
      StructuralEvidance.append('desc', $('#strukturalEvidanceDesc').val());
      if ($('#strukturalEvidanceFile')[0].files.length > 0) {
        StructuralEvidance.append('url', $('#strukturalEvidanceFile')[0].files[0]);
      }
      StructuralEvidance.append('_method', 'post');
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/1706a7aaeeacd72074f364243a271dd9',
        type: 'POST',
        data: StructuralEvidance,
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
          $('#strukturalDocumentId').val(response.docid);
          $('#strukturalEvidanceModal').modal('hide');
          $('.evidance-struktural-btn').addClass('disabled');
        },
        error: function(res){
          Swal.close();
          $.each((JSON.parse(res.responseText).data), function(i, e) {
            toastr.error(e);
            if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
              $(form).find("[name='" + i + "']").addClass('is-invalid');
              $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
              if ($(form).find("[name='" + i + "']").is(':radio')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if (focus) {
                  $(form).find("[name='" + i + "']").focus();
                  focus = false;
              }
            }
          });
        }
      })
    });
    // END STRUKTURAL FORM

    // DELEGATION FORM
    $('#form-delegation').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const Delegation = new FormData();
      Delegation.append('employeeidentitynumber', $('.employeeIdentityNumber').val());
      Delegation.append('positionid', $('#delegation-position').val());
      Delegation.append('positiontypeid', $('#delegation-type').val());
      Delegation.append('startdate', $('#delegationStartdate').val());
      Delegation.append('enddate', $('#delegationEnddate').val() ?? '');
      loading();
      if ($('#prevDelegationHistoryId').val()) {
        $.ajax({
          url: apiUrl + '/6ec9505b9658033133974104a6275a7b',
          type: 'POST',
          data: {
            delegationhistoryid : $('#prevDelegationHistoryId').val(),
            activestatus: 0,
            enddate: new Date().toISOString().split('T')[0],
            _method: 'PUT'
          },
          success: function(){
            toastr.success('Previous Delegation has been successfully ended');
          },
          error: function(err){
            toastr.error('Failed to end the previous Delegation');
          }
        });
      }
      $.ajax({
        url: apiUrl + '/af4af0cdc76361d810474c1d184a985a',
        type: 'POST',
        data: Delegation,
        contentType: false,
        processData: false,
        success: function(res){
          $.ajax({
            url: apiUrl + '/99f411b3f19e6f880849cccea0536150',
            type: 'POST',
            async: false,
            data: {
              delegationhistoryid: res.delegationhistoryid,
              docid: $('#delegationDocumentId').val()
            },
            success: function(){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Employee Delegation Successfully Added",
                showConfirmButton: false,
                timer: 1500
              });
              location.reload();
            },
            error: function(err){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "error",
                title: "Failed to add employee Delegation",
                showConfirmButton: false,
                timer: 1500
              });
            }
          });
        },
      });
    });

    // EVIDANCE DELEGATION
    $('#form-evidance-delegation').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const DelegationEvidance = new FormData();
      DelegationEvidance.append('name', $('#delegationEvidanceTitle').val());
      DelegationEvidance.append('employeeidentitynumber', $('#employeeIdentityNumber').val());
      DelegationEvidance.append('letternumber', $('#delegationEvidanceNumber').val());
      DelegationEvidance.append('startdate', $('#delegationEvidanceDate').val());
      DelegationEvidance.append('desc', $('#delegationEvidanceDesc').val());
      if ($('#delegationEvidanceFile')[0].files.length > 0) {
        DelegationEvidance.append('url', $('#delegationEvidanceFile')[0].files[0]);
      }
      DelegationEvidance.append('_method', 'post');
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/e59c590b94400a3e35d13a35fcce58af',
        type: 'POST',
        data: DelegationEvidance,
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
          $('#delegationDocumentId').val(response.docid);
          $('#delegationEvidanceModal').modal('hide');
          $('.evidance-delegation-btn').addClass('disabled');
        },
        error: function(res){
          Swal.close();
          $.each((JSON.parse(res.responseText).data), function(i, e) {
            toastr.error(e);
            if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
              $(form).find("[name='" + i + "']").addClass('is-invalid');
              $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
              if ($(form).find("[name='" + i + "']").is(':radio')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if (focus) {
                  $(form).find("[name='" + i + "']").focus();
                  focus = false;
              }
            }
          });
        }
      })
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
          <div class="employee-list col-md-6 col-md-12">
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
              <input type="text" class="form-control employee-nrp" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }}</label>
              <textarea class="form-control employee-position" readonly></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }}</label>
              <input type="text" class="form-control employee-classification" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <textarea class="form-control employee-work-location" readonly></textarea>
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
          <button type="button" class="nav-link functional-academic" role="tab" data-bs-toggle="tab" data-bs-target="#functional-academic">{{ lang('Fuctional Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-employment" role="tab" data-bs-toggle="tab" data-bs-target="#functional">{{ lang('Fuctional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        {{-- HOMEBASE --}}
        <div class="tab-pane fade show active" id="homebase" role="tabpanel">
          @include('content.employment-status.navs.create-homebase')
        </div>
        {{-- STRUCTURE POSITION --}}
        <div class="tab-pane fade" id="structure" role="tabpanel">
          @include('content.employment-status.navs.create-structure')
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional-academic" role="tabpanel">
          @include('content.employment-status.navs.create-functional-academic')
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional" role="tabpanel">
          @include('content.employment-status.navs.create-functional')
        </div>
        {{-- DELEGATION --}}
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          @include('content.employment-status.navs.create-delegation')
        </div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL HOMEBASE EVIDANCE --}}
@include('content.employment-status.modals.homebase-evidance')

{{-- FUNCTIONAL EVIDANCE MODAL --}}
@include('content.employment-status.modals.functional-evidance')

{{-- STRUKTURAL EVIDANCE MODAL --}}
@include('content.employment-status.modals.struktural-evidance')

{{-- DELEGATION EVIDANCE MODAL --}}
@include('content.employment-status.modals.delegation-evidance')

@endsection
