<script>
  $(document).ready(function() {
    const orgverid = @json(isset($orgverid) ? $orgverid : null);
    let currentPositionHistoryId = null;
    let currentPositionHistoryName = null;
    let selectedUsrId = null;
    let homebaseEvidanceFiles = [];

    function showLoading() {
      $('#loadingOverlay').fadeIn(200);
    }

    function hideLoading() {
      $('#loadingOverlay').fadeOut(200);
    }

    // ===================================== section select and change =====================================
    $('#employees').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/1353810d1a39470bf97548c0999801d0', // GetEmployeeActive
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.userid,
          text: item.fullname
        };
      })
    }));

    $('#employees').on('change', function () {
      showLoading();
      selectedUsrId = $(this).val();

      $.get("{{ config('api.ema') }}" + '/1353810d1a39470bf97548c0999801d0/0/' + selectedUsrId, function (response) { // GetEmploymentStatusHistory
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
          $.get("{{ config('api.ema') }}" + '/77a5b48a29591d1639eb4d02ed7fc07b/' + selectedUsrId, function (res) { // GetEmployee
            hideLoading();
            const emp = res.Data[0];
            console.log(emp);
            $('.position-delegation').removeClass('d-none');
            $('.expanded-card-trigger').removeClass('d-none');
            if (emp.positionid) {
              $('.structure-option-1').removeClass('d-none');
              $('.structure-option-2').addClass('d-none');
            } else {
              $('.structure-option-1').addClass('d-none');
              $('.structure-option-2').removeClass('d-none');
            }
            if (emp.stucturalpositionid) {
              $('#employee-list').removeClass('col-md-12');
              $('.structural-position').removeClass('d-none');
              $('.structure-option-2').addClass('d-none');
              $('.structure-option-1').removeClass('d-none');
            } else {
              $('#employee-list').addClass('col-md-12');
              $('.structural-position').addClass('d-none');
            }

            $('#employeePositionHistory').attr('href', baseUrl + '/struktur-organisasi/kelola-posisi/sotk-pegawai/' + emp.employee_identity_number);
            $('#employeePositionHistory').removeClass('disabled');
            $('#employee-classification').val(emp.employee_status);
            $('#employee-position').val(emp.positionname);
            $('#employee-work-location').val(emp.worklocationname);
            $('#employee-nrp').val(emp.identify_number);
            $('#structural-position').val(emp.stucturalpositionname);
            $('.employeeIdentify').val(selectedUsrId);
            $('#functionalPositionId').val(emp.positionid);
            $('#functionalAcPositionId').val(emp.positionid);
          });
        }
      });
    });

    $('#homebasePositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b/0/1', // GetPositionCategory
      callback: (response) => response.data.map(function (item) {
        return {
          id: item.id,
          text: item.name
        };
      })
    }));

    $('#structuralPositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b/0/1', // GetPositionCategory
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
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e' + (orgverid != null ? '/' + orgverid : '') + '/0/' + $(this).val() + '/0/1', // GetPosition
        callback: (response) => response.data.map(function (item) {
          return {
            id: item.positionid,
            text: item.name,
            worklocationname: item.worklocationname
          };
        })
      }));
    });

    $('#structuralPositionCategory').change(function () {
      $('#structuralPosition').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e' + (orgverid != null ? '/' + orgverid : '') + '/0/' + $(this).val() + '/0/1', // GetPosition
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

    $('#structuralPosition').on('select2:select', function (e) {
      let data = e.params.data;
      $('#structuralWorkLocationName').val(data.worklocationname);
    });

    // EVIDANCE HOMEBASE TYPE
    $('#homebaseEvidenceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#homebaseEvidenceModal',
      url: "{{ config('api.ema') }}" + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));
    
    // EVIDANCE STRUCTURAL TYPE
    $('#structuralEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#structuralEvidenceModal',
      url: "{{ config('api.ema') }}" + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

    $('#functionalType').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/functional-type',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#functionalType').change(function(){
      $('#functionalCategoryEmployee').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/functional-category?functional_type_id=' + $(this).val(),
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
          url: "{{ config('api.ema') }}" + '/jabatan-fungsional',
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
          url: "{{ config('api.ema') }}" + '/functional-category?functional_type_id=' + $(this).val(),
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

    $('#functionalCategoryAcademic').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/functional-category?functional_type_id=3',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#delegationPositionType').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/bef29120a07c9c92cd0199599ae8f593',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name + ' - ' + item.abbreviation,
          }
      })
    }));

    $('#delegationPositionCategory').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/d707940521a9c64579d7c70d7bf5089b/0/1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
      })
    }));

    $('#delegationPositionCategory').change(function(){
      $('#delegationPosition').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/3dc0984f96abc8947f046c225c87e47e' + (orgverid != null ? '/' + orgverid : '') + '/0/' + $(this).val() + '/0/1', // GetPosition
        callback: (response) => response.data.map(function(item) {
          return {
              id: item.positionid,
              text: item.name,
              worklocationname: item.worklocationname
          }
        })
      }));
    });

    $('#delegationPosition').change(function(){
      $('#delegationWorkLocationName').val($(this).select2("data")[0].worklocationname);
    });

    // ========== form ajax submit ==========
    // 1. Homebase and Structural Evidence Form
    function initEvidenceForm(formId, modalId) {
      $(`#${formId}`).on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
          url: "{{ config('api.ema') }}" + '/1706a7aaeeacd72074f364243a271dd9', // CreateHumanresourceDocumentPositionHistory
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        }).done(function (response) {
          window.docId = response.docid; // simpan sementara
          $(`#${modalId}`).modal('hide');
          Swal.fire({
            icon: 'success',
            title: response.message,
          });
        }).fail(function (res) {
          let errorMessage = "{{ lang('Error uploading file') }}";
          if (res.responseJSON && res.responseJSON.data) {
            const errors = Object.values(res.responseJSON.data).flat();
            errorMessage = errors.map(err => err).join(', ');
          }
          toastr.error(errorMessage, "{{ lang('Error!') }}");
          Swal.fire({
            icon: 'error',
            title: res.responseJSON?.status || "{{ lang('Error!') }}",
            text: res.responseJSON?.message || "{{ lang('Error!') }}",
          });
        });
      });
    }

    // 2. Homebase and Structural Position Form
    function initPositionForm(formId, redirectUrl) {
      $(`#${formId}`).on('submit', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let homebaseStatus = $(`#${formId} input[name="homebasestatus"]`).val();
        showLoading();

        $.get("{{ config('api.ema') }}" + '/dc7f49463e40fc35a72fc6b606afa206/0/' + selectedUsrId, function (response) { // GetEmployeePositionHistoryCategory
          console.log(response);
          let activePosition = response.data.find(item => item.homebasestatus == homebaseStatus && item.activestatus == 1);
          console.log(activePosition);

          if (activePosition) {
            hideLoading();
            let currentPositionHistoryName = activePosition.positionname;
            let currentPositionHistoryId   = activePosition.positionhistoryid;

            Swal.fire({
              position: "center",
              icon: "question",
              title: "{{ lang('Confirmation') }}",
              text: "{{ lang('This employee currently has an active position:') }} " + currentPositionHistoryName + "{{ lang('. If you proceed, the position') }} '" + currentPositionHistoryName + "'{{ lang(' will be deactivated.') }}",
              showConfirmButton: true,
              showCancelButton: false,
              confirmButtonText: "{{ lang('OK') }}",
              allowOutsideClick: false,
              confirmButtonColor: "#007bff"
            }).then((result) => {
              showLoading();
              if (result.isConfirmed) {
                $.post("{{ config('api.ema') }}" + '/2a6c9948e4750924c0f8b37063f5b81d', { // UpdatePositionHistoryNonActivePosition
                  positionhistoryid: currentPositionHistoryId,
                  enddate: new Date().toISOString().slice(0, 10),
                  activestatus: 0
                }).done(() => createPosition(formData, redirectUrl))
                  .fail(() => hideLoading());
              }
            });
          } else {
            createPosition(formData, redirectUrl);
          }
        }).fail(() => hideLoading());
      });
    }

    // 3. Helper untuk Create dan Mapping
    function createPosition(data, redirectUrl) {
      $.post("{{ config('api.ema') }}" + '/8156e5d87e6526ec96b2f15fc1881917', data).done(function (response) { // CreatePositionHistory
        hideLoading();
        let positionHistoryId = response.positionhistoryid;

        if (window.docId) {
          $.post("{{ config('api.ema') }}" + '/fe2c95096b1913e64661a5add605dd70', { // CreatePositionHistoryDocument
            positionhistoryid: positionHistoryId,
            docid: window.docId
          }).always(hideLoading);
        } else {
          hideLoading();
        }

        Swal.fire({
          icon: "success",
          title: "{{ lang('Saved!') }}",
          text: response.message,
        }).then(() => {
          window.location.href = redirectUrl;
        });
      });
    }

    function initFunctionalForm(options) {
      const {
        formFunctionalId,
        formEvidenceId,
        academicStatus, // 0 = functional biasa, 1 = academic functional
        redirectUrl
      } = options;

      let tempDocId = null;

      // --- 1. Upload dokumen (evidence)
      $(`#${formEvidenceId}`).on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
          url: "{{ config('api.ema') }}" + '/functional-history-document',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false
        }).done(function (response) {
          tempDocId = response.docid;
          $(`#${formEvidenceId}`).closest('.modal').modal('hide');
          Swal.fire({
            icon: 'success',
            title: response.message,
          });
        });
      });

      // --- 2. Submit data dasar
      $(`#${formFunctionalId}`).on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        showLoading();

        $.get("{{ config('api.ema') }}" + '/employee-functional-history?include=functionalCategory&employeeidentitynumber=' + selectedUsrId)
        .done(function (response) {
          // filter sesuai status akademik
          const activeFunctional = response.data.find(item =>
            item.academic_status == academicStatus && item.active_status == 1
          );

          if (activeFunctional) {
            hideLoading();

            const currentId = activeFunctional.id;
            const currentName = activeFunctional.functional_category.name;

            const typeLabel = academicStatus == 1 ? "Academic Functional" : "Functional";

            Swal.fire({
              position: "center",
              icon: "question",
              title: "{{ lang('Confirmation') }}",
              text:
                `{{ lang('This employee currently has an active') }} ${typeLabel}. ` +
                `'${currentName}'. ` +
                "{{ lang('If you proceed, the current position will be deactivated.') }}",
              showConfirmButton: true,
              showCancelButton: false,
              confirmButtonText: "{{ lang('OK') }}",
              allowOutsideClick: false,
              confirmButtonColor: "#007bff"
            }).then((result) => {
              if (result.isConfirmed) {
                showLoading();

                // nonaktifkan posisi lama
                $.post("{{ config('api.ema') }}" + '/nonactive-functional-history', {
                  functionalhistoryid: currentId,
                  enddate: new Date().toISOString().slice(0, 19).replace('T', ' '),
                  activestatus: 0
                }).done(() => {
                  // buat posisi baru
                  createFunctionalHistory(formData, redirectUrl, tempDocId);
                }).fail(hideLoading);
              }
            });
          } else {
            // kalau gak ada yang aktif, langsung create
            createFunctionalHistory(formData, redirectUrl, tempDocId);
          }
        })
        .fail(hideLoading);
      });
    }

    // --- Helper untuk create & mapping dokumen
    function createFunctionalHistory(data, redirectUrl, docId = null) {
      $.post("{{ config('api.ema') }}" + '/employee-functional-history', data)
        .done(function (response) {
          const newId = response.functionhistoryid;

          const finish = () => {
            hideLoading();
            Swal.fire({
              icon: "success",
              title: "{{ lang('Saved!') }}",
              text: response.message,
            }).then(() => {
              window.location.href = redirectUrl;
            });
          };

          if (docId) {
            $.post("{{ config('api.ema') }}" + '/functional-history-mapping-document', {
              functionalhistoryid: newId,
              docid: docId
            }).always(finish);
          } else {
            finish();
          }
        })
        .fail(hideLoading);
    }


    // Untuk Homebase
    initEvidenceForm("formHomebaseEvidence", "homebaseEvidenceModal");
    initPositionForm("formHomebase", baseUrl + "/struktur-organisasi/kelola-posisi");

    // Untuk Structural
    initEvidenceForm("formStructuralEvidence", "structuralEvidenceModal");
    initPositionForm("formStructural", baseUrl + "/struktur-organisasi/kelola-posisi");


    // Untuk Functional Academic
    initFunctionalForm({
      formFunctionalId: 'formFunctionalAcademic',
      formEvidenceId: 'formEvidancefunctionalAcademic',
      academicStatus: '1',
      redirectUrl: baseUrl + '/struktur-organisasi/kelola-posisi'
    });

    // Untuk Functional Biasa
    initFunctionalForm({
      formFunctionalId: 'formFunctional',
      formEvidenceId: 'formEvidancefunctional',
      academicStatus: '0',
      redirectUrl: baseUrl + '/struktur-organisasi/kelola-posisi'
    });

    // Untuk Delegation
    $('#formDelegationEvidence').on('submit', function (e) {
      e.preventDefault();
      let formData = new FormData(this);

      $.ajax({
        url: "{{ config('api.ema') }}" + '/1706a7aaeeacd72074f364243a271dd9', // CreateHumanresourceDocumentPositionHistory
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false
      }).done(function (response) {
        window.docId = response.docid; // simpan sementara
        $('#formDelegationEvidence').modal('hide');
        Swal.fire({
          icon: 'success',
          title: response.message,
        });
      });
    });

    $('#formDelegation').on('submit', function(e){
      e.preventDefault();

      let formData = $(this).serialize();
      showLoading();

      $.get("{{ config('api.ema') }}" + '/2200e114e171737b3588a912a77db23d/0/' + selectedUsrId + '/1', function (response) { // GetPositionDelegationHistory
        if (response.data.length > 0) {
          hideLoading();
          let currentDelegationHistoryName = response.data[0].positionname;
          let currentDelegationHistoryId   = response.data[0].positionhistoryid;

          Swal.fire({
            position: "center",
            icon: "question",
            title: "{{ lang('Confirmation') }}",
            text: "{{ lang('This employee currently has an active position:') }} "
                  + currentDelegationHistoryName
                  + "{{ lang('. If you proceed, the position') }} '"
                  + currentDelegationHistoryName
                  + "'{{ lang(' will be deactivated.') }}",
            showConfirmButton: true,
            showCancelButton: false,
            confirmButtonText: "{{ lang('OK') }}",
            allowOutsideClick: false,
            confirmButtonColor: "#007bff"
          }).then((result) => {
            if (result.isConfirmed) {
              showLoading();
              $.post("{{ config('api.ema') }}" + '/6ec9505b9658033133974104a6275a7b', { // UpdatePositionDelegationHistoryNonActive
                delegationhistoryid: currentDelegationHistoryId,
                enddate: new Date().toISOString().slice(0, 10),
                activestatus: 0
              }).done(() => {
                createDelegation(formData, baseUrl + '/struktur-organisasi/kelola-posisi');
              }).fail(() => hideLoading());
            }
          });
        } else {
          createDelegation(formData, baseUrl + '/struktur-organisasi/kelola-posisi');
        }
      }).fail(() => hideLoading());
    });

    function createDelegation(data, redirectUrl) {
      $.post("{{ config('api.ema') }}" + '/af4af0cdc76361d810474c1d184a985a', data).done(function (response) { // CreatePositionDelegationHistory
        hideLoading();
        let delegationHistoryId = response.delegationhistoryid;

        if (window.docId) {
          $.post("{{ config('api.ema') }}" + '/fe2c95096b1913e64661a5add605dd70', { // CreatePositionDelegationHistoryDocument
            delegationhistoryid: delegationHistoryId,
            docid: window.docId
          }).always(hideLoading);
        }

        Swal.fire({
          icon: "success",
          title: "{{ lang('Saved!') }}",
          text: response.message,
        }).then(() => {
          window.location.href = redirectUrl;
        });
      });
    }
  });
</script>
