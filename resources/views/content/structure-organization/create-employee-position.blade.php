@extends('layouts/layoutMaster')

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
    let orgverid = '';
    $.ajax({
      url: apiUrl + '/4c76e10c981326a6fa92231afd15d068/0/1',
      type: 'GET',
      success: function(response){
        let orgverid = response.data[0].orgverid;
        // DELEGATION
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
          console.log($(this).select2("data")[0].delegationWorklocation);
          $('#delegation-work-location').val($(this).select2("data")[0].delegationWorklocation);
        });

        // STRUKTURAL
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
          console.log($(this).select2("data")[0].strukturalWorklocation);
          $('#struktural-work-location').val($(this).select2("data")[0].strukturalWorklocation);
        });
      }


    })



    // HOMEBASE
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

    // STRUKTURAL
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
          url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/0/0/' + $(this).val(),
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
    })

    $('.employee-select').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/1353810d1a39470bf97548c0999801d0',
      callback: (response) => response.data.map(function(item) {
          return {
            id: item.userid,
            text: item.fullname,
            usrid: item.userid,
            identify: item.identifynumber,
            employmentStatusId: item.employmentstatusid,
            employmentStatusName: item.employmentstatusname,
            positionName: item.positionname,
            workLocation: item.worklocationname
          }
      })
    }));

    $('.employee-select').change(function(){
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      let selectedUsrId         = $(this).select2("data")[0].usrid;
      let selectedIndentify     = $(this).select2("data")[0].identify;
      let selectedStatusName    = $(this).select2("data")[0].employmentStatusName;
      let selectedPositionName  = $(this).select2("data")[0].positionName;
      let selectedWorkLocation  = $(this).select2("data")[0].workLocation;
      let selecteStatusId       = $(this).select2("data")[0].employmentStatusId;

      $.get(apiUrl + '/d07209edfe3cc7eff70dee0985469658/' + selectedUsrId, function(response){
        console.log(response.data[0]);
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
          if (response.data[0].employeetypename == 'DOSEN') {
            $('#homebaseHomebaseStatus').val(0);
          } else {
            $('#homebaseHomebaseStatus').val(1);
          }
          $.ajax({
            url : apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/' + selectedUsrId,
            type: 'GET',
            success: function(response) {
              $('.position-delegation').removeClass('d-none');
              $('.expanded-card-trigger').removeClass('d-none');
              if (response.Data[0].employment_type_id == 1) {
                $('.employee-list').removeClass('col-md-12');
                $('.structural-position').removeClass('d-none');
                $('.nav-structural-position').removeClass('disabled');
              } else {
                $('.employee-list').addClass('col-md-12');
                $('.structural-position').addClass('d-none');
                $('.nav-structural-position').addClass('disabled');
              }
              $('.employee-classification').val(selectedStatusName);
              $('.employee-position').val(selectedPositionName);
              $('.employee-work-location').val(selectedWorkLocation);
              $.ajax({
                url: apiUrl + '/54a1ed72613fe023c6d66921ee66844f/0/'+ selectedUsrId +'/0/1',
                type: 'GET',
                success: function(response){
                  Swal.close();
                  if (response.data.length > 0) {
                    $('.position-history-id').val(response.data[0].positionhistoryid);
                    $('.position-history').removeClass('disabled');
                    $('.position-history').attr('href', baseUrl + '/kelola-posisi/sotk-pegawai/'+ response.data[0].employeeidentitynumber);
                  } else {
                    $('.position-history').addClass('disabled');
                  }
                }
              })
            }
          })
          $('.employee-nrp').val(selectedIndentify);
          $('.employee-identity').val(selectedUsrId);
        }
      })
    });

    // START JABATAN(HOMEBASE)
      $('#form-homebase').submit(function(event){
        event.preventDefault();
        const form = $(this);
        const formDataHomebase = new FormData();
        formDataHomebase.append('employeeidentitynumber', $('.employee-identity').val());
        formDataHomebase.append('positionid', $('#homebasePosition').val());
        formDataHomebase.append('startdate', $('#homebaseStartdate').val());
        formDataHomebase.append('activestatus', $('#homebaseActiveStatus').val());
        formDataHomebase.append('homebasestatus', $('#homebaseHomebaseStatus').val());
        formDataHomebase.append('_method', 'post');
        Swal.fire({
          title: 'Loading...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading()
          },
        });
        // CREATE POSITION HISTORY
        $.ajax({
          url : apiUrl + '/8156e5d87e6526ec96b2f15fc1881917',
          type: 'POST',
          data: formDataHomebase,
          contentType: false,
          processData: false,
          success: function(response){
            const formMappingDoc = new FormData();
            formMappingDoc.append('docid', $('#homebaseDocumentId').val());
            formMappingDoc.append('positionhistoryid', response.positionhistoryid);
            if ($('.position-history-id').val()) {
              const formUpdateActivePosition = new FormData();
              formUpdateActivePosition.append('positionhistoryid', $('.position-history-id').val());
              formUpdateActivePosition.append('enddate', "{{ now() }}" );
              formUpdateActivePosition.append('activestatus', 0);
              formUpdateActivePosition.append('_method', 'PUT');
              // UPDATE POSITION HISTORY NON ACTIVE
              $.ajax({
                url: apiUrl + '/2a6c9948e4750924c0f8b37063f5b81d',
                type: 'POST',
                data: formUpdateActivePosition,
                async: false,
                contentType: false,
                processData: false,
                success: function(res){
                  Swal.fire({
                    position: "center",
                    icon: "success",
                    title: res.message,
                    showConfirmButton: false,
                  });
                },
                eror: function(res){
                  Swal.close();
                  Swal.fire({
                    position: "center",
                    icon: "error",
                    title: res.responseJSON.message,
                    showConfirmButton: false,
                  });
                }
              })
            }
            // CREATE POSITION HISTORY DOCUMENT
            $.ajax({
              url: apiUrl + '/fe2c95096b1913e64661a5add605dd70',
              type: 'POST',
              data: formMappingDoc,
              contentType: false,
              processData: false,
              success: function(response){
                Swal.close();
                Swal.fire({
                  position: "center",
                  icon: "success",
                  title: response.message,
                  showConfirmButton: false,
                });
                $('.btn-homebase').addClass('disabled');
                location.href = baseUrl + '/kelola-posisi';
              },
              error: function(res){
                Swal.close();
                Swal.fire({
                  position: "center",
                  icon: "error",
                  title: res.responseJSON.message,
                  showConfirmButton: false,
                });
              }
            })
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
        })
      });

      // EVIDANCE HOMEBASE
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
          url: apiUrl + '/1706a7aaeeacd72074f364243a271dd9',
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
    // END JABATAN(HOMEBASE)

    // START STRUKTURAL(JABATAN STRUKTURAL)
    $('#form-structural').submit(function(event){
        event.preventDefault();
        const form = $(this);
        const formStructural = new FormData();
        formStructural.append('employeeidentitynumber', $('.employee-identity').val());
        formStructural.append('positionid', $('#struktural-position').val());
        formStructural.append('startdate', $('#strukturalStartdate').val());
        formStructural.append('activestatus', '1');
        formStructural.append('homebasestatus', '0');
        formStructural.append('_method', 'post');
        Swal.fire({
          title: 'Loading...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading()
          },
        });
        // CREATE POSITION HISTORY
        $.ajax({
          url : apiUrl + '/8156e5d87e6526ec96b2f15fc1881917',
          type: 'POST',
          data: formStructural,
          contentType: false,
          processData: false,
          success: function(response){
            const formMappingDoc = new FormData();
            formMappingDoc.append('docid', $('#strukturalDocumentId').val());
            formMappingDoc.append('positionhistoryid', response.positionhistoryid);
            // CREATE POSITION HISTORY DOCUMENT
            $.ajax({
              url: apiUrl + '/fe2c95096b1913e64661a5add605dd70',
              type: 'POST',
              data: formMappingDoc,
              contentType: false,
              processData: false,
              success: function(response){
                Swal.close();
                Swal.fire({
                  position: "center",
                  icon: "success",
                  title: response.message,
                  showConfirmButton: false,
                });
                $('.btn-homebase').addClass('disabled');
                location.href = baseUrl + '/kelola-posisi';
              },
              error: function(res){
                Swal.close();
                Swal.fire({
                  position: "center",
                  icon: "error",
                  title: res.responseJSON.message,
                  showConfirmButton: false,
                });
              }
            })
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
        })
      });

      // EVIDANCE STRUKTURAL
      $('#form-evidance-struktural').submit(function(event){
        event.preventDefault();
        const form = $(this);
        const DocEviStructural = new FormData();
        DocEviStructural.append('name', $('#strukturalEvidanceTitle').val());
        DocEviStructural.append('employeeidentitynumber', $('.employee-identity').val());
        DocEviStructural.append('letternumber', $('#strukturalEvidanceNumber').val());
        DocEviStructural.append('docsubtypemappingid', $('#structuralEvidanceType').val());
        DocEviStructural.append('start_date', $('#strukturalEvidanceDate').val());
        DocEviStructural.append('desc', $('#strukturalEvidanceDesc').val());
        if ($('#strukturalEvidanceFile')[0].files.length > 0) {
          DocEviStructural.append('url', $('#strukturalEvidanceFile')[0].files[0]);
        }
        DocEviStructural.append('_method', 'post');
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
          data: DocEviStructural,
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
    // END STRUKTURAL(JABATAN STRUKTURAL)

    // START DELEGATION(PENUGASAN)
      $('#form-delegation').submit(function(event){
        event.preventDefault();
        const form = $(this);
        const formDataDelegation = new FormData();
        formDataDelegation.append('employeeidentitynumber', $('.employee-identity').val());
        formDataDelegation.append('positionid', $('#delegation-position').val());
        formDataDelegation.append('positiontypeid', $('#delegation-type').val());
        formDataDelegation.append('startdate', $('#delegationStartdate').val());
        formDataDelegation.append('enddate', $('#delegationEnddate').val());
        formDataDelegation.append('_method', 'post');
        Swal.fire({
          title: 'Loading...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading()
          },
        });
        // CREATE DELEGATION HISTORY
        $.ajax({
          url: apiUrl + '/af4af0cdc76361d810474c1d184a985a',
          type: 'POST',
          data: formDataDelegation,
          contentType: false,
          processData: false,
          success: function(response){
            const formMappingDocDelegation = new FormData();
            formMappingDocDelegation.append('docid', $('#delegationDocumentId').val());
            formMappingDocDelegation.append('delegationhistoryid', response.delegationhistoryid);

            // MAPPING DOC
            $.ajax({
              url: apiUrl + '/99f411b3f19e6f880849cccea0536150',
              type: 'POST',
              data: formMappingDocDelegation,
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
                $('.btn-delegation').addClass('disabled');
                location.reload();
              }
            });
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
            location.reload();
          }
        });
      })

      // EVIDANCE DELEGATION
      $('#form-evidance-delegation').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const formDataDelegationEvidance = new FormData();
        formDataDelegationEvidance.append('employeeidentitynumber', $('.employee-nrp').val());
        formDataDelegationEvidance.append('name', $('#delegationEvidanceTitle').val());
        formDataDelegationEvidance.append('letternumber', $('#delegationEvidanceNumber').val());
        formDataDelegationEvidance.append('start_date', $('#delegationEvidanceDate').val());
        formDataDelegationEvidance.append('desc', $('#delegationEvidanceDesc').val());
        if ($('#delegationEvidanceFile')[0].files.length > 0) {
          formDataDelegationEvidance.append('url', $('#delegationEvidanceFile')[0].files[0]);
        }
        formDataDelegationEvidance.append('_method', 'post');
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
          data: formDataDelegationEvidance,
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
    // END DELEGATION(PENUGASAN)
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
      <a class="btn btn-sm btn-primary position-history disabled" href="">{{ lang('View Employee Position History') }}</a>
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
              <select class="form-select employee-select"></select>
            </div>
          </div>
          <div class="structural-position col-md-6 d-none">
            <div class="mb-3">
              <label class="form-label">{{ lang('Structural Position') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" readonly>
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
          <button type="button" class="nav-link nav-structural-position" role="tab" data-bs-toggle="tab" data-bs-target="#structure-position">{{ lang('Structure Position') }}</button>
        </li>
        {{-- <li class="nav-item">
          <button type="button" class="nav-link nav-executive-position" role="tab" data-bs-toggle="tab" data-bs-target="#executive-position">{{ lang('Executive Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link nav-academic-functional-position" role="tab" data-bs-toggle="tab" data-bs-target="#academic-functional-position">{{ lang('Academic Functional Position') }}</button> --}}
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        {{-- HOMEBASE --}}
        <div class="tab-pane fade show active" id="homebase" role="tabpanel">
          @include('content.structure-organization.navs.create-homebase')
        </div>
        {{-- STRUCTURE POSITION --}}
        <div class="tab-pane fade" id="structure-position" role="tabpanel">
          @include('content.structure-organization.navs.create-structure')
        </div>
        {{-- EXECUTIVE POSITION --}}
        <div class="tab-pane fade" id="executive-position" role="tabpanel">
          <p>UNDER MAINTENANCE</p>
        </div>
        {{-- ACADEMIK FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="academic-functional-position" role="tabpanel">
          <p>UNDER MAINTENANCE</p>
        </div>
        {{-- DELEGATION --}}
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          @include('content.structure-organization.navs.create-delegation')
        </div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL HOMEBASE EVIDANCE --}}
@include('content.structure-organization.modals.homebase-evidance')

{{-- STRUKTURAL EVIDANCE MODAL --}}
@include('content.structure-organization.modals.struktural-evidance')

{{-- DELEGATION EVIDANCE MODAL --}}
@include('content.structure-organization.modals.delegation-evidance')

@endsection
