<script>

  $('document').ready(function(){
    ajax_submit('#form-sotk', (response) => location.href = baseUrl + '/struktur-organisasi/create?form-id=2&id='+response.orgverid);

    // ===== START ADD STRUKTUR =====
    $(".add-structure").click(function() {
      $('#title-structure').html('Add Structure');
      $("#structureCategoryId").html('');
      $("#structureName").val('');
      $('#structureDesc').val('');
      $('#hasParentStructure').val('');
      $('#hasPreviousStructure').val('');
      $('#structureDescription').val('');
      $('#tierWorklocation').val('1');
      $('#levelLowered').val('');
      $('#parentStructure').html('');
      $('#previousStructure').html('');
      $('#displayOrder').val('');
      $('#startDateStructure').val('');
      $('activeStatusStructure').val('');
      $('#decreeDocument').html('');
      $('#letterNumberStructure').val('');
      $('#letterTitleStructure').val('');
      $('#letterDescriptionStructure').html('');
      $('#decisionLetterStructure').val('');
      $('#endpointStucture').val('/1c3a4349e3efb3fcdf8c63ac62028039');
      $('#methodStructure').val('post');
      $('#endpointDocStructure').val('/c5a27f890c837cbc63802ca3d6f06e40');
      $('#methodDocStructure').val('post');
      $('#btn-submit-structure').html('Save');
      $('#btn-submit-structure').addClass('btn-primary');
    });
    // ===== END ADD STRUKTUR =====

    // ===== START EDIT STRUKTUR ====
    $(".edit-structure").click(function() {
      $('#title-structure').html('Edit Structure');
      $('#endpointStucture').val('/e1a663853af5b17b172990ce24b337e7');
      $('#methodStructure').val('put');
      $('#endpointDocStructure').val('/8b5d5ab2f56e9ad000f1e31b43f1a50b');
      $('#methodDocStructure').val('post');
      var dataId = $(this).data('id');
      var orgverId = $(this).data('orgverid');
      var categoryId = $(this).data('category_id');
      console.log(categoryId);
      Swal.fire({
          title: 'Please Wait !',
          html: 'Fetching Data...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
              Swal.showLoading();
          },
      });
      // GET CATEGORY STRUCTURE
      $.ajax({
        url: apiUrl + "/26b10f3993d0149eef8027533a0a8050/"+ categoryId,
        type: "GET",
        success: function(response) {
          $('#structureCategoryId').html(`<option value='${response.data[0].id}' selected>${response.data[0].name}</option>`)
        },
        error: function(res) {
          Swal.close();
          toastr.error(JSON.parse(res.responseText).message);
        },
      });
      // END CATEGORY STRUCTURE
      // GET WORK LOCATION
      $.ajax({
        url: apiUrl + "/64d4f7003b9cc79b015f2abad3be857d/"+ orgverId +"/0/"+ dataId,
        type: "GET",
        success: function(response) {
          Swal.close();
          $('#orgVerId').val(orgverId)
          $('#workLocationId').val(response.data[0].worklocationid)
          $('#docId').val(response.data[0].docid)
          $('#structureName').val(response.data[0].name)
          $('#structureDescription').html(response.data[0].desc)
          if (response.data[0].parentid != null) {
            $('#hasParentStructure').val('1');
            $('#hasparentStructure').html('<option value="1" selected>Yes</option>')
            $("#parentStructure").removeAttr("disabled");
          } else {
            $('#hasParentStructure').val('0');
            $('#hasparentStructure').html('<option value="0" selected>No</option>')
          }

          if (response.data[0].worklocationprevid != null) {
            $('#hasPreviousStructure').val('1');
            $('#hasPreviousStructure').html('<option value="1" selected>Yes</option>');
            $("#previousStructure").removeAttr("disabled");
          }

          $('#tierWorklocation').val(response.data[0].tier);
          $('#levelLowered').val(response.data[0].leveloffset);
          $('#parentStructure').html(`<option value='${response.data[0].parentid ?? ''}' selected>${response.data[0].parentname ?? ''}</option>`);
          $('#previousStructure').html(`<option value='${response.data[0].worklocationprevid ?? ''}' selected>${response.data[0].worklocationsprevname ?? ''}</option>`);
          $('#decreeDocument').html(`<option value='${response.data[0].docid}' selected>${response.data[0].docname}</option>`);
          $('#decreeDocument').val(response.data[0].docid);
          $('#displayOrder').val(response.data[0].subtier);
          $('#startDateStructure').val(response.data[0].startdate);
          if (response.data[0].activestatus == 1) {
            $('#activeStatusStructure').val('1');
          }
          $('#letterNumber').val(response.data[0].docletternumber);
          $('#letterTitle').val(response.data[0].docname);
          $('#letterDescription').html(response.data[0].docdesc);
          $('#docFile').attr('href', response.data[0].docurl);
          $('#doc')
          if (response.data[0].docurl) {
            $('#docFile').css('display', '');
          }
        },
        error: function(res) {
          Swal.close();
            toastr.error(JSON.parse(res.responseText).message);
        },
      });
      // END WORK LOCATION
      $('#btn-submit-structure').html('Update');
      $('#btn-submit-structure').addClass('btn-warning');
    });
    // ===== END EDIT STRUKTUR =====

    // ===== POST NEW STRUKTUR =====
    $('#form-structure').submit(function(event){
        event.preventDefault();
        const form = $(this);
        const formDataDocs = new FormData();
        formDataDocs.append('letternumber', $("#letterNumberStructure").val() ?? "");
        formDataDocs.append('name', $("#letterTitleStructure").val() ?? "");
        formDataDocs.append('desc', $("#letterDescriptionStructure").val() ?? "");
        formDataDocs.append('docid', $("#decreeDocument").val() ?? "");
        if ($("#decisionLetterStructure")[0].files.length > 0) {
          formDataDocs.append('url', ($("#decisionLetterStructure")[0].files[0]));
        }
        formDataDocs.append('_method',$('#methodDocStructure').val());
        formDataDocs.append('endpoint', $('#endpointDocStructure').val());
        Swal.fire({
            title: 'Please Wait !',
            html: 'Processing...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            },
          });
          if ($('#decisionLetterStructure')[0].files.length > 0) {
            $.ajax({
            url: apiUrl + $('#endpointDocStructure').val(),
            type: 'post',
            data: formDataDocs,
            processData: false,
            contentType: false,
            success: function(response){
              const dataStructure = new FormData();
              dataStructure.append('worklocationid', $("#workLocationId").val() ?? "");
              dataStructure.append('parentid', $("#parentStructure").val() ?? "");
              dataStructure.append('orgverid', $("#orgVerId").val());
              dataStructure.append('docid', $('#decreeDocument').val());
              dataStructure.append('name', $('#structureName').val());
              dataStructure.append('tier', $('#tierWorklocation').val());
              dataStructure.append('categoryid', $('#structureCategoryId').val());
              dataStructure.append('activestatus', $('#activeStatusStructure').val());
              dataStructure.append('startdate', $('#startDateStructure').val() ?? "");
              dataStructure.append('leveloffset', $('#levelLowered').val() ?? "");
              dataStructure.append('subtier', $('#displayOrder').val() ?? "");
              dataStructure.append('desc', $('#structureDescription').val() ?? "");
              dataStructure.append('endpoint',$('#endpointStucture').val());
              dataStructure.append('_method', $('#methodStructure').val());
              $.ajax({
                url: apiUrl + $('#endpointStucture').val(),
                type: 'post',
                data: dataStructure,
                processData: false,
                contentType: false,
                success: function(response){
                  Swal.close();
                  toastr.success(response.message);
                  location.href = baseUrl + `/struktur-organisasi/create?form-id=2&id={{ request('id') }}`;
                },
                error: function(res){
                  Swal.close();
                  toastr.error(JSON.parse(res.responseText).message);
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
              });
            },
            error: function(res){
              Swal.close();
              toastr.error(JSON.parse(res.responseText).message);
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
            });
          } else {
            const dataStructure = new FormData();
            dataStructure.append('worklocationid', $("#workLocationId").val() ?? "");
            dataStructure.append('parentid', $("#parentStructure").val() ?? "");
            dataStructure.append('orgverid', $("#orgVerId").val());
            dataStructure.append('docid', $('#decreeDocument').val());
            dataStructure.append('name', $('#structureName').val());
            dataStructure.append('tier', $('#tierWorklocation').val());
            dataStructure.append('categoryid', $('#structureCategoryId').val());
            dataStructure.append('activestatus', $('#activeStatusStructure').val());
            dataStructure.append('startdate', $('#startDateStructure').val() ?? "");
            dataStructure.append('leveloffset', $('#levelLowered').val() ?? "");
            dataStructure.append('subtier', $('#displayOrder').val() ?? "");
            dataStructure.append('desc', $('#structureDescription').val() ?? "");
            dataStructure.append('endpoint',$('#endpointStucture').val());
            dataStructure.append('_method', $('#methodStructure').val());
            $.ajax({
              url: apiUrl + $('#endpointStucture').val(),
              type: 'post',
              data: dataStructure,
              processData: false,
              contentType: false,
              success: function(response){
                Swal.close();
                toastr.success(response.message);
                location.href = baseUrl + `/struktur-organisasi/create?form-id=2&id={{ request('id') }}`;
              },
              error: function(res){
                Swal.close();
                toastr.error(JSON.parse(res.responseText).message);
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
            });
          }
      });
      // ===== END POST STRUKTUR =====

      $('#form-position').submit(function(event){
        event.preventDefault();
        const form = $(this);
        const formPosition = new FormData();
        formPosition.append('category', $('#positionCategoryId').val());
        formPosition.append('name', $('#positionName').val());
        formPosition.append('desc', $('#positionDescription').val());
        formPosition.append('worklocationid', $('#positionSructureId').val());
        formPosition.append('tier', $('#tierPosition').val());
        formPosition.append('startdate', $('#startDatePosition').val());
        formPosition.append('parentid', $('#positionBossId').val());
        formPosition.append('positionprevid', $('#previousPositionId').val());
        formPosition.append('isleader', $('#isLeader').val());
        formPosition.append('endpoint', $('#endpointPosition').val());
        formPosition.append('_method', $('#methodPosition').val());
        Swal.fire({
          title: 'Please Wait !',
          html: 'Processing...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
              Swal.showLoading();
          },
        });
        $.ajax({
          url: apiUrl + $('#endpointPosition').val(),
          type: 'post',
          data: formPosition,
          processData: false,
          contentType: false,
          success: function(response) {
            Swal.close();
            $('#positionId').val(response.positionid);
            $('#positionModal').modal('hide');
            $('#jobDescriptionModal').modal('show');
          },
          error: function(res) {
            Swal.close();
            toastr.error(JSON.parse(res.responseText).message);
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
        });
      });

    $('#previousStructure').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
        }
      })
    }));

    $('#hasParentStructure').change(function(){
      if ($(this).val() == "1") {
        $("#parentStructure").removeAttr("disabled");
        $('#tierWorklocation').val('');
      } else {
        $("#parentStructure").attr("disabled", "disabled");
        $('#tierWorklocation').val('1');
      }
    });

    $('#hasPreviousStructure').change(function(){
      if ($(this).val() == "1") {
        $("#previousStructure").removeAttr("disabled");
      } else {
        $("#previousStructure").attr("disabled", "disabled");
      }
    });

    $('#hasBoss').change(function(){
      if ($(this).val() == "1") {
        $("#positionBossId").removeAttr("disabled");
      } else {
        $("#positionBossId").attr("disabled", "disabled");
      }
    });

    $('#hasPrevious').change(function(){
      if ($(this).val() == "1") {
        $("#previousPositionId").removeAttr("disabled");
      } else {
        $("#previousPositionId").attr("disabled", "disabled");
      }
    });

    $('#OrgPrevId').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/4c76e10c981326a6fa92231afd15d068',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.orgverid,
              text: item.orgvername,
          }
        })
    }));

    $('#structureCategoryId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/26b10f3993d0149eef8027533a0a8050/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#parentStructure').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d/'+ {{ request('id') }} +'/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
            tier: item.tier
        }
      })
    }));

    $('#decreeDocument').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/539377bbba3b257766056fe60bc04c98/'+ $('#orgVerId').val(),
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.docid,
            text: item.docname,
        }
      })
    }));

    $('#positionCategoryId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#positionModal',
      url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#positionBossId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#positionModal',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#previousPositionId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#positionModal',
      url: apiUrl + '/23ae2d0c8be40bf0fad561a554101644',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#positionSructureId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#positionModal',
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d/'+ {{ request('id') }},
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
        }
      })
    }));


    $('.add-position').click(function(){
      $('#title-position').html('Add Position');
      $('#positionCategoryId').html('');
      $('#positionName').val('');
      $('#positionDescription').val('');
      $('#hasBoss').val('');
      $('#hasPrevious').val('');
      $('#positionSructureId').html('');
      $('#level').val('');
      $('#startDate').val('');
      $('#positionBossId').html('');
      $('#previousPositionId').html('');
      $('#startDatePosition').val('');
      $('#isLeader').val('');
      $('#tierPosition').val('');
      $('endpointPosition').val('/0daede0f4656cf5f309cbd16d32e620b');
      $('#methodPosition').val('post');
    });

    $("#parentStructure").change(function () {
        var selectedOption = $(this).select2("data")[0];
        var tier = selectedOption.tier;

        $("#tierWorklocation").val(tier);
      });

    table_datatable('#table-struktur');

    table_datatable('#table-position');

    // $('.click-here').click(function(){
    //   $('#decreeDocument').html('');
    // });
  });

  function clickHere() {
      $("#decree").toggle();
      $("#decreeDocument").prop('disabled', function(i, v) {
          return !v;
      });
    }
    $(".toggle-button").click(clickHere);
</script>
