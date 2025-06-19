@extends('layouts.layoutMaster')

@section('title', 'Add SOTK')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/rateyo/rateyo.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/datatables-buttons.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/jszip/jszip.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/pdfmake/pdfmake.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.html5.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/datatables-buttons/buttons.print.js')}}"></script>
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
<style>

  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .custom-file-input {
    display: none;
  }
  .custom-file-label {
    cursor: pointer;
  }
  .circle {
    width: 80px; /* adjust as needed */
    height: 80px; /* adjust as needed */
    border-radius: 50%;
    background-color: #003B5C;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }
</style>
@endsection

@section('page-script')
<script src="{{asset('assets/js/wizard-sotk-data.js')}}"></script>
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
      $('.document-upload').css('display', 'none');
      var dataId = $(this).data('id');
      var orgverId = $(this).data('orgverid');
      var categoryId = $(this).data('category_id');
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
          console.log(response);
          $('#modalStructure').modal('show');
          $('#orgVerId').val(orgverId);
          $('#workLocationId').val(response.data[0].worklocationid);
          $('#docId').val(response.data[0].docid);
          $('#structureName').val(response.data[0].name);
          $('#structureDescription').html(response.data[0].desc);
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

    // ===== START ADD POSITION =====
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
      $('#endpointPosition').val('/0daede0f4656cf5f309cbd16d32e620b');
      $('#methodPosition').val('post');
    });
    // ===== END ADD POSITION =====

    // ===== START EDIT POSITION =====
    $('.edit-position').click(function(){
      $('#title-position').html('Edit Position');
      Swal.fire({
        title: 'Please Wait !',
        html: 'Fetching Data...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
      });
      // GET CATEGORY POSITION
      $.ajax({
        url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b/'+ $(this).data('category'),
        type: 'GET',
        success: function(response) {
          Swal.close();
          $('#positionCategoryId').html(`<option value='${response.data[0].id}' selected>${response.data[0].name}</option>`);
        },
      })
      // END CATEGORY POSITION
      $('#position-id').val($(this).data('id'));
      $('#positionName').val($(this).data('name'));
      $('#positionDescription').html($(this).data('desc'));
      $('#positionSructureId').html(`<option value='${$(this).data('work_location_id')}' selected>${$(this).data('work_location_name')}</option>`);
      $('#startDatePosition').val($(this).data('date'));
      $('#positionBossId').html(`<option value='${$(this).data('parent_id')}' selected>${$(this).data('parent_name')}</option>`);
      $('#previousPositionId').html(`<option value='${$(this).data('prev_id')}' selected>${$(this).data('prev_name')}</option>`);
      $('#methodPosition').val('put');
      $('#endpointPosition').val('/be5e2d9120d0ba8790107771f2deccff');

      if ($(this).data('main_position_status') == 1) {
        $('#isLeader').val('1');
      } else {
        $('#isLeader').val('0');
      }
    });
    // ===== END EDIT POSITION =====

    // ===== START ADD JOB DESC =====
    $('#jobdesc-modal').click(function(){
      $('#title-job-desc').html('Add Job Description');
      $('#positionDescriptionJobDesc').val('');
      $('#typeJobDesc').html('');
      $('#activeStatusJobDesc').val('');
      $('')
      $('#endpointJobDesc').val('/8403cfc517ed68c1cc3ff5f99b4a424f');
      $('#methodJobDesc').val('post');
    });
    // ===== END ADD JOB DESC =====

    // ===== START EDIT JOB DESC =====
    $(document).on('click','.edit-jobdesc',function(){
      $('#title-job-desc').html('Edit Job Description');
      $('#jobDescId').val($(this).data('jobdesc_id'));
      $('#jobDescPosId').val($(this).data('position_job_id'));
      $('#positionDescriptionJobDesc').html($(this).data('desc_job'));
      $('#typeJobDesc').html(`<option value='${$(this).data('type_id')}' selected>${$(this).data('type_name')}</option>`);
      $('#activeStatusJobDesc').val($(this).data('active_status'));
      $('#methodJobDesc').val('put');
      $('#endpointJobDesc').val('/a948b4d28f94682250585dba24f15609');

    })
    // ===== END EDIT JOB DESC =====

    $('#close-desc-job').click(function(){
      $('#jobDescriptionModal').modal('show');
      $('#jobModal').modal('hide');
    });

    $('.edit-jobdesc').click(function(){
      $('#title-desc').html('Job Description Data');
      $('.position-id').val($(this).data('position_id'));
      Swal.fire({
        title: 'Please Wait !',
        html: 'Fetching Data...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
      });
      $.ajax({
        url : apiUrl + `/3dc0984f96abc8947f046c225c87e47e/0/0/0/`+ $('.position-id').val(),
        type: 'get',
        success: function(response) {
          $('#position-name').val(response.data[0].name);
          $('#position-id').val(response.data[0].positionid);
          $.ajax({
            url : apiUrl + '/05efc8706ecd2f452e4e09fdec0d5b6c/'+$('#position-id').val(),
            type: 'get',
            success: function(response){
              Swal.close();
              $('#jobDescriptionModal').modal('show');
              let html = '';
              if (response.data.length > 0 ) {
                response.data.map(function(item) {
                  html += `<tr>
                    <td>${item.desc}</td>
                    <td>${item.typename}</td>
                    <td>${item.activestatus == true ? 'Yes' : 'No'}</td>
                    <td>
                      <button type="button" class="btn btn-sm btn-warning edit-jobdesc" data-jobdesc_id="${item.jobdescid}" data-position_job_id="${item.positionid}" data-desc_job="${item.desc}" data-type_id="${item.type}" data-type_name="${item.typename}" data-active_status="${item.activestatus}" data-bs-toggle="modal" data-bs-target="#jobModal">
                        <i class="fas fa-edit"></i>
                      </button>
                    </td>
                  </tr>`;
                });
              } else {
                html += `<tr>
                  <td colspan="4" class="text-center">No Data</td>
                </tr>`;
              }
              $('#table-jobdesc').html(html);
            }
          })
        },
      })
    });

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
              dataStructure.append('worklocationprevid', $("#previousStructure").val() ?? "");
              dataStructure.append('parentid', $("#parentStructure").val() ?? "");
              dataStructure.append('orgverid', $("#orgVerId").val());
              dataStructure.append('docid', response.docid);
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
                  if ($('#methodStructure').val() == 'post'){
                    Swal.fire({
                      position: "center",
                      icon: "success",
                      title: "Work location successfully added",
                      showConfirmButton: false,
                      timer: 1500
                    });
                  } else {
                    Swal.fire({
                      position: "center",
                      icon: "warning",
                      title: "Work location successfully updated",
                      showConfirmButton: false,
                      timer: 1500
                    });
                  }
                  location.reload();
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
            dataStructure.append('worklocationprevid', $("#previousStructure").val() ?? "");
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
                if ($('#methodStructure').val() == 'post'){
                  Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Work location successfully added",
                    showConfirmButton: false,
                    timer: 1500
                  });
                } else {
                  Swal.fire({
                    position: "center",
                    icon: "warning",
                    title: "Work location successfully updated",
                    showConfirmButton: false,
                    timer: 1500
                  });
                }
                location.reload();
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

      // ===== START POST POSITION =====
      $('#form-position').submit(function(event){
        event.preventDefault();
        const form = $(this);
        const formPosition = new FormData();
        formPosition.append('positionid', $('#position-id').val());
        formPosition.append('category', $('#positionCategoryId').val());
        formPosition.append('name', $('#positionName').val());
        formPosition.append('desc', $('#positionDescription').val());
        formPosition.append('worklocationid', $('#positionSructureId').val());
        formPosition.append('tier', $('#tierPosition').val());
        formPosition.append('startdate', $('#startDatePosition').val());
        formPosition.append('parentid', $('#positionBossId').val() ?? "");
        formPosition.append('positionprevid', $('#previousPositionId').val() ?? "");
        formPosition.append('positionmainstatus', $('#isLeader').val());
        formPosition.append('positionactivestatus', $('#positionActiveStatus').val());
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
            if ($('#methodPosition').val() == 'post'){
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Position successfully added",
                showConfirmButton: false,
                timer: 1500
              });
            } else {
              Swal.fire({
                position: "center",
                icon: "warning",
                title: "Position successfully updated",
                showConfirmButton: false,
                timer: 1500
              });
            }
            location.reload();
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
      // ===== END POST POSITION =====

      // ===== START POST JOB DESC =====
      $('#form-desc-job').submit(function(event){
        event.preventDefault();
        const form = $(this);
        const formJobDesc = new FormData();
        formJobDesc.append('positionid', $('.position-id').val());
        formJobDesc.append('jobdescid', $('#jobDescId').val() ?? "");
        formJobDesc.append('type', $('#typeJobDesc').val());
        formJobDesc.append('desc', $('#positionDescriptionJobDesc').val());
        formJobDesc.append('activestatus', $('#activeStatusJobDesc').val());
        formJobDesc.append('endpoint', $('#endpointJobDesc').val());
        formJobDesc.append('_method', $('#methodJobDesc').val());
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
          url: apiUrl + $('#endpointJobDesc').val(),
          type: 'post',
          data: formJobDesc,
          processData: false,
          contentType: false,
          success: function(response) {
            Swal.close();
            if ($('#methodJobDesc').val() == 'put') {
              Swal.fire({
                position: "center",
                icon: "warning",
                title: "Job Description successfully updated",
                showConfirmButton: false,
                timer: 1500
              });
            } else {
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Job Description successfully added",
                showConfirmButton: false,
                timer: 1500
              });
            }
            location.reload();
            $.ajax({
              url : apiUrl + `/3dc0984f96abc8947f046c225c87e47e/0/0/0/`+ $('#positionIdJobDesc').val(),
              type: 'get',
              success: function(response) {
                $('#position-name').val(response.data[0].name);
                $('#positionIdJobDesc').val(response.data[0].positionid);
                Swal.close();
                $.ajax({
                  url : apiUrl + '/05efc8706ecd2f452e4e09fdec0d5b6c/'+$('#positionIdJobDesc').val(),
                  type: 'get',
                  success: function(response){
                    let html = '';
                    response.data.map(function(item) {
                      html += `<tr>
                        <td>${item.desc}</td>
                        <td>${item.typename}</td>
                        <td>${item.activestatus == true ? 'Yes' : 'No'}</td>
                        <td>
                          <button type="button" class="btn btn-sm btn-warning edit-jobdesc" data-position_id="${item.positionid}" data-bs-toggle="modal" data-bs-target="#jobModal">
                            <i class="fas fa-edit"></i>
                          </button>
                        </td>
                      </tr>`;
                    });
                    $('#table-jobdesc').html(html);
                  }
                })
              },
            });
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
      // ===== END POST JOB DESC =====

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
            id: item.positionid,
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
            id: item.worklocationid,
            text: item.worklocationname,
        }
      })
    }));

    $('#positionSructureId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#positionModal',
      url: apiUrl + `/64d4f7003b9cc79b015f2abad3be857d/{{ request('id') }}`,
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.worklocationid,
            text: item.name,
        }
      })
    }));

    $('#typeJobDesc').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#jobModal',
      url: apiUrl + '/ca78db7c378e2b83ca331e797f3371c0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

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

    $('.btn-finish').click(function(){
      Swal.fire({
        title: 'Are you sure?',
        text: "You want to finish this process",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            position: "center",
            icon: "success",
            title: "New structure successfully added",
            showConfirmButton: false,
            timer: 1500
          });
          location.href = baseUrl + '/struktur-organisasi';
          Swal.close();
        }
      });
    });
  });


  function clickHere() {
      $("#decree").toggle();
      $("#decreeDocument").prop('disabled', function(i, v) {
          return !v;
      });
    }
    $(".toggle-button").click(clickHere);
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
    <li class="breadcrumb-item">
      <a href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('SOTK Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Create') }}</li>
  </ol>
</nav>
<!-- Checkout Wizard -->
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.structure-organization.step', ['id' => 'data-sotk', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'SOTK Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.structure-organization.step', ['id' => 'struktur-data', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Stucture Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.structure-organization.step', ['id' => 'position-data', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Position Data'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
    <!-- DATA SOTK -->
    <div id="data-sotk" class="content">
      @include('content.structure-organization.steps.sotk')
    </div>

    <!-- STUKTUR DATA -->
    <div id="struktur-data" class="content">
      @include('content.structure-organization.steps.structure')
    </div>

    <!-- POSITION DATA -->
    <div id="position-data" class="content">
      @include('content.structure-organization.steps.position')
    </div>
  </div>
</div>
<!--/ Checkout Wizard -->
  @endsection

