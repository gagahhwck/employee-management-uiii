<script>
  $('document').ready(function(){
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

          $('#delegation-position').change(function(){
            $('#delegation-work-location').val($(this).select2("data")[0].delegationWorklocation);
          });
          // END DELEGATION

          // START FUNCTIONAL EMPLOYEE
          $('#functional-category').select2(data_select2({
            placeholder: 'Select',
            url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b/0/1',
            callback: (response) => response.data.map(function(item) {
                return {
                    id: item.id,
                    text: item.name,
                }
            })
          }));

          //  FUNCTIONAL POSITION
          $('#functional-category').change(function(){
            $('#functionalPositionId').select2(data_select2({
              placeholder: 'Select',
              url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/{{ $orgverid->orgverid }}/0/' + $(this).val() + '/0/1',
              callback: (response) => response.data.map(function(item) {
                return {
                    id: item.positionid,
                    text: item.name,
                    workLocationName: item.worklocationname
                }
              })
            }));
          });

          // WORK LOCATION EMPLOYEE FUNCTIONAL
          $('#functionalPositionId').change(function(){
            $('#functional-work-location').val($(this).select2("data")[0].workLocationName);
          });

          // START FUNCTIONAL ACADEMIC
          $('#functional-ac-category').select2(data_select2({
            placeholder: 'Select',
            url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b/0/1',
            callback: (response) => response.data.map(function(item) {
                return {
                    id: item.id,
                    text: item.name,
                }
            })
          }));

          //  FUNCTIONAL POSITION
          $('#functional-ac-category').change(function(){
            $('#functionalAcPositionId').select2(data_select2({
              placeholder: 'Select',
              url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/{{ $orgverid->orgverid }}/0/' + $(this).val() + '/0/1',
              callback: (response) => response.data.map(function(item) {
                return {
                    id: item.positionid,
                    text: item.name,
                    workLocationName: item.worklocationname
                }
              })
            }));
          });
          // END FUNCTIONAL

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

      //  FUNCTIONAL POSITION
      $('#functionalType').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/functional-type',
        callback: (response) => response.data.map(function(item) {
            return {
                id: item.id,
                text: item.name,
            }
        })
      }));

      // FUNCTIONAL TYPE
      $('#functionalType').change(function(){
        $('#functionalCategoryEmployee').select2(data_select2({
          placeholder: 'Select',
          url: apiUrl + '/functional-category?functional_type_id=' + $(this).val(),
          callback: (response) => response.data.map(function(item) {
              return {
                  id: item.id,
                  text: item.name,
              }
          })
        }));
        if ($(this).val() == 1) {
          $('#functionalPositionSkill').select2(data_select2({
            placeholder: 'Select',
            url: apiUrl + '/jabatan-fungsional',
            callback: (response) => response.data.map(function(item) {
                return {
                    id: item.id,
                    text: item.name,
                }
            })
          }));
          $('#functionalSkill').removeClass('d-none');
          $('#functionalTalent').addClass('d-none');
          $('#functionalPositionTalent').html('');
        } else {
          $('#functionalPositionTalent').select2(data_select2({
            placeholder: 'Select',
            url: apiUrl + '/functional-category?functional_type_id=' + $(this).val(),
            callback: (response) => response.data.map(function(item) {
                return {
                    id: item.id,
                    text: item.name,
                }
            })
          }));
          $('#functionalSkill').addClass('d-none');
          $('#functionalTalent').removeClass('d-none');
          $('#functionalPositionSkill').html('');
          $('#functionalCategoryEmployee').html('');
        }
      });

      // FUNCTIONAL CATEGORY ACAEMIC
      $('#functionalCategoryAcademic').select2(data_select2({
          placeholder: 'Select',
          url: apiUrl + '/functional-category?functional_type_id=3',
          callback: (response) => response.data.map(function(item) {
              return {
                  id: item.id,
                  text: item.name,
              }
          })
        }));

      // END FUNCTIONAL POSITION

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
            $('#evidance-homebase-btn').addClass('disabled');
            $('#btn-add-homebase').removeClass('disabled');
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
            $('#evidance-struktural-btn').addClass('disabled');
            $('#btn-add-struktural').removeClass('disabled');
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
            $('#evidance-delegation-btn').addClass('disabled');
            $('#btn-add-delegation').removeClass('disabled');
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

      // FUNCTIONAL EMPLOYEE FORM
      $('#form-functional-employee').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const Functional = new FormData();
        Functional.append('employeeidentitynumber', $('.employeeIdentityNumber').val());
        Functional.append('positionid', $('#functionalPositionId').val());
        Functional.append('functionaltypeid', $('#functionalType').val());
        Functional.append('functionalcategoryid', $('#functionalCategoryEmployee').val() ?? '');
        Functional.append('functionalpositionid', $('#functionalPositionSkill').val() ?? $('#functionalPositionTalent').val());
        Functional.append('startdate', $('#functionalStartdate').val());
        Functional.append('activestatus', 1);
        Functional.append('academicstatus', 0);
        loading();
        if ($('#prevFunctionalHistoryId').val()) {
          $.ajax({
            url: apiUrl + '/nonactive-functional-history',
            type: 'POST',
            data: {
              functionalhistoryid : $('#prevFunctionalHistoryId').val(),
              activestatus: 0,
              enddate: new Date().toISOString().split('T')[0],
              _method: 'PUT'
            },
            success: function(){
              toastr.success('Previous Functional Position has been successfully ended');
            },
            error: function(err){
              toastr.error('Failed to end the previous position');
            }
          });
        }
        $.ajax({
          url: apiUrl + '/employee-functional-history',
          type: 'POST',
          data: Functional,
          contentType: false,
          processData: false,
          success: function(res){
            $.ajax({
              url: apiUrl + '/functional-history-mapping-document',
              type: 'POST',
              async: false,
              data: {
                functionalhistoryid: res.functionalhistoryid,
                docid: $('#functionalDocumentId').val()
              },
              success: function(){
                Swal.close();
                Swal.fire({
                  position: "center",
                  icon: "success",
                  title: "Employee Functional Successfully Added",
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
                  title: "Failed to add employee Functional",
                  showConfirmButton: false,
                  timer: 1500
                });
              }
            });
          },
          error: function(err){
            Swal.close();
            $.each((JSON.parse(err.responseText).data), function(i, e) {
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
        });
      });

      // EVIDANCE FUNCTIONAL EMPLOYEE
      $('#formEvidancefunctional').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const FunctionalEvidance = new FormData();
        FunctionalEvidance.append('name', $('#functionalEvidanceTitle').val());
        FunctionalEvidance.append('employeeidentitynumber', $('#employeeIdentityNumber').val());
        FunctionalEvidance.append('letternumber', $('#functionalEvidanceNumber').val());
        FunctionalEvidance.append('startdate', $('#functionalEvidanceDate').val());
        FunctionalEvidance.append('desc', $('#functionalEvidanceDesc').val());
        if ($('#functionalEvidanceFile')[0].files.length > 0) {
          FunctionalEvidance.append('url', $('#functionalEvidanceFile')[0].files[0]);
        }
        FunctionalEvidance.append('_method', 'post');
        Swal.fire({
          title: 'Loading...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading()
          },
        });
        $.ajax({
          url: apiUrl + '/functional-history-document',
          type: 'POST',
          data: FunctionalEvidance,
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
            $('#functionalDocumentId').val(response.docid);
            $('#functionalEvidanceModal').modal('hide');
            $('#evidance-functional-btn').addClass('disabled');
            $('#btn-add-functional').removeClass('disabled');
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

      // FUNCTIONAL EMPLOYEE FORM
      $('#form-functional-academic').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const FunctionalAcademic = new FormData();
        FunctionalAcademic.append('employeeidentitynumber', $('.employeeIdentityNumber').val());
        FunctionalAcademic.append('positionid', $('#functionalAcPositionId').val());
        FunctionalAcademic.append('functionalcategoryid', $('#functionalCategoryAcademic').val() ?? '');
        FunctionalAcademic.append('startdate', $('#functionalStartdate').val());
        FunctionalAcademic.append('activestatus', 1);
        FunctionalAcademic.append('academicstatus', 1);
        loading();
        if ($('#prevFunctionalAcHistoryId').val()) {
          $.ajax({
            url: apiUrl + '/nonactive-functional-history',
            type: 'POST',
            data: {
              functionalhistoryid : $('#prevFunctionalAcHistoryId').val(),
              activestatus: 0,
              enddate: new Date().toISOString().split('T')[0],
              _method: 'PUT'
            },
            success: function(){
              toastr.success('Previous Functional Academic has been successfully ended');
            },
            error: function(err){
              toastr.error('Failed to end the previous position');
            }
          });
        }
        $.ajax({
          url: apiUrl + '/employee-functional-history',
          type: 'POST',
          data: FunctionalAcademic,
          contentType: false,
          processData: false,
          success: function(res){
            $.ajax({
              url: apiUrl + '/functional-history-mapping-document',
              type: 'POST',
              async: false,
              data: {
                functionalhistoryid: res.functionalhistoryid,
                docid: $('#funcAcademicDocumentId').val()
              },
              success: function(){
                Swal.close();
                Swal.fire({
                  position: "center",
                  icon: "success",
                  title: "Employee Functional Academic Successfully Added",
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
                  title: "Failed to add employee Functional Academic",
                  showConfirmButton: false,
                  timer: 1500
                });
              }
            });
          },
          error: function(err){
            Swal.close();
            $.each((JSON.parse(err.responseText).data), function(i, e) {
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
        });
      });

      // EVIDANCE FUNCTIONAL EMPLOYEE
      $('#formEvidancefunctionalAcademic').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const FunctionalAcademicEvidance = new FormData();
        FunctionalAcademicEvidance.append('name', $('#functionalAcEvidanceTitle').val());
        FunctionalAcademicEvidance.append('employeeidentitynumber', $('#employeeIdentityNumber').val());
        FunctionalAcademicEvidance.append('letternumber', $('#functionalAcEvidanceNumber').val());
        FunctionalAcademicEvidance.append('startdate', $('#functionalAcEvidanceDate').val());
        FunctionalAcademicEvidance.append('desc', $('#functionalAcEvidanceDesc').val());
        if ($('#functionalAcEvidanceFile')[0].files.length > 0) {
          FunctionalAcademicEvidance.append('url', $('#functionalAcEvidanceFile')[0].files[0]);
        }
        FunctionalAcademicEvidance.append('_method', 'post');
        Swal.fire({
          title: 'Loading...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading()
          },
        });
        $.ajax({
          url: apiUrl + '/functional-history-document',
          type: 'POST',
          data: FunctionalAcademicEvidance,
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
            $('#funcAcademicDocumentId').val(response.docid);
            $('#functionalAcEvidanceModal').modal('hide');
            $('#evidance-functional-ac-btn').addClass('disabled');
            $('#btn-function-ac').removeClass('disabled');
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


      // END FUNCTIONAL FORM
  });
  </script>
