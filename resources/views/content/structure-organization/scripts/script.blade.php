<script>

  $('document').ready(function(){
    ajax_submit('#form-sotk', (response) => location.href = baseUrl + '/struktur-organisasi/create?form-id=2&id='+response.orgverid);

    // ===== START ADD STRUKTUR =====
    $(".add-structure").click(function() {
      $("#structureCategory").html('');
      $("#structureName").val('');
      $('#structureDesc').val('');
      $('#hasParentStructure').val('');
      $('#hasPreviousStructure').val('');
      $('#tierWorklocation').val('');
      $('#levelLowered').val('');
      $('#parentStructure').html('');
      $('#previousStructure').html('');
      $('#displayOrder').val('');
      $('#startDate').val('');
      $('#decreeDocument').html('');
      $('#letterNumber').val('');
      $('#letterTitle').val('');
      $('#letterDesc').html('');
      $('#decisionLetter').val('');
    });

    // POST NEW STRUKTUR
    $('#form-structure').submit(function(event){
          event.preventDefault();
          const form = $(this);
          const formData = new FormData();
          formData.append('letternumber', $("#letterNumber").val() ?? "");
          formData.append('name', $("#letterTitle").val() ?? "");
          formData.append('desc', $("#letterDescription").val() ?? "");
          formData.append('docid', $("#docId").val() ?? "")
          if ($("#decisionLetter")[0].files.length > 0) {
            formData.append('url', ($("#decisionLetter")[0].files[0]));
          }
          Swal.fire({
              title: 'Please Wait !',
              html: 'Processing...',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                  Swal.showLoading();
              },
          });
          // AJAX ADD DOCUMENT
          if ($('#decreeDocument').val() == null) {
            $.ajax({
              url: apiUrl + '/c5a27f890c837cbc63802ca3d6f06e40',
              type: 'POST',
              data: formData,
              processData: false,
              contentType: false,
              success: function(response){
                const formStuktur = new FormData();
                formStuktur.append('parentid', $("#parentStructure").val() ?? "");
                formStuktur.append('orgverid', $("#orgVerid").val() ?? "");
                formStuktur.append('docid', response.docid);
                formStuktur.append('name', $('#structureName').val() ?? "");
                formStuktur.append('tier', $('#tierWorklocation').val() ?? "");
                formStuktur.append('categoryid', $('#structureCategory').val() ?? "");
                formStuktur.append('activestatus', $('#activeStatus').val() ?? "");
                formStuktur.append('startdate', $('#startDate').val() ?? "");
                formStuktur.append('leveloffset', $('#levelLowered').val() ?? "");
                formStuktur.append('subtier', $('#displayOrder').val() ?? "");
                formStuktur.append('desc', $('#structureDesc').val() ?? "");
                // AJAX ADD STRUKTUR
                $.ajax({
                  url: apiUrl + '/1c3a4349e3efb3fcdf8c63ac62028039',
                  type: 'POST',
                  data: formStuktur,
                  processData: false,
                  contentType: false,
                  success: function(response){
                    Swal.close();
                    if (response.success || response.status == 'Success') {
                        toastr.success(response.message);
                        location.reload();
                    } else {
                      Swal.close();
                      toastr.error(response.message);
                    }
                  },
                  error: function(res){
                    Swal.close();
                    toastr.error(JSON.parse(res.responseText).message);
                  }
                });
              },
              error: function(res){
                Swal.close();
                toastr.error(JSON.parse(res.responseText).message);
              }
          });
          } else {
            const formStuktur = new FormData();
            formStuktur.append('parentid', $("#parentStructure").val() ?? "");
            formStuktur.append('orgverid', $("#orgVerid").val() ?? "");
            formStuktur.append('docid', $("#decreeDocument").val() ?? "");
            formStuktur.append('name', $('#structureName').val() ?? "");
            formStuktur.append('tier', $('#tierWorklocation').val() ?? "");
            formStuktur.append('categoryid', $('#structureCategory').val() ?? "");
            formStuktur.append('activestatus', $('#activeStatus').val() ?? "");
            formStuktur.append('startdate', $('#startDate').val() ?? "");
            formStuktur.append('leveloffset', $('#levelLowered').val() ?? "");
            formStuktur.append('subtier', $('#displayOrder').val() ?? "");
            formStuktur.append('desc', $('#structureDesc').val() ?? "");
            // AJAX ADD STRUKTUR
            $.ajax({
              url: apiUrl + '/1c3a4349e3efb3fcdf8c63ac62028039',
              type: 'POST',
              data: formStuktur,
              processData: false,
              contentType: false,
              success: function(response){
                Swal.close();
                if (response.success || response.status == 'Success') {
                    toastr.success(response.message);
                    location.reload();
                } else {
                  Swal.close();
                  toastr.error(response.message);
                }
              },
            error: function(res){
              Swal.close();
              toastr.error(JSON.parse(res.responseText).message);
            }
            });
          }
      });
      // END POST STRUKTUR

    // ===== END ADD STRUKTUR =====


    // ===== START EDIT STRUKTUR ====
    $(".edit-structure").click(function() {
      var dataId = $(this).data('id')
      var orgverId = $(this).data('orgverid')
      var categoryId = $(this).data('category_id')
      Swal.fire({
          title: 'Please Wait !',
          html: 'Fetching Data...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
              Swal.showLoading();
          },
      })
      // GET CATEGORY STRUCTURE
      $.ajax({
        url: apiUrl + "/26b10f3993d0149eef8027533a0a8050/"+ categoryId,
        type: "GET",
        success: function(response) {
          Swal.close();
          $('#structureCatEdit').html(`<option value='${response.data[0].id}' selected>${response.data[0].name}</option>`)
        },
        error: function(res) {
          Swal.close();
          toastr.error(JSON.parse(res.responseText).message);
        },
      });
      // END CATEGORY STRUCTURE
      // GET WORK LOCATION
      $.ajax({
        url: apiUrl + "/64d4f7003b9cc79b015f2abad3be857d/"+ orgverId +"/0/"+dataId, // Replace this with your API endpoint
        type: "GET",
        success: function(response) {
          $('#orgVerId').val(orgverId)
          $('#workLocationId').val(response.data[0].worklocationid)
          $('#docId').val(response.data[0].docid)
          $('#structureName').val(response.data[0].name)
          $('#structureDesc').html(response.data[0].desc)
          if (response.data[0].parentid != null) {
            $('#hasParentStructureEdit').val('1')
            $("#parentStructureEdit").removeAttr("disabled")
          }
          if (response.data[0].worklocationprevid != null) {
            $('#hasPreviousStructureEdit').val('1')
            $("#previousStructureEdit").removeAttr("disabled")
          }
          $('#tierWorklocation').val(response.data[0].tier)
          $('#levelLowered').val(response.data[0].leveloffset)
          $('#parentStructureEdit').html(`<option value='${response.data[0].parentid ?? ''}' selected>${response.data[0].parentname ?? ''}</option>`)
          $('#previousStructureEdit').html(`<option value='${response.data[0].worklocationprevid ?? ''}' selected>${response.data[0].worklocationsprevname ?? ''}</option>`)
          $('#decreeDocumentEdit').html(`<option value='${response.data[0].docid}' selected>${response.data[0].docname}</option>`)
          $('#displayOrder').val(response.data[0].subtier)
          $('#startDate').val(response.data[0].startdate)
          if (response.data[0].activestatus == 1) {
            $('#activeStatus').val('1')
          }
          $('#letterNumber').val(response.data[0].docletternumber)
          $('#letterTitle').val(response.data[0].docname)
          $('#letterDescription').html(response.data[0].docdesc)
          $('#docFile').attr('href', response.data[0].docurl)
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
    });
    // START POST(PUT) STRUKTUR
    $('#edit-form-structure').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const editFormStruktur = new FormData();
      editFormStruktur.append('worklocationid', $("#workLocationId").val() ?? "");
      editFormStruktur.append('parentid', $("#parentStructureEdit").val() ?? "");
      editFormStruktur.append('orgverid', $("#orgVerId").val() ?? "");
      editFormStruktur.append('docid', $("#decreeDocumentEdit").val() ?? "");
      editFormStruktur.append('worklocationprevid', $("#previousStructureEdit").val() ?? "");
      editFormStruktur.append('name', $("#structureName").val() ?? "");
      editFormStruktur.append('desc', $("#structureDesc").val() ?? "");
      editFormStruktur.append('tier', $("#tierWorklocation").val() ?? "");
      editFormStruktur.append('subtier', $("#displayOrder").val() ?? "");
      editFormStruktur.append('categoryid', $("#structureCatEdit").val() ?? "");
      editFormStruktur.append('activestatus', $("#activeStatus").val() ?? "");
      editFormStruktur.append('startdate', $("#startDate").val() ?? "");
      editFormStruktur.append('leveloffset', $("#levelLowered").val() ?? "");
      editFormStruktur.append('_method', 'put');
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
        url: apiUrl + '/e1a663853af5b17b172990ce24b337e7',
        type: 'POST',
        data: editFormStruktur,
        processData: false,
        contentType: false,
        success: function(response){
          Swal.close();
          if (response.success || response.status == 'Success') {
              toastr.success(response.message);
              location.reload();
          } else {
            Swal.close();
            toastr.error(response.message);
          }
        },
        error: function(res){
          Swal.close();
          toastr.error(JSON.parse(res.responseText).message);
        }
      });
    });
    // END POST(PUT) STRUKTUR
    // ===== END EDIT STRUKTUR =====

    $('#structureCatEdit').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#editStructure',
      url: apiUrl + '/26b10f3993d0149eef8027533a0a8050',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#structureCategory').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/26b10f3993d0149eef8027533a0a8050',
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
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
            tier: item.tier
        }
      })
    }));

    $('#parentStructureEdit').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#editStructure',
      url: apiUrl + '/64d4f7003b9cc79b015f2abad3be857d',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
            tier: item.tier
        }
      })
    }));

    $("#parentStructure").change(function () {
      var selectedOption = $(this).select2("data")[0];
      var tier = selectedOption.tier;

      $("#tierWorklocation").val(tier);
    });

    $('#previousStructure').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
        }
      })
    }));

    $('#previousStructureEdit').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#editStructure',
      url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
        }
      })
    }));

    $('#decreeDocument').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalStructure',
      url: apiUrl + `/539377bbba3b257766056fe60bc04c98/{{ request('id') }}`,
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.docid,
            text: item.docname,
        }
      })
    }));

    $('#decreeDocumentEdit').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#editStructure',
      url: apiUrl + `/539377bbba3b257766056fe60bc04c98/{{ request('id') }}`,
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.docid,
            text: item.docname,
        }
      })
    }));

    $('#hasParentStructure').change(function(){
      if ($(this).val() == "1") {
        $("#parentStructure").removeAttr("disabled");
      } else {
        $("#parentStructure").attr("disabled", "disabled");
      }
    });

    $('#hasPreviousStructure').change(function(){
      if ($(this).val() == "1") {
        $("#previousStructure").removeAttr("disabled");
      } else {
        $("#previousStructure").attr("disabled", "disabled");
      }
    });

    $('#hasParentStructureEdit').change(function(){
      if ($(this).val() == "1") {
        $("#parentStructureEdit").removeAttr("disabled");
      } else {
        $("#parentStructureEdit").attr("disabled", "disabled");
      }
    });

    $('#hasPreviousStructureEdit').change(function(){
      if ($(this).val() == "1") {
        $("#previousStructureEdit").removeAttr("disabled");
      } else {
        $("#previousStructureEdit").attr("disabled", "disabled");
      }
    });

    $('#previousId').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/4c76e10c981326a6fa92231afd15d068',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.orgverid,
              text: item.orgvername,
          }
        })
    }));

    $('#table-struktur').DataTable({
          lengthMenu: [
              [10, 25, 50, 100, -1],
              [10, 25, 50, 100, "All"]
          ],
          order: [[0, 'asc']],
          dom: 'Bfrtip',
          // buttons: [
              // {
              //     text: "{{ lang('Add') }}",
              //     className: "btn btn-primary",
              //     action: function (e, dt, node, config) {
              //         window.location.href = baseUrl + "/data-pegawai/create";
              //     }
              // },
              // {
              //     text: "{{ lang('Edit') }}",
              //     className: "btn btn-warning",
              //     action: function (e, dt, node, config) {
              //         window.location.href = baseUrl + "/data-pegawai/" + $response.employee_identity_number + '/edit';
              //     }
              // },
              // {
              //     extend: 'collection',
              //     text: "{{ lang('Export') }}",
              //     className: "btn btn-secondary",
                  // buttons: [
                  //     'copy',
                  //     'excel',
                  //     'csv',
                  //     'print'
                  // ]
              // },
          // ],
          responsive: true,
          language: {
              searchPlaceholder: "{{ lang('Search') }}",
              search: "",
              lengthMenu: "MENU",
              paginate: {
                  previous: "<i class='fa-solid fa-less-than'></i>",
                  next: "<i class='fa-solid fa-greater-than'></i>"
              }
          },
      });

      $('#table-position').DataTable({
          lengthMenu: [
              [10, 25, 50, 100, -1],
              [10, 25, 50, 100, "All"]
          ],
          order: [[0, 'asc']],
          dom: 'Bfrtip',
          // buttons: [
              // {
              //     text: "{{ lang('Add') }}",
              //     className: "btn btn-primary",
              //     action: function (e, dt, node, config) {
              //         window.location.href = baseUrl + "/data-pegawai/create";
              //     }
              // },
              // {
              //     text: "{{ lang('Edit') }}",
              //     className: "btn btn-warning",
              //     action: function (e, dt, node, config) {
              //         window.location.href = baseUrl + "/data-pegawai/" + $response.employee_identity_number + '/edit';
              //     }
              // },
              // {
              //     extend: 'collection',
              //     text: "{{ lang('Export') }}",
              //     className: "btn btn-secondary",
                  // buttons: [
                  //     'copy',
                  //     'excel',
                  //     'csv',
                  //     'print'
                  // ]
              // },
          // ],
          responsive: true,
          language: {
              searchPlaceholder: "{{ lang('Search') }}",
              search: "",
              lengthMenu: "MENU",
              paginate: {
                  previous: "<i class='fa-solid fa-less-than'></i>",
                  next: "<i class='fa-solid fa-greater-than'></i>"
              }
          },
      });

      setTimeout(() => {
          $(".dt-button").removeClass('dt-button');
          $(".buttons-html5").addClass('btn');
          $(".buttons-html5").addClass('btn-secondary');
          $(".buttons-print").addClass('btn');
          $(".buttons-print").addClass('btn-secondary');
      }, 100);

  });


  function clickHere() {
        $("#decree").toggle();
        $("#decreeDocument").prop('disabled', function(i, v) {
            return !v;
        });
    }
    $(".toggle-button").click(clickHere);
</script>
