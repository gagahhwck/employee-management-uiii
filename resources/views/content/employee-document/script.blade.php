<script>
  function getQueryParameter(param) {
    let urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
  }

  $('document').ready(function(){
    table_datatable('#table-documents', 0 , 'desc', 20);

    $('#filterBtn').click(function(){
      $('#filterDocument').toggleClass('d-none');
    });

    $('#documentCategoryList').select2(data_select2({
    placeholder: 'Select',
    url: "{{ config('api.ema') }}" + '/1e1d846660e051003dc76dd5385e19cf',
    callback: (response) => response.Data.filter(item => item.id >= 1 && item.id <= 5).map(function(item) {
        return {
        id: item.id,
        text: item.name,
        }
      })
    }));

    $('#documentCategoryList').change(function(){
      $('#documentTypeList').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/' + $(this).val(),
        callback: (response) => response.Data.map(function(item) {
          return {
              id: item.type_id,
              text: item.type_name,
          }
        })
      }));
    });

    $('#documentTypeList').change(function(){
      $('#documentTypeSupportingList').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/' + $(this).val(),
        callback: (response) => response.Data.map(function(item) {
          return {
              id: item.document_type_id,
              text: item.description,
          }
        })
      }));
    });

    $('#unitList').select2(data_select2({
        placeholder: 'Select',
        url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/{{ $orgverid }}',
        callback: (response) => response.data.map(function(item) {
          return {
              id: item.worklocationid,
              text: item.name,
          }
        })
      }));

    $('#categoryDocument').select2(data_select2({
    placeholder: 'Select',
    dropdownParent: $('#DocumentModal'),
    url: "{{ config('api.ema') }}" + '/1e1d846660e051003dc76dd5385e19cf',
    callback: (response) => response.Data.filter(item => item.id >= 1 && item.id <= 5).map(function(item) {
        return {
        id: item.id,
        text: item.name,
        }
      })
    }));

    $('#categoryDocument').change(function(){
      $('#typeDocument').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: $('#DocumentModal'),
        url: "{{ config('api.ema') }}" + '/6e0a2791ef2515a50a5e2d76c2ad84c6/0/' + $(this).val(),
        callback: (response) => response.Data.map(function(item) {
          return {
              id: item.type_id,
              text: item.description,
          }
        })
      }));
      if ($(this).val() == 1) { // pribadi
        $('#family').addClass('d-none');
        $('#education').addClass('d-none');
        $('#supporting').addClass('d-none');
        $('#general').removeClass('col-md-6');
        $('#general').addClass('col-md-12');
        $('#education-form').addClass('d-none');
        $('#typeDocument').html('');
        $('#familyMember').html('');
        $('#educationHistory').html('');
        $('#supportingCategory').html('');
      } else if ($(this).val() == 2){ // keluarga
        $('#family').removeClass('d-none');
        $('#education').addClass('d-none');
        $('#supporting').addClass('d-none');
        $('#general').removeClass('col-md-12');
        $('#general').addClass('col-md-6');
        $('#education-form').addClass('d-none');
        $('#familyMember').select2(data_select2({
          placeholder: 'Select',
          dropdownParent: $('#DocumentModal'),
          url: "{{ config('api.ema') }}" + '/9a01bca1e20f48f736f8238943518334/' + $('#employeeIdentityNumber').val() + '/0/1/0',
          callback: (response) => response.Data.map(function(item) {
            return {
                id: item.employee_family_id,
                text: item.fullname_family,
            }
          })
        }));
        $('#typeDocument').html('');
        $('#educationHistory').html('');
        $('#supportingCategory').html('');
        $('#familyMember').html('');
      } else if ($(this).val() == 4){ // pendidikan
        $('#family').addClass('d-none');
        $('#education').removeClass('d-none');
        $('#supporting').addClass('d-none');
        $('#general').removeClass('col-md-12');
        $('#general').addClass('col-md-6');
        $('#education-form').addClass('d-none');
        $('#educationHistory').select2(data_select2({
          placeholder: 'Select',
          dropdownParent: $('#DocumentModal'),
          url: "{{ config('api.ema') }}" + '/2e029f22248e8141d6cdb669198d51be/' + $('#employeeIdentityNumber').val(),
          callback: (response) => response.Data.map(function(item) {
            return {
                id: item.education_history_id,
                text: item.education_categories + ' - ' + item.school_name,
            }
          })
        }));
      } else if ($(this).val() == 5){ // penunjang
        $('#family').addClass('d-none');
        $('#education').addClass('d-none');
        $('#supporting').removeClass('d-none');
        $('#general').addClass('col-md-12');
        $('#general').removeClass('col-md-6');
        $('#education-form').removeClass('d-none');
        $('#typeDocument').change(function(){
          $('#supportingCategory').select2(data_select2({
            placeholder: 'Select',
            dropdownParent: $('#DocumentModal'),
            url: "{{ config('api.ema') }}" + '/adbaa6e121327260f52f22abc9c385d7/' + $(this).val(),
            callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.document_type_id,
                  text: item.description,
              }
            })
          }));
        });
        $('#typeDocument').html('');
        $('#educationHistory').html('');
        $('#familyMember').html('');
        $('#supportingCategory').html('');
      }
    });

    $('.detail-document').click(function(){
      loading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/20764598aa9148dd2e81dff88ab7e247/' + $(this).data('identity') + '/' + $(this).data('doc_category_id') + '/' + $(this).data('doc_type_id'),
        type: 'GET',
        success: function(res){
          Swal.close();
          console.log(res);
          documentData = res.Data[0];
          $('#documentId').val(documentData.document_id);
          $('#employeeIdentifyNumber').val(documentData.identify_number);
          $('#employeeClassificationDetails').val(documentData.employment_status_name);
          $('#employeeFullname').val(documentData.fullname);
          $('#documentCategory').val(documentData.category_name);
          $('#documentType').val(documentData.type_name);
          $('#documentNumber').val(documentData.letter_number);
          $('#documentDate').val(new Date(documentData.document_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }));
          $('#documentName').val(documentData.detail_name);
          $('#documentDesc').val(documentData.description);
          $('#viewDocument').attr('href', documentData.url);
          $('#approvalDocumentStatus').val(documentData.approval_final_status == null ? 'null' : documentData.approval_final_status);
          $('#approvalDocumentComment').val(documentData.approval_final_comment);
          $('#documentStatusInfo').html(documentData.approval_final_status == null ? '<span class="badge bg-primary">New Submission</span>' : (documentData.approval_final_status == 1 ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-danger">Rejected</span>'));
          $('#documentDateInfo').val(new Date(documentData.approval_final_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }));
          $('#documentNotesInfo').html(documentData.approval_final_comment);
          $('#detailDocumentModal').modal('show');
        },
        error: function(err){
          Swal.close();
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'contact IT for support',
          });
        }
      });
    });

    $('#employeeIdentityNumber').select2(data_select2({
      placeholder: 'Select Employee',
      dropdownParent: $('#DocumentModal'),
      url: "{{ config('api.ema') }}" + '/employees?filters[active_status]=1&sort=fullname&order=asc',
      callback: (response) => response.data.map((item) => ({
      id: item.identity_card_number,
      text: item.fullname,
      }))
    }));
    $('#add-document').click(function(){
      $('#employeeIdentityNumber').html('');
      $('#titleDocument').html(`{{lang('Add').' '.lang('Document')}}`);
      $('#DocumentModal').modal('show');
      $('#categoryDocument').html('');
      $('#familyMember').html('');
      $('#educationHistory').html('');
      $('#typeDocument').html('');
      $('#supportingCategory').html('');
      $('#numberDocument').val('');
      $('#nameDocument').val('');
      $('#dateDocument').val('');
      $('#descDocument').val('');
      $('#urlDocument').val('');
      $("#DocumentModal").modal('show');
    });

    $('#form-document').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const Document = new FormData();
      Document.append('detailname', $('#nameDocument').val()); // required create
      Document.append('identitynumber', $('#employeeIdentityNumber').val()); // required create
      Document.append('documentcategoryid', $('#categoryDocument').val()); // required create
      Document.append('documenttypeid', $('#typeDocument').val()); // required create
      if ($('#urlDocument')[0].files.length > 0) {
        Document.append('url', $('#urlDocument')[0].files[0]);
      }
      Document.append('letternumber', $('#numberDocument').val() ?? '');
      Document.append('documentdate', $('#dateDocument').val() ?? '');
      Document.append('description', $('#descDocument').val() ?? '');
      Document.append('approvalfinalstatus', 1);
      Document.append('approvalfinalcomment', 'APPROVED');
      Document.append('approvalfinalby', $('#approvedBy').val());
      Document.append('approvalfinaldate', new Date().toISOString());
      loading();
      let document_id;
      $('#DocumentModal').modal('hide');
      $.ajax({
        url: "{{ config('api.ema') }}" + '/852691340a60f4cf23c00d3b8a2ea007',
        type: 'POST',
        data: Document,
        processData: false,
        contentType: false,
        success: function(response){
          document_id = response.id;
          //Tambah mappingan data dokumen personal
          if ($('#categoryDocument').val() == 1) {
            $.ajax({
              url: "{{ config('api.ema') }}" + '/bcd2f602ab8d9caa0bb79dea794f62f2',
              type: 'POST',
              async: false,
              data: {
                employeeidentitynumber: $('#employeeIdentityNumber').val(),
                documentid: document_id,
              },
              success: function(){
                toastr.success('Personal Document Mapping Success');
              },
              error: function(err){
                toastr.error('Personal Document Mapping Failed');
              }
            });
          }
          if ($('#categoryDocument').val() == 2) {
            $.ajax({
              url: "{{ config('api.ema') }}" + '/9b771f92c1d4e3c6a51bf31bd6d500d2',
              type: 'POST',
              async: false,
              data: {
                familyid: $('#familyMember').val(),
                documentid: document_id,
              },
              success: function(){
                toastr.success('Family Document Mapping Success');
              },
              error: function(err){
                toastr.error('Family Document Mapping Failed');
              }
            });
          }
          if ($('#categoryDocument').val() == 4) {
            $.ajax({
              url: "{{ config('api.ema') }}" + '/26618ee2388a4805474c40963ded90d7',
              type: 'POST',
              async: false,
              data: {
                educationid: $('#educationHistory').val(),
                documentid: document_id,
              },
              success: function(){
                toastr.success('Education Document Mapping Success');
              },
              error: function(err){
                toastr.error('Education Document Mapping Failed');
              }
            });
          }
          if ($('#categoryDocument').val() == 5) {
            $.ajax({
              url: "{{ config('api.ema') }}" + '/cd6ee587a37bbe21342eebbb4a4e7325',
              type: 'POST',
              async: false,
              data: {
                employeeidentitynumber: $('#employeeIdentityNumber').val(),
                document_id: document_id,
                supportingtypeid: $('#supportingCategory').val(),
                programname: $('#supportingProgramName').val(),
                programdescription: $('#supportingProgramDesc').val(),
                startdate: $('#supportingStartDate').val(),
                enddate: $('#supportingEndDate').val(),
              },
              success: function(){
                toastr.success('Supporting Document Mapping Success');
              },
              error: function(err){
                toastr.error('Supporting Document Mapping Failed');
              }
            });
          }
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "success",
            title: response.message,
            showConfirmButton: false,
            timer: 1500
          });
          location.reload();
        },
        error: function(res){
          $('#DocumentModal').modal('show');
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
      });
    });

    $('#approval-document').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const approvalDocument = new FormData();
      approvalDocument.append('id', $('#documentId').val());
      approvalDocument.append('approvalby', $('#documentApproval').val());
      approvalDocument.append('approvalstatus', $('#approvalDocumentStatus').val());
      approvalDocument.append('approvalcomment', $('#approvalDocumentComment').val());
      approvalDocument.append('approvaldate', new Date().toISOString());
      approvalDocument.append('_method', 'PUT');
      loading();
      $('#detailDocumentModal').modal('hide');
      $.ajax({
        url: "{{ config('api.ema') }}" + '/301bb908670825c97abed4baa0051bfb',
        type: 'POST',
        data: approvalDocument,
        processData: false,
        contentType: false,
        success: function(res){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "success",
            title: res.message,
            showConfirmButton: false,
            timer: 1500
          });
          location.reload();
        },
        error: function(res){
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "error",
            title: res.message,
            showConfirmButton: false,
            timer: 1500
          });
          $('#detailDocumentModal').modal('show');
        }
      });
    });

    $('#documentCategoryList').change(function(){
      if ($(this).val()) {
        $('#docCategory').val($('#documentCategoryList :selected').text());
      } else {
        $('#docCategory').val('');
      }
    });

    $('#documentTypeList').change(function(){
      if ($(this).val()) {
        $('#docType').val($('#documentTypeList :selected').text());
      } else {
        $('#docType').val('');
      }
    });

    $('#unitList').change(function(){
      if ($(this).val()) {
        $('#workLocation').val($('#unitList :selected').text());
      } else {
        $('#workLocation').val('');
      }
    });

    $('#documentTypeSupportingList').change(function(){
      if ($(this).val()) {
        $('#docSupport').val($('#documentTypeSupportingList :selected').text());
      } else {
        $('#docSupport').val('');
      }
    });

    let doccategoryid = getQueryParameter('doccategoryid');
    let doctypeid = getQueryParameter('doctypeid');
    let worklocationid = getQueryParameter('worklocation');
    let docsupportid = getQueryParameter('docsupportid');

    // Fungsi untuk melakukan AJAX POST
    async function approveDocument(item, user) {
        return $.ajax({
            url: "{{ config('api.ema') }}" + '/301bb908670825c97abed4baa0051bfb',
            type: 'POST',
            data: {
                id: item.document_id,
                approvalby: user,
                approvalstatus: 1,
                approvalcomment: 'APPROVED',
                approvaldate: new Date().toISOString(),
                _method: 'POST',
            },
            processData: false,
            contentType: false
        });
    }

    $('#approvalData').click(function(){
      let user = $(this).data('user');
      loading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/20764598aa9148dd2e81dff88ab7e247/0/' + (doccategoryid ? doccategoryid : 0) + '/' + (doctypeid ? doctypeid : 0) + '/' + (docsupportid ? docsupportid : 0) + '/null',
        type: 'GET',
        success:function(res){
          Swal.close();
          $.each(res.Data, function(index, item){
            console.log(item);
            $.ajax({
              url: "{{ config('api.ema') }}" + '/301bb908670825c97abed4baa0051bfb',
              type: 'POST',
              async: false,
              data: {
                id: item.document_id,
                approvalby: user,
                approvalstatus: 1,
                approvalcomment: 'APPROVED',
                approvaldate: new Date().toISOString(),
                _method: 'POST',
              },
              processData: false,
              contentType: false,
              success: function(res){
                console.log(res);
              },
              error: function(err){
                console.log(err);
              }
            });
          });
          Swal.close();
          Swal.fire({
            position: "center",
            icon: "success",
            title: 'All Document Approved',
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
            title: 'Failed to Approve All Document',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    });
  });
</script>
