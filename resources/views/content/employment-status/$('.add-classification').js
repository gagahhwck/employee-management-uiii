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
      loading();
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
              $('#inpassingDocId').val(docData.docid);
              $('.evidance-inpassing').attr('href', docData.docurl);
              if (docData.docurl) {
                $('.evidance-inpassing').removeClass('d-none');
              }
              $('#inpassingModal').modal('show');
            }
          });
          $('#inpassingActiveStatus').val(resData.activestatus);
          $('#inpassingName').val(resData.fullname);
          $('#inpassingNrp').val(resData.employeeidentifynumber);
          $('#inpassingRank').html('<option value="'+resData.employmentrankid+'" selected>'+resData.employmentrankname+'</option>');
          $('#inpassingStartDate').val(resData.startdate.split(' ')[0]);
          $('#inpassingEndDate').val(resData.enddate ? resData.enddate.split(' ')[0] : '');
          $('#inpassingEndDate').attr('readonly', false);
        }
      });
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
      if ($('#inpassingEndDate').val()) {
        DataInpassing.append('activestatus', 0);
      }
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
