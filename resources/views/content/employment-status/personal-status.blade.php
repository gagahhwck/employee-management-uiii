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

    $('.add-classification').on('click', function() {
      $('#title-classification').text('Add Employee Classification Details');
      $('#btn-submit-classification').text('Save');
      $('#btn-submit-classification').addClass('btn-primary');
      $('#classificationStatusId').val($(this).data('status_history_id'));
      $('#employeeIdentityNumber').val($(this).data('id'));
      $('#classificationName').val($(this).data('name'));
      $('#classificationNrp').val($(this).data('identify'));
      if ($('#classificationNrp').val() == '') {
        $('#classificationNrp').attr('readonly', false);
      }
      if ($(this).data('permission')) {
        $('#classificationActiveStatus').val(1);
      } else {
        $('#classificationActiveStatus').val(0);
      }
      $('#classificationDocId').val('');
      $('#employeeClassificationDetails').html('');
      $('#employeeClassificationStatus').html('');
      $('#classificationStartDate').val('');
      $('#classificationServantNip').val('');
      $('#classificationNidnK').val('');
      $('#permissionApprovalClassification').val($(this).data('permission'));
      $('#methodClassification').val('POST');
      $('#endpointClassification').val('/264e2674d0df7a97d6613775e5d50de4');
      $('#endpointClassficationMapping').val('/5c99d26b5320d28a5893593d34b244ee');
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/d07209edfe3cc7eff70dee0985469658/'+$(this).data('id')+'/0/1',
        type: 'GET',
        success: function(response){
          Swal.close();
          console.log(response);
          $('#classificationModal').modal('show');
          if (response.data.length > 0) {
            $('#existStatusHistory').val(response.data[0].employmentstatushistoryid);
          }
        }
      })
    });

    $('.show-classification').click(function(){
      loading();
      $.ajax({
        url: apiUrl + '/f0ea47a99c8f6b9d420bbfa284ba5c2d/0/'+$(this).data("status_history_id")+'/0/'+$(this).data("id"),
        type: 'GET',
        success: function(response){
          Swal.close();
          console.log(response.data[0]);
          $('.pdf-classification').attr('src', response.data[0].docurl);
          $('#title-classification-detail').text('Employee Classification Document');
          $('#classificationDetailModal').modal('show');
        }
      });
    });

    $('.edit-classification').click(function(){
      $('#title-classification').text('Edit Employee Classification Details');
      $('#btn-submit-classification').text('Save');
      $('#btn-submit-classification').addClass('btn-warning');
      $('#classificationName').val($(this).data('name'));
      $('#classificationNrp').val($(this).data('identify'));
      if ($('#classificationNrp').val() == '') {
        $('#classificationNrp').attr('readonly', false);
      }
      $('#employeeClassificationDetails').html('<option value='+$(this).data("employee_type")+' selected>'+$(this).data("employee_type_name")+'</option>');
      $('#employeeClassificationStatus').html('<option value='+$(this).data("employee_status")+' selected>'+$(this).data("employee_status_name")+'</option>');
      $('#classificationStartDate').val($(this).data('start_date'));
      $('#classificationServantNip').val($(this).data('civil_servant'));
      $('#classificationNidnK').val($(this).data('inst_number'));
      $('#permissionApprovalClassification').val($(this).data('permission'));
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/f0ea47a99c8f6b9d420bbfa284ba5c2d/0/'+$(this).data("status_history_id")+'/0/'+$(this).data("id"),
        type: 'GET',
        success: function(response){
          $('#classificationDocId').val(response.data[0].docid);
          $('.evidance-exist').attr('href', response.data[0].docurl);
          if (response.data.length) {
            $('.evidance-exist').removeClass('d-none');
          }
          Swal.close();
          $('#classificationModal').modal('show');
        }
      })
      $('#methodClassification').val('PUT');
      $('#endpointClassification').val('/48a5284dd87feb48941873c18eef3f54');
      $('#endpointClassficationMapping').val('/38c50bf1509b6c36a6f57028ce9ed432');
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

    $('.add-evid-class-btn').click(function(){
      $('#methodEvidClassification').val('post');
      $('.title-evidClassfi').html('Add Evidance');
      $('.btn-evid-classfi-submit').html('Save');
      $('.btn-evid-classfi-submit').addClass('btn-primary');
    });

    $('#classificationEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#classificationEvidanceModal',
      url: apiUrl + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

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

    $('#classificationNrp').keyup(function() {
      let inputNrp = $(this).val();
      inputNrp = inputNrp.replace(/[^0-9]/g, '');

      if (inputNrp.length > 14) {
        $('#classificationNrp').addClass('is-invalid');
        $('.feedback-nrp').addClass('text-danger');
        $('.feedback-nrp').html('NRP tidak boleh lebih dari 14 karakter');
      } else {
        $('#classificationNrp').removeClass('is-invalid');
        $.ajax({
          url: apiUrl + '/d07209edfe3cc7eff70dee0985469658/0/0/all/' + $(this).val(),
          type: 'GET',
          success: function(response){
            if (response.data.length > 0) {
              $('.feedback-nrp').html('NRP sudah digunakan');
              $('.feedback-nrp').addClass('text-danger');
              $('.feedback-nrp').removeClass('text-success');
            } else {
              $('.feedback-nrp').html('NRP dapat digunakan');
              $('.feedback-nrp').addClass('text-success');
              $('.feedback-nrp').removeClass('text-danger');
            }
          }
        })
      }
    });

    $('.btn-close-evid-class').on('click', function() {
      $('#classificationEvidanceModal').modal('hide');
      $('#classificationModal').modal('show');
    });

    $('#formClassificationEmployee').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const DataClassification = new FormData();
      const MappingDocClassification = new FormData();
      const ApprovalClassification = new FormData();
      const nonactiveExistStatusHistory = new FormData();
      DataClassification.append('employeeidentitynumber', $('#employeeIdentityNumber').val());
      DataClassification.append('employeeidentifynumber', $('#classificationNrp').val());
      DataClassification.append('employmentstatusid', $('#employeeClassificationDetails').val());
      DataClassification.append('startdate', $('#classificationStartDate').val());
      DataClassification.append('activestatus', $('#classificationActiveStatus').val());
      DataClassification.append('employmentcategoryid', $('#employeeClassificationStatus').val());
      DataClassification.append('civilservantnumber', $('#classificationServantNip').val());
      DataClassification.append('instidentitynumber', $('#classificationNidnK').val());
      MappingDocClassification.append('docid', $('#classificationDocId').val());
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + $('#endpointClassification').val(),
        type: 'POST',
        data: DataClassification,
        contentType: false,
        processData: false,
        success: function(response){
          MappingDocClassification.append('employmentstatushistoryid', response.employmentstatushistoryid);
          ApprovalClassification.append('employmentstatushistoryid', response.employmentstatushistoryid);
          ApprovalClassification.append('approvalstatus', 1);
          ApprovalClassification.append('approvaldate', "{{ now() }}");
          ApprovalClassification.append('approvalcomment', 'OK');
          ApprovalClassification.append('activestatus', 1);
          ApprovalClassification.append('_method', 'PUT');
          let messageResponse = response.message;
          // approved status if admin
          if ($('#permissionApprovalClassification').val() == '1') {
            $.ajax({
              url : apiUrl + '/4b341b52e3424df25a5f173a01e421c2',
              type: 'POST',
              data: ApprovalClassification,
              contentType: false,
              processData: false,
              success: function(response){
                console.log(response);
              }
            })
          }
          // if data exist status active
          if ($('#existStatusHistory').val()) {
            nonactiveExistStatusHistory.append('activestatus', 0);
            nonactiveExistStatusHistory.append('enddate', "{{ now() }}");
            nonactiveExistStatusHistory.append('employmentstatushistoryid', $('#existStatusHistory').val());
            nonactiveExistStatusHistory.append('_method', 'PUT');
            $.ajax({
              url: apiUrl + '/54cf91b5670fd7c3e85332beff4bbcbc',
              type: 'post',
              data: nonactiveExistStatusHistory,
              contentType: false,
              processData: false,
              success: function(response){
                console.log(response);
              }
            })
          }
          $.ajax({
            url: apiUrl + $('#endpointClassficationMapping').val(),
            type: 'POST',
            data: MappingDocClassification,
            contentType: false,
            processData: false,
            success: function(response){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: messageResponse,
                showConfirmButton: false,
                timer: 1500
              });
              location.reload();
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
    })

    $('#formEvidanceClassifiction').submit(function(e) {
      e.preventDefault();
      const form = $(this);
      const DocEviClassification = new FormData();
      DocEviClassification.append('employeeidentitynumber', $('#classificationEvidanceIdentity').val());
      DocEviClassification.append('name', $('#classificationEvidanceTitle').val());
      DocEviClassification.append('letternumber', $('#classificationEvidanceNumber').val());
      DocEviClassification.append('docsubtypemappingid', $('#classificationEvidanceType').val());
      DocEviClassification.append('start_date', $('#classificationEvidanceDate').val());
      if ($('#classificationEvidanceFile').prop('files').length > 0) {
        DocEviClassification.append('url', $('#classificationEvidanceFile').prop('files')[0]);
      }
      DocEviClassification.append('desc', $('#classificationEvidanceDesc').val() ?? "");
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/d0d381539195952bebe3518c56db64da',
        type: 'POST',
        data: DocEviClassification,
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
          $('#classificationEvidanceModal').modal('hide');
          $('#classificationModal').modal('show');
          $('#classificationDocId').val(response.docid);
          $('.add-evid-class-btn').addClass('disabled');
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
    // ===== FUNCTIONAL =====
    $('.add-functional').click(function(){
      $('#functionalModal').modal('show');
      $('#title-functional').text('Add Functional Promotion');
    });
    // ===== INPASSING AND PROMOTION =====

    $('.add-inpassing').on('click', function() {
      $('#title-inpassing').text('Add Inpassing and Promotion');
      $('#btn-submit-inpassing').text('Save');
      $('#btn-submit-inpassing').addClass('btn-primary');
      $('#inpassingIdentityNumber').val($(this).data('id'));
      $('#inpassingName').val($(this).data('name'));
      $('#inpassingNrp').val($(this).data('identify'));
      $('#methodInpassing').val('POST');
      $('#inpassingModal').modal('show');
      if ($(this).data('permission')) {
        $('#inpassingActiveStatus').val(1);
      } else {
        $('#inpassingActiveStatus').val(0);
      }
      $('#permissionApprovalInpassing').val($(this).data('permission_inpassing'));
      $('#endpointInpassing').val('/0ddc7b631a09aeef5ab174d68be236f2');
      $('#endpointInpassingMapping').val('/d8d6fb0ba14ff1be59151d13ec97baa6');
      loading();
      $.ajax({
        url: apiUrl + '/451e7d5daeb8e7fe3f3e904d51cf0afe/' + $(this).data('rank_id')
      });
      $.ajax({
        url: apiUrl + '/af242c955b79a62d78df57ea84168e42/'+$(this).data('id')+'/0/1',
        type: 'GET',
        success: function(response){
          Swal.close();
          $('#inpassingModal').modal('show');
          if (response.data.length > 0) {
            $('#existRankHistory').val(response.data[0].employmentrankfunctionhistoryid);
          }
        }
      });
    });

    $('.edit-inpassing').click(function(){
      $('#title-inpassing').text('Edit Inpassing and Promotion');
      $('#btn-submit-inpassing').text('Update');
      $('#btn-submit-inpassing').addClass('btn-warning');
      $('#endpointInpassing').val('/2b3f3b26fd2f7cd2ffcac5aa21a0226d');
      $('#endpointInpassingMapping').val('/1de4195c9938c964df12f52e57efa6c8');
      loading();
      $.ajax({
        url: apiUrl + '/af242c955b79a62d78df57ea84168e42/' + $(this).data('inpassing_identity_number') +'/'+ $(this).data('rank_history_id') + '/1',
        type: 'GET',
        success: function(res){
          resData = res.data[0];
          $.ajax({
            url: apiUrl + '/451e7d5daeb8e7fe3f3e904d51cf0afe/0/' + resData.employmentrankfunctionhistoryid + '/0/' + resData.employeeidentitynumber,
            type: 'GET',
            success: function(r){
              Swal.close();
              docData = r.data[0];
              console.log(docData);

              $('#inpassingModal').modal('show');
            }
          });
          $('#inpassingActiveStatus').val(resData.activestatus);
          $('#inpassingName').val(resData.fullname);
          $('#inpassingNrp').val(resData.employeeidentifynumber);
          $('#inpassingRank').html('<option value="'+resData.employmentrankid+'" selected>'+resData.employmentrankname+'</option>');
          $('#inpassingStartDate').val(resData.startdate.split(' ')[0]);
          $('#inpassingEndDate').val(resData.enddate ? resData.enddate.split(' ')[0] : '');
        }
      });
      // $.ajax({
      //   url: apiUrl + '/af242c955b79a62d78df57ea84168e42/'+$(this).data('id')+'/0/1',
      //   type: 'GET',
      //   success: function(response){
      //     Swal.close();
      //     console.log(response);
      //     $('#inpassingModal').modal('show');
      //     if (response.data.length > 0) {
      //       $('#existRankHistory').val(response.data[0].employmentrankfunctionhistoryid);
      //     }
      //   }
      // });
    });

    $('.btn-close-evid-inpass').on('click', function() {
      $('#inpassingEvidanceModal').modal('hide');
      $('#inpassingModal').modal('show');
    });

    $('.add-evid-inpass-btn').click(function(){
      $('#methodEvidInpassing').val('post');
      $('.title-evidInpassing').html('Add Evidance');
      $('.btn-evid-evidInpassing').html('Save');
      $('.btn-evid-evidInpassing').addClass('btn-primary');
    });

    $('#inpassingEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#inpassingEvidanceModal',
      url: apiUrl + '/5e92c6f93fbe3bc3c9520dc99999700a/112',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

    $('#inpassingRank').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#inpassingModal',
      url: apiUrl + '/06142ac7337f51ef376672a4ffc45338/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.rankid,
          text: item.rankgroup+' - '+item.rankname,
        }
      })
    }));

    $('#inpassingStartDate').blur(function() {
      $('#inpassingEndDate').val(moment($('#inpassingStartDate').val()).add(4, 'years').format('YYYY-MM-DD'));
      $('#inpassingEndDate').attr('readonly', false);
    });

    $('#formInpassingEmployee').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const DataInpassing = new FormData();
      const MappingDocInpassing = new FormData();
      const ApprovalInpassing = new FormData();
      const nonactiveInpassingStatusHistory = new FormData();
      DataInpassing.append('employeeidentitynumber', $('#employeeIdentityNumber').val());
      DataInpassing.append('employmentrankid', $('#inpassingRank').val());
      DataInpassing.append('startdate', $('#inpassingStartDate').val());
      DataInpassing.append('enddate', $('#inpassingEndDate').val() ?? "");
      DataInpassing.append('activestatus', $('#inpassingActiveStatus').val());
      MappingDocInpassing.append('docid', $('#inpassingDocId').val());
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + $('#endpointInpassing').val(),
        type: 'POST',
        data: DataInpassing,
        contentType: false,
        processData: false,
        success: function(response){
          console.log(response);
          MappingDocInpassing.append('rankfunctionhistoryid', response.employmentrankfunctionhistoryid);
          ApprovalInpassing.append('employmentrankfunctionhistoryid', response.employmentrankfunctionhistoryid);
          ApprovalInpassing.append('approvalstatus', 1);
          ApprovalInpassing.append('approvaldate', "{{ now() }}");
          ApprovalInpassing.append('approvalcomment', 'OK');
          ApprovalInpassing.append('activestatus', 1);
          ApprovalInpassing.append('_method', 'PUT');
          let messageResInpassing = response.message;
          // approved status if admin
          if ($('#permissionApprovalInpassing').val() == '1') {
            $.ajax({
              url : apiUrl + '/aa33ab4b1cf41ccf5a366b33026e8536',
              type: 'POST',
              data: ApprovalInpassing,
              contentType: false,
              processData: false,
              success: function(response){
                console.log(response);
              }
            })
          }
          // if data exist status active
          if ($('#existRankHistory').val()) {
            nonactiveInpassingStatusHistory.append('activestatus', 0);
            nonactiveInpassingStatusHistory.append('enddate', "{{ now() }}");
            nonactiveInpassingStatusHistory.append('employmentrankfunctionhistoryid', $('#existRankHistory').val());
            nonactiveInpassingStatusHistory.append('_method', 'PUT');
            $.ajax({
              url: apiUrl + '/54cf91b5670fd7c3e85332beff4bbcbc',
              type: 'post',
              data: nonactiveInpassingStatusHistory,
              contentType: false,
              processData: false,
              success: function(response){
                console.log(response);
              }
            })
          }
          $.ajax({
            url: apiUrl + $('#endpointInpassingMapping').val(),
            type: 'POST',
            data: MappingDocInpassing,
            contentType: false,
            processData: false,
            success: function(response){
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: messageResInpassing,
                showConfirmButton: false,
                timer: 1500
              });
              location.reload();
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
    })

    $('#formEvidanceInpassing').submit(function(e) {
      e.preventDefault();
      const form = $(this);
      const DocEvidInpassing = new FormData();
      DocEvidInpassing.append('employeeidentitynumber', $('#inpassingEvidanceIdentity').val());
      DocEvidInpassing.append('name', $('#inpassingEvidanceTitle').val());
      DocEvidInpassing.append('letternumber', $('#inpassingEvidanceNumber').val());
      DocEvidInpassing.append('docsubtypemappingid', $('#inpassingEvidanceType').val());
      DocEvidInpassing.append('start_date', $('#inpassingEvidanceDate').val());
      if ($('#inpassingEvidanceFile').prop('files').length > 0) {
        DocEvidInpassing.append('url', $('#inpassingEvidanceFile').prop('files')[0]);
      }
      DocEvidInpassing.append('desc', $('#inpassingEvidanceDesc').val() ?? "");
      Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading()
        },
      });
      $.ajax({
        url: apiUrl + '/90e233d821516f5b4a361fb9f3673412',
        type: 'POST',
        data: DocEvidInpassing,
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
          $('#inpassingEvidanceModal').modal('hide');
          $('#inpassingModal').modal('show');
          $('#inpassingDocId').val(response.docid);
          $('.add-evid-inpass-btn').addClass('disabled');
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
        {{-- </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#functional-position">{{ lang('Functional Position') }}</button>
        </li> --}}
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#inpassing-promotion">{{ lang('Inpassing and Promotion') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="employee-classification-detail" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-sm btn-success add-classification"
            data-identify="{{ $personal->identify_number }}"
            data-id="{{ $personal->employee_identity_number }}"
            data-name="{{ $personal->fullname }}"
            data-employee_type="{{ $personal->employment_type_id }}"
            data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}">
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
                <td>{!! $item->approvalstatus == '1' ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-danger">Decline</span>'!!}</td>
                <td>{!! $item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Non-Active</span>'!!}</td>
                <td>
                  <button class="btn show-classification"
                    data-status_history_id="{{ $item->employmentstatushistoryid }}"
                    data-identify="{{ $item->employeeidentifynumber }}"
                    data-id="{{ $item->employeeidentitynumber }}"
                    data-name="{{ $item->fullname }}"
                    data-employee_type="{{ $item->employmentstatusid }}"
                    data-employee_type_name="{{ $item->employmentstatusname }}"
                    data-employee_status="{{ $item->employmentcategoryid }}"
                    data-employee_status_name="{{ $item->employmentcategoryname }}"
                    data-start_date="{{ date('Y-m-d', strtotime($item->startdate)) }}"
                    data-civil_servant="{{ $item->civilservantnumber }}"
                    data-inst_number="{{ $item->instidentitynumber }}">
                      <i class="text-info fa-solid fa-circle-info"></i>
                  </button>
                  @permission('old-admin-sdm')
                  <button class="btn edit-classification"
                    data-status_history_id="{{ $item->employmentstatushistoryid }}"
                    data-identify="{{ $item->employeeidentifynumber }}"
                    data-id="{{ $item->employeeidentitynumber }}"
                    data-name="{{ $item->fullname }}"
                    data-employee_type="{{ $item->employmentstatusid }}"
                    data-employee_type_name="{{ $item->employmentstatusname }}"
                    data-employee_status="{{ $item->employmentcategoryid }}"
                    data-employee_status_name="{{ $item->employmentcategoryname }}"
                    data-start_date="{{ date('Y-m-d', strtotime($item->startdate)) }}"
                    data-civil_servant="{{ $item->civilservantnumber }}"
                    data-inst_number="{{ $item->instidentitynumber }}"
                    data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}">
                      <i class="text-warning fa-solid fa-pen-to-square"></i>
                  </button>
                  @endpermission
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="functional-position" role="tabpanel">
          <div class="text-end">
            <button class="btn btn-sm btn-success add-functional"
            data-identify="{{ $personal->identify_number }}"
            data-id="{{ $personal->employee_identity_number }}"
            data-name="{{ $personal->fullname }}"
            data-employee_type="{{ $personal->employment_type_id }}"
            data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}">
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
            <button class="btn btn-sm btn-success add-inpassing"
              data-identify="{{ $personal->identify_number }}"
              data-id="{{ $personal->employee_identity_number }}"
              data-name="{{ $personal->fullname }}"
              data-employee_type="{{ $personal->employment_type_id }}"
              data-permission_inpassing="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}">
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
                  <button class="btn edit-inpassing"
                    data-rank_history_id="{{ $item->employmentrankfunctionhistoryid }}"
                    data-inpassing_identity_number="{{ $item->employeeidentitynumber }}"
                    data-inpassing_identify_number="{{ $item->employeeidentifynumber }}">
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
<div class="modal fade" id="classificationModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-classification"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formClassificationEmployee" method="post">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="activestatus" id="classificationActiveStatus" placeholder="active status">
          <input type="hidden" name="employeeidentitynumber" id="employeeIdentityNumber" value="{{ $personal->employee_identity_number }}">
          <input type="hidden" name="docid" id="classificationDocId" placeholder="docid">
          <input type="hidden" id="methodClassification" placeholder="method classifiction">
          <input type="hidden" id="endpointClassification">
          <input type="hidden" id="endpointClassficationMapping">
          <input type="hidden" id="permissionApprovalClassification" placeholder="permission">
          <input type="hidden" id="" name="" placeholder="exist history id">
          <form id="classification-form">
            <div class="mb-2">
              <label class="form-label">{{ lang('Name') }}</label>
              <input class="form-control" type="text" id="classificationName" readonly>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Employee Classification Details') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="employmentstatusid" id="employeeClassificationDetails">
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Employee Status') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="employmentcategoryid" id="employeeClassificationStatus">
              </select>
            </div>
            <div class="d-inline-flex justify-content-around">
              <div class="mb-2 me-4">
                <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="number" name="employeeidentifynumber" id="classificationNrp" readonly pattern="\d*" maxlength="14">
                <small class="feedback-nrp"></small>
              </div>
              <div class="mb-2 me-4">
                <label class="form-label servant-nip">{{ lang('Civil Servant NIP') }}</label>
                <input class="form-control" type="number" id="classificationServantNip" name="civilservantnumber">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('NIDN/NIDK/NITK') }}</label>
                <input class="form-control" type="number" name="instidentitynumber" id="classificationNidnK">
              </div>
            </div>
            <div class="mb-2">
              <label class="form-label"></label>{{ lang('Work Start Date') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="date" id="classificationStartDate" name="start_date">
            </div>
            <div class="mb-2 d-flex justify-content-between">
              <label class="form-label">{{ lang('Evidance Upload') }}</label>
              <a class="evidance-exist d-none" href="" data-fancybox><i class="text-info fa-solid fa-cloud-arrow-down"></i></a>
                <button class="btn btn-success btn-sm add-evid-class-btn" data-bs-toggle="modal" data-bs-target="#classificationEvidanceModal" type="button">add file</button>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
              <button class="btn btn-sm" id="btn-submit-classification" type="submit"></button>
            </div>
          </form>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- classifications detail modal --}}
<div class="modal fade" id="classificationDetailModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-classification-detail"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <embed class="pdf-classification" width="1090" height="500" type="application/pdf">
      </div>
    </div>
  </div>
</div>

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
          <div id="inpassingDocument"></div>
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
