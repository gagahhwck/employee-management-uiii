@extends('layouts.layoutMaster')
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

    // MODAL SECTION
    $('#add-classification').click(function(){
      $('#classificationName').val($(this).data('employee_name'));
      $('#employeeIdentity').val($(this).data('employee_identity'));
      $('#classificationNrp').val('');
      $('#employeeClassificationStatus').html('');
      $('#employeeClassificationDetails').html('');
      $('#classificationStartDate').val('');
      $('#civilservantnumber').val('');
      $('#classificationNidnK').val('');
      $('#classificationApprovalStatus').val('');
      $('#classificationActiveStatus').val('');
      $('#classificationDocumentId').val('');
      $('#classificationEvidanceTitle').val('');
      $('#classificationEvidanceNumber').val('');
      $('#classificationEvidanceType').html('');
      $('#classificationEvidanceDate').val('');
      $('#classificationEvidanceFile').val('');
      $('#approval-info').addClass('d-none');
      $('#classificationEvidanceDesc').html('');
      $('#classificationDocument').addClass('d-none');
      $('#btnCollapseClassification').removeClass('d-none');
      $('#endpointStatusHistory').val('/264e2674d0df7a97d6613775e5d50de4');
      $('#endpointDocumentStatusHistory').val('/d0d381539195952bebe3518c56db64da');
      $('#endpointEmployeeStatusDocument').val('/5c99d26b5320d28a5893593d34b244ee');
      if ($('#classificationNrp').val() == '') {
        $('#classificationNrp').attr('readonly', false);
      }
      $('#methodStatusHistory').val('POST');
      $('#title-classification').text(`{{ lang('Add').' '.lang('Employee').' '.lang('Classification') }}`);
      $('#btn-submit-classification').text(`{{ lang('Submit') }}`);
      $('#btn-submit-classification').addClass('btn-primary');
      $('#classificationModal').modal('show');
    });

    $('.edit-classification').click(function(){
      loading();
      $.get("{{ config('api.ema') }}" + '/d07209edfe3cc7eff70dee0985469658/' + $(this).data('employee_identity') +'/'+ $(this).data('status_history_id') , function(response) {
        data = response.data[0];
        console.log(data);
        $.get("{{ config('api.ema') }}" + '/f0ea47a99c8f6b9d420bbfa284ba5c2d/0/' + data.employmentstatushistoryid +'/0/'+ data.employeeidentitynumber , function(res) {
          if (res.data.length > 0) {
            doc = res.data[0];
            console.log(doc);
            $('#classificationDocumentId').val(doc.docid);
            $('#classificationEvidanceTitle').val(doc.docname);
            $('#classificationEvidanceNumber').val(doc.docnumber);
            $('#classificationEvidanceType').html(`<option value="${doc.docsubtypemappingid}" selected>${doc.docsubtypename}</option>`);
            $('#classificationEvidanceDesc').val(doc.docdesc);
            $('#classificationEvidanceDate').val(doc.docstartdate ? doc.docstartdate.split(' ')[0] : '');
            $('#classificationDocument').removeClass('d-none');
            $('#classificationDocument').attr('href', doc.docurl);
            Swal.close();
            $('#classificationModal').modal('show');
          } else {
            Swal.close();
            $('#classificationDocument').removeClass('d-none');
            $('#classificationDocument').attr('href', '');
            $('#classificationModal').modal('show');
          }
        }).fail(function() {
          Swal.close();
          $('#classificationDocument').removeClass('d-none');
          $('#classificationDocument').attr('href', '');
          $('#classificationModal').modal('show');
        });
        $('#employmentStatusHistoryId').val(data.employmentstatushistoryid);
        $('#classificationName').val(data.fullname);
        $('#classificationNrp').val(data.employeeidentifynumber);
        $('#employeeIdentity').val(data.employeeidentitynumber);
        $('#employeeClassificationDetails').html(`<option value="${data.employmentstatusid}" selected>${data.employmentstatusname}</option>`);
        $('#classificationStartDate').val(data.startdate ? data.startdate.split(' ')[0] : '');
        $('#classificationServantNip').val(data.civilservantnumber);
        $('#classificationNidnK').val(data.instidentitynumber);
        $('#employeeClassificationStatus').html(`<option value="${data.employmentcategoryid}" selected>${data.employmentcategoryname}</option>`);
        $('#classificationActiveStatus').val(data.activestatus);
        $('#classificationApprovalStatus').val(data.approvalstatus);
        $('#approveDate').html(data.approvaldate ? data.approvaldate.split(' ')[0] : '');
        $('#approveNotes').html(data.approvalcomment ?? '');
        $('#approveStatus').html(data.approvestatus == 1 ? 'Approved' : (data.approvestatus == 0 ? 'Decline' : '-'));
        $('#approval-info').removeClass('d-none');
        $('#btnCollapseClassification').addClass('d-none');
        $('#endpointStatusHistory').val('/48a5284dd87feb48941873c18eef3f54');
        $('#endpointDocumentStatusHistory').val('/b9a9439be9bdf379c1779f598f78dbe8');
        $('#endpointEmployeeStatusDocument').val('/38c50bf1509b6c36a6f57028ce9ed432');
        $('#methodStatusHistory').val('POST');
        $('#title-classification').text(`{{ lang('Edit').' '.lang('Employee').' '.lang('Classification') }}`);
        $('#btn-submit-classification').addClass('btn-warning');
        $('#btn-submit-classification').text(`{{ lang('Update') }}`);
      }).fail(function() {
        Swal.close();
        $('#classificationModal').modal('show');
      });
    });

    $('#add-inpassing').click(function(){
      $('#inpassingModal').modal('show');
      $('#inpassingName').val($(this).data('employee_name'));
      $('#inpassingNrp').val($(this).data('employee_identify'));
      $('#inpassingIdentity').val($(this).data('employee_identity'));
      $('#inpassingRank').html('');
      $('#inpassingStartDate').val('');
      $('#inpassingEndDate').val('');
      $('#inpassingActiveStatus').val('');
      $('#inpassingEvidanceTitle').val('');
      $('#inpassingEvidanceNumber').val('');
      $('#inpassingEvidanceType').html('');
      $('#inpassingEvidanceDate').val('');
      $('#inpassingEvidanceFile').val('');
      $('#approval-inpassing-input').addClass('d-none');
      $('#endpointInpassingHistory').val('/0ddc7b631a09aeef5ab174d68be236f2');
      $('#endpointDocumentInpassingHistory').val('/90e233d821516f5b4a361fb9f3673412');
      $('#endpointEmployeeInpassingDocument').val('/d8d6fb0ba14ff1be59151d13ec97baa6');
      $('#methodInpassingHistory').val('POST');
      $('#title-inpassing').text(`{{ lang('Add').' '.lang('Inpassing').' '.lang('Promotion') }}`);
      $('#btn-submit-inpassing').text(`{{ lang('Submit') }}`);
      $('#btn-submit-inpassing').addClass('btn-primary');
    });

    $('.edit-inpassing').click(function(){
      loading();
      $.get("{{ config('api.ema') }}" + '/af242c955b79a62d78df57ea84168e42/' + $(this).data('employee_identity') +'/'+ $(this).data('inpassing_history_id') , function(response) {
        data = response.data[0];
        $.get("{{ config('api.ema') }}" + '/451e7d5daeb8e7fe3f3e904d51cf0afe/0/' + data.employmentrankfunctionhistoryid + '/0/' + data.employeeidentitynumber, function(response){
          if (response.data.length > 0) {
            docInpassing = response.data[0];
            $('#inpassingEvidanceTitle').val(docInpassing.docname);
            $('#inpassingEvidanceNumber').val(docInpassing.docnumber);
            $('#inpassingEvidanceType').html(`<option value="${docInpassing.docsubtypemappingid}" selected>${docInpassing.docsubtypename}</option>`);
            $('#inpassingEvidanceDate').val(docInpassing.docstartdate ? docInpassing.docstartdate.split(' ')[0] : '');
            $('#inpassingDocument').removeClass('d-none');
            $('#inpassingDocument').attr('href', docInpassing.docurl);
            Swal.close();
            $('#inpassingModal').modal('show');
          } else {
            Swal.close();
            $('#inpassingModal').modal('show');
          }
        }).fail(function(){
          Swal.close();
          $('#inpassingModal').modal('show');
        });
        $('#employmentRankFunctionHistoryId').val(data.employmentrankfunctionhistoryid);
        $('#inpassingIdentity').val(data.employeeidentitynumber);
        $('#inpassingName').val(data.fullname);
        $('#inpassingNrp').val(data.employeeidentifynumber);
        $('#inpassingRank').html(`<option value="${data.employmentrankid}" selected>${data.employmentrankname}</option>`);
        $('#inpassingStartDate').val(data.startdate ? data.startdate.split(' ')[0] : '');
        $('#inpassingEndDate').val(data.enddate ? data.enddate.split(' ')[0] : '');
        if (data.enddate) {
          $('#inpassingEndDate').attr('readonly', false);
        }
        $('#inpassingActiveStatus').val(data.activestatus);
        $('#inpassingApprovalStatus').val(data.approvalstatus);
        $('#btnCollapseInpassing').addClass('d-none');
        $('#endpointInpassingHistory').val('/7a305b1eaa8df33f4696bfe3a0182635');
        $('#endpointDocumentInpassingHistory').val('/1de4195c9938c964df12f52e57efa6c8');
        $('#endpointEmployeeInpassingDocument').val('/43e0901f3a7ce27e3a1a2d266309b702');
        $('#methodInpassingHistory').val('POST');
        $('#title-inpassing').text(`{{ lang('Edit').' '.lang('Inpassing').' '.lang('Promotion') }}`);
        $('#btn-submit-inpassing').addClass('btn-warning');
        $('#btn-submit-inpassing').text(`{{ lang('Update') }}`);
      }).fail(function() {
        Swal.close();
        $('#inpassingModal').modal('show');
      });
    });

    $('#add-functional').click(function(){
      $('#functionalName').val($(this).data('employee_name'));
      $('#functionalNrp').val($(this).data('employee_identify'));
      $('#functionalIdentity').val($(this).data('employee_identity'));
      $('#functionalPosition').html('');
      $('#functionalStartDate').val('');
      $('#functionalEndDate').val('');
      $('#functionalModal').modal('show');
      $('#endpointFunctional').val('/7564bbe8a5a2a4db7f9aecb2010fc4c1');
      $('#endpointFunctionalDocument').val('/79e9497597fd6ac4105e0ceca7e1db01');
      $('#endpointFunctionalMapping').val('/6fb15f445395e074b119bb8d4c4ddc82');
      $('#methodFunction').val('POST');
      $('#title-functional').text(`{{ lang('Add').' '.lang('Functional').' '.lang('Position') }}`);
      $('#btn-submit-functional').text(`{{ lang('Submit') }}`);
      $('#btn-submit-functional').addClass('btn-primary');
    });

    $('.edit-functional').click(function(){
      loading();
      $.get("{{ config('api.ema') }}" + '/97e741e5c02ee4098ed4cf5c5cabbd01/' + $(this).data('employee_identity')  + '/' + $(this).data('functional_history_id'), function(response){
        data = response.data[0];
        $.get("{{ config('api.ema') }}" + '/8197eee9d7cd75ffc32548c7963715e0/0/' + data.employmentfunctionhistoryid + '/0/' + data.employeeidentitynumber, function(response){
          if (response.data.length > 0) {
            docFunctional = response.data[0];
            $('#functionalEvidanceTitle').val(docFunctional.docname);
            $('#functionalEvidanceNumber').val(docFunctional.docnumber);
            $('#functionalEvidanceType').html(`<option value="${docFunctional.docsubtypemappingid}" selected>${docFunctional.docsubtypename}</option>`);
            $('#functionalEvidanceDate').val(docFunctional.docstartdate ? docFunctional.docstartdate.split(' ')[0] : '');
            $('#functionalDocument').removeClass('d-none');
            $('#functionalDocument').attr('href', docFunctional.docurl);
            Swal.close();
            $('#functionalModal').modal('show');
          } else {
            Swal.close();
            $('#functionalModal').modal('show');
          }
        }).fail(function(){
          Swal.close();
          $('#functionalModal').modal('show');
        });
        $('#employmentFunctionHistoryId').val(data.employmentfunctionhistoryid);
        $('#functionalIdentity').val(data.employeeidentitynumber);
        $('#functionalName').val(data.fullname);
        $('#functionalNrp').val(data.employeeidentifynumber);
        $('#functionalPosition').html(`<option value="${data.employmentfunctionid}" selected>${data.employmentfunctionname}</option>`);
        $('#functionalStartDate').val(data.startdate ? data.startdate.split(' ')[0] : '');
        $('#functionalEndDate').val(data.enddate ? data.enddate.split(' ')[0] : '');
        if (data.enddate) {
          $('#functionalEndDate').attr('readonly', false);
        }
        $('#functionalActiveStatus').val(data.activestatus);
        $('#approveFunctionalDate').html(data.approvaldate ? data.approvaldate.split(' ')[0] : '');
        $('#approveFunctionalNotes').html(data.approvalcomment ?? '');
        $('#approveFunctionalStatus').html(data.approvestatus == 1 ? 'Approved' : (data.approvestatus == 0 ? 'Decline' : '-'));
        $('#btnCollapseFunctional').addClass('d-none');
        $('#approval-functional-input').removeClass('d-none');
        $('#approval-functional-info').removeClass('d-none');
        $('#endpointFunctional').val('/10516c773cb7f88dc14e00e111346cdc');
        $('#endpointFunctionalDocument').val('/7305fd6c845c9e4af535da2d78cc5714');
        $('#endpointFunctionalMapping').val('/7cc0078fcf29dde96a6f0b3fd998575c');
        $('#methodFunction').val('POST');
        $('#title-functional').text(`{{ lang('Edit').' '.lang('Functional').' '.lang('Position') }}`);
        $('#btn-submit-functional').addClass('btn-warning');
        $('#btn-submit-functional').text(`{{ lang('Update') }}`);
      }).fail(function(){
        Swal.close();
        $('#functionalModal').modal('show');
      });
    });

    // END MODAL SECTION

    // SELECT2 SECTION
    $('#employeeClassificationStatus').select2(data_select2({
      placeholder: 'Employee Status',
      dropdownParent: '#classificationModal',
      url: "{{ config('api.ema') }}" + '/d71df24d732f13050f0b2b3fab395786/0',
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
        $('.servant-nip').html('Civil Servant NIP');
      } else {
        $('#classificationServantNip').prop('required', false);
        $('.servant-nip').html('Civil Servant NIP');
      }
    });

    $('#employeeClassificationDetails').select2(data_select2({
      placeholder: 'Employee Cassification Details',
      dropdownParent: '#classificationModal',
      url: "{{ config('api.ema') }}" + '/b26a98ce2dcf27a19d94ffc201d1b328/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
            id: item.id,
            text: item.name,
        }
      })
    }));

    $('#classificationEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#classificationModal',
      url: "{{ config('api.ema') }}" + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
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
      url: "{{ config('api.ema') }}" + '/06142ac7337f51ef376672a4ffc45338/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.rankid,
          text: item.rankgroup+' - '+item.rankname,
        }
      })
    }));

    $('#inpassingEvidanceType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#inpassingModal',
      url: "{{ config('api.ema') }}" + '/9ceb82c25327fa265a4212fa4d07711e/2/0/4',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.docsubtypemappingid,
              text: item.docsubtypename,
          }
      })
    }));

    $('#functionalPosition').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#functionalModal',
      url: "{{ config('api.ema') }}" + '/79663a73db8d080be13ee387c057585d/0/0/1',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.id,
          text: item.name,
        }
      })
    }));
    // END SELECT2 SECTION

    // FORM SECTION
    $('#formClassificationEmployee').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const dataClassification = new FormData();
      const docClassification = new FormData();
      dataClassification.append('employeeidentitynumber', $('#employeeIdentity').val()); // required create, update
      dataClassification.append('employeeidentifynumber', $('#classificationNrp').val()); // required create, update
      dataClassification.append('employmentstatusid', $('#employeeClassificationDetails').val()); // required create, update
      dataClassification.append('startdate', $('#classificationStartDate').val()); // required create, update
      dataClassification.append('employmentstatushistoryid', $('#employmentStatusHistoryId').val() ?? ''); // required update
      dataClassification.append('instidentitynumber', $('#classificationNidnK').val() ?? ''); // nullable create, update
      dataClassification.append('employmentcategoryid', $('#employeeClassificationStatus').val() ?? ''); // nullable create, update
      dataClassification.append('civilservantnumber', $('#classificationServantNip').val() ?? ''); // nullable create, update
      dataClassification.append('_method', $('#methodStatusHistory').val());
      dataClassification.append('activestatus',$('#classificationActiveStatus').val() ?? ''); // nullable create, update
      docClassification.append('docsubtypemappingid', $('#classificationEvidanceType').val()); // required create
      docClassification.append('name', $('#classificationEvidanceTitle').val()); // required create
      docClassification.append('number', $('#classificationEvidanceNumber').val()); // nullable create
      docClassification.append('employeeidentitynumber', $('#employeeIdentity').val()); // required create
      docClassification.append('description', $('#classificationEvidanceDesc').val()); // required create
      if ($("#classificationEvidanceFile")[0].files.length > 0) {
        docClassification.append('url', ($("#classificationEvidanceFile")[0].files[0])); // required create
      }
      let employmentstatushistoryid;
      let documentid;
      loading();
      $.ajax({
        url: "{{ config('api.ema') }}" + $('#endpointStatusHistory').val(),
        type: 'POST',
        data: dataClassification,
        contentType: false,
        processData: false,
        success:function(res){
          employmentstatushistoryid = res.employmentstatushistoryid;
          if ($('#methodStatusHistory').val() == 'POST') {
            $.ajax({
              url: "{{ config('api.ema') }}" + '/4b341b52e3424df25a5f173a01e421c2',
              type: 'POST',
              async: false,
              data: {
                employmentstatushistoryid: $('#employmentStatusHistoryId').val() || employmentstatushistoryid,
                activestatus: $('#classificationActiveStatus').val(),
                approvalstatus: null,
                approvaldate: null,
                approvalcomment: null,
                _method: 'POST'
              },
              success: function(){
                toastr.warning('Jabatan mengalami perubahan, silahkan menunggu persetujuan');

              },
              error: function(){
                toastr.error('Gagal mengubah status jabatan');
              }
            });
          }
          if ($("#classificationEvidanceFile")[0].files.length > 0) {
            $.ajax({
              url: "{{ config('api.ema') }}" + $('#endpointDocumentStatusHistory').val(),
              type: 'POST',
              async: false,
              data: docClassification,
              contentType: false,
              processData: false,
              success: function(response){
                documentid = response.docid;
                $.ajax({
                  url: "{{ config('api.ema') }}" + $('#endpointEmployeeStatusDocument').val(),
                  type: 'POST',
                  async: false,
                  data: {
                    employmentstatushistoryid: employmentstatushistoryid,
                    docid: documentid,
                  },
                  success:function(){
                    $('#classificationModal').modal('hide');
                    Swal.close();
                    Swal.fire({
                      icon: 'success',
                      title: 'Success',
                      text: 'Status History Successfully Updated With Document',
                      showConfirmButton: false,
                      timer: 1500
                    });
                    location.reload();
                  },
                  error: function() {
                    Swal.close();
                  }
                });
              },
              error: function() {
                Swal.close();
                Swal.fire({
                  icon: 'success',
                  title: 'Success',
                  text: 'Status History Failed Updated With Document',
                  showConfirmButton: false,
                  timer: 1500
                });
              }
            });
          } else {
            $('#classificationModal').modal('hide');
            Swal.close();
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: 'Status History Successfully Updated Without Document',
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          }
        },
        error: function(res) {
          Swal.close();
          console.log(res);
          Swal.fire({
            icon: 'failed',
            title: 'failed',
            text: 'Status History Failed!',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    });

    $('#classificationApprovalStatus').change(function(){
      loading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/4b341b52e3424df25a5f173a01e421c2',
        type: 'POST',
        data: {
          employmentstatushistoryid: $('#employmentStatusHistoryId').val(),
          activestatus: $(this).val(),
          approvalstatus: $(this).val(),
          approvaldate: new Date().toISOString().split('T')[0],
          approvalcomment: $(this).val() == 1 ? 'APPROVED' : 'REJECTED',
          _method: 'POST'
        },
        success: function(response){
          Swal.close();
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: 'Approval Status Successfully Updated',
            showConfirmButton: false,
            timer: 1500
          });
        },
        error: function(res){
          Swal.close();
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to update approval status',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    });

    $('#formFunctionalEmployee').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const dataFunctional = new FormData();
      const docFunctional = new FormData();
      dataFunctional.append('employmentfunctionhistoryid', $('#employmentFunctionHistoryId').val() ?? ''); // required update
      dataFunctional.append('employeeidentitynumber', $('#functionalIdentity').val()); // required create, update
      dataFunctional.append('employmentfunctionid', $('#functionalPosition').val()); // required create, update
      dataFunctional.append('startdate', $('#functionalStartDate').val()); // required create, update
      dataFunctional.append('enddate', $('#functionalEndDate').val() ?? ''); // nullable create, update
      dataFunctional.append('activestatus', $('#functionalActiveStatus').val() ?? ''); // nullable create, update
      dataFunctional.append('_method', $('#methodFunction').val());
      docFunctional.append('docsubtypemappingid', $('#functionalEvidanceType').val()); // required create
      docFunctional.append('name', $('#functionalEvidanceTitle').val()); // required create
      docFunctional.append('number', $('#functionalEvidanceNumber').val()); // nullable create
      docFunctional.append('employeeidentitynumber', $('#functionalIdentity').val()); // required create
      docFunctional.append('description', $('#functionalEvidanceDesc').val()); // required create
      if ($("#functionalEvidanceFile")[0].files.length > 0) {
        docFunctional.append('url', ($("#functionalEvidanceFile")[0].files[0])); // required create
      }
      let employmentfunctionhistoryid;
      let documentid;
      loading();
      $.ajax({
        url: "{{ config('api.ema') }}" + $('#endpointFunctional').val(),
        type: 'POST',
        data: dataFunctional,
        contentType: false,
        processData: false,
        success: function(res){
          employmentfunctionhistoryid = res.employmentfunctionhistoryid;
          if ($("#functionalEvidanceFile")[0].files.length > 0) {
            $.ajax({
              url: "{{ config('api.ema') }}" + $('#endpointFunctionalDocument').val(),
              type: 'POST',
              data: docFunctional,
              contentType: false,
              processData: false,
              success: function(response){
                documentid = response.docid;
                $.ajax({
                  url: "{{ config('api.ema') }}" + $('#endpointFunctionalMapping').val(),
                  type: 'POST',
                  data: {
                    employmentfunctionhistoryid: employmentfunctionhistoryid,
                    docid: documentid
                  },
                  success: function(){
                    $('#functionalModal').modal('hide');
                    Swal.close();
                    Swal.fire({
                      icon: 'success',
                      title: 'Success',
                      text: 'Functional History Successfully Updated With Document',
                      showConfirmButton: false,
                      timer: 1500
                    });
                    location.reload();
                  },
                  error: function(){
                    Swal.close();
                    Swal.fire({
                      icon: 'error',
                      title: 'Error',
                      text: 'Functional History Failed Updated With Document',
                      showConfirmButton: false,
                      timer: 1500
                    });
                  }
                });
              }
            });
          } else {
            $('#functionalModal').modal('hide');
            Swal.close();
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: 'Functional History Successfully Updated Without Document',
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          }
        },
        error: function(){
          Swal.close();
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Functional History Failed Updated Without Document',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });

    });

    $('#formInpassingEmployee').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const dataInpassing = new FormData();
      const docInpassing = new FormData();
      dataInpassing.append('employmentrankfunctionhistoryid', $('#employmentRankFunctionHistoryId').val() ?? ''); // required update
      dataInpassing.append('employeeidentitynumber', $('#inpassingIdentity').val()); // required create, update
      dataInpassing.append('employmentrankid', $('#inpassingRank').val()); // required create, update
      dataInpassing.append('startdate', $('#inpassingStartDate').val()); // required create, update
      dataInpassing.append('enddate', $('#inpassingEndDate').val() ?? ''); // nullable create, update
      dataInpassing.append('activestatus', $('#inpassingActiveStatus').val() ?? ''); // nullable create, update
      dataInpassing.append('_method', $('#methodInpassingHistory').val());
      docInpassing.append('docsubtypemappingid', $('#inpassingEvidanceType').val()); // required create
      docInpassing.append('name', $('#inpassingEvidanceTitle').val()); // required create
      docInpassing.append('number', $('#inpassingEvidanceNumber').val()); // nullable create
      docInpassing.append('employeeidentitynumber', $('#inpassingIdentity').val()); // required create
      docInpassing.append('description', $('#inpassingEvidanceDesc').val()); // required create
      if ($("#inpassingEvidanceFile")[0].files.length > 0) {
        docInpassing.append('url', ($("#inpassingEvidanceFile")[0].files[0])); // required create
      }
      let employmentrankhistoryid;
      let documentid;
      loading();
      if ($('#methodInpassingHistory').val() == 'POST') {
        $.ajax({
          url: "{{ config('api.ema') }}" + '/aa33ab4b1cf41ccf5a366b33026e8536',
          type: 'POST',
          data: {
            employmentrankfunctionhistoryid: $('#employmentRankFunctionHistoryId').val() || employmentrankhistoryid,
            activestatus: $('#inpassingActiveStatus').val(),
            approvalstatus: null,
            approvaldate: null,
            approvalcomment: null,
            _method: 'POST'
          },
          success: function(){
            toastr.warning('Golongan mengalami perubahan, silahkan menunggu persetujuan');

          },
          error: function(){
            toastr.error('Gagal mengubah status golongan');
          }
        });
      }
      $.ajax({
        url : "{{ config('api.ema') }}" + $('#endpointInpassingHistory').val(),
        type: 'POST',
        data: dataInpassing,
        contentType: false,
        processData: false,
        success: function(res){
          employmentrankhistoryid = res.employmentrankfunctionhistoryid;
          if ($("#inpassingEvidanceFile")[0].files.length > 0) {
            $.ajax({
              url: "{{ config('api.ema') }}" + $('#endpointDocumentInpassingHistory').val(),
              type: 'POST',
              data: docInpassing,
              contentType: false,
              processData: false,
              success: function(response){
                documentid = response.docid;
                $.ajax({
                  url: "{{ config('api.ema') }}" + $('#endpointEmployeeInpassingDocument').val(),
                  type: 'POST',
                  data: {
                    rankfunctionhistoryid: employmentrankhistoryid,
                    docid: documentid
                  },
                  success: function(){
                    $('#inpassingModal').modal('hide');
                    Swal.close();
                    Swal.fire({
                      icon: 'success',
                      title: 'Success',
                      text: 'Inpassing History Successfully Updated With Document',
                      showConfirmButton: false,
                      timer: 1500
                    });
                    location.reload();
                  },
                  error: function(){
                    Swal.close();
                    Swal.fire({
                      icon: 'error',
                      title: 'Error',
                      text: 'Inpassing History Failed Updated With Document',
                      showConfirmButton: false,
                      timer: 1500
                    });
                  }
                });
              }
            });
          } else {
            $('#inpassingModal').modal('hide');
            Swal.close();
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: 'Inpassing History Successfully Updated Without Document',
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          }
        },
        error: function(){
          Swal.close();
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Inpassing History Failed Updated Without Document',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    });

    $('#inpassingApprovalStatus').change(function(){
      loading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/aa33ab4b1cf41ccf5a366b33026e8536',
        type: 'POST',
        data: {
          employmentrankfunctionhistoryid : $('#employmentRankFunctionHistoryId').val(),
          activestatus: $(this).val(),
          approvalstatus: $(this).val(),
          approvaldate: new Date().toISOString().split('T')[0],
          approvalcomment: $(this).val() == 1 ? 'APPROVED' : 'REJECTED',
          _method: 'POST'
        },
        success: function(){
          Swal.close();
          $('#inpassingModal').modal('hide');
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: 'Approval Status Successfully Updated',
            showConfirmButton: false,
            timer: 1500
          });
          location.reload();
        },
        error: function(){
          Swal.close();
          $('#inpassingModal').modal('hide');
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to update approval status',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    });

    $('#functionalApprovalStatus').change(function(){
      loading();
      $.ajax({
        url: "{{ config('api.ema') }}" + '/aa33ab4b1cf41ccf5a366b33026e8536',
        type: 'POST',
        data: {
          employmentrankfunctionhistoryid : $('#employmentFunctionHistoryId').val(),
          activestatus: $(this).val(),
          approvalstatus: $(this).val(),
          approvaldate: new Date().toISOString().split('T')[0],
          approvalcomment: $(this).val() == 1 ? 'APPROVED' : 'REJECTED',
          _method: 'POST'
        },
        success: function(){
          Swal.close();
          $('#inpassingModal').modal('hide');
          Swal.fire({
            icon: 'success',
            title: 'Success',
            text: 'Approval Status Successfully Updated',
            showConfirmButton: false,
            timer: 1500
          });
          location.reload();
        },
        error: function(){
          Swal.close();
          $('#inpassingModal').modal('hide');
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to update approval status',
            showConfirmButton: false,
            timer: 1500
          });
        }
      });
    });
    // END FORM SECTION

    // FUNCTION SECTION
    $('#inpassingStartDate').blur(function() {
      $('#inpassingEndDate').val(moment($('#inpassingStartDate').val()).add(4, 'years').format('YYYY-MM-DD'));
      $('#inpassingEndDate').attr('readonly', false);
    });
    // END FUNCTION SECTION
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
          <p class="fs-normal my-2">{{ $rank == null ? '-' : $rank->employmentranknamegroup }}</p>
        </div>
      </div>
      <hr>
    </div>
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#employee-classification-detail">{{ lang('Employee Classification Details') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link {{ $personal->employment_type_id == 1 ? '' : 'disabled' }}" role="tab" data-bs-toggle="tab" data-bs-target="#functional-position">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#inpassing-promotion">{{ lang('Inpassing and Promotion') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="employee-classification-detail" role="tabpanel">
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
                <td>{!! $item->approvalstatus === null ? '<span class="badge bg-secondary">-</span>' : ($item->approvalstatus == '1' ? '<span class="badge bg-success">Approved</span>' : ($item->approvalstatus == '0' ? '<span class="badge bg-danger">Decline</span>' : '')) !!}</td>
                <td>{!! $item->activestatus === null ? '<span class="badge bg-secondary">-</span>' : ($item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Not Active</span>') !!}</td>
                <td>
                  @permission('ema.admin-status-classification-edit')
                  <button class="btn edit-classification"
                  data-employee_identity="{{ $item->employeeidentitynumber }}"
                  data-status_history_id="{{ $item->employmentstatushistoryid }}">
                    <i class="text-info fa-solid fa-info-circle"></i>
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
            @permission('ema.admin-functional-position-create')
            <button class="btn btn-sm btn-success" id="add-functional"
            data-employee_identity="{{ $personal->employee_identity_number }}"
            data-employee_identify="{{ $personal->identify_number }}"
            data-employee_name="{{ $personal->name }}">
              <i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}
            </button>
            @endpermission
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
              @foreach ($functionals as $item)
              <tr>
                <td>{{ no($functionals, $loop) }}</td>
                <td>{{ $item->employmentfunctionname }}</td>
                <td>{{ $item->startdate ? date('d M Y', strtotime($item->startdate)) : '-' }}</td>
                <td>{{ $item->duration }}</td>
                <td>{{ $item->functionalpromotion }}</td>
                <td>{!! $item->approvalstatus === null ? '<span class="badge bg-secondary">-</span>' : ($item->approvalstatus == '1' ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-danger">Decline</span>') !!}</td>
                <td>{!! $item->activestatus === null ? '<span class="badge bg-secondary">-</span>' : ($item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Not Active</span>') !!}</td>
                <td>
                  @permission('ema.admin-functional-position-edit')
                  <button class="btn edit-functional"
                  data-employee_identity="{{ $item->employeeidentitynumber }}"
                  data-functional_history_id="{{ $item->employmentfunctionhistoryid }}">
                    <i class="text-info fa-solid fa-info-circle"></i>
                  </button>
                  @endpermission
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="inpassing-promotion" role="tabpanel">
          <div class="text-end">
            @permission('ema.admin-inpassing-promotion-create')
            <button class="btn btn-sm btn-success" id="add-inpassing"
              data-employee_identity="{{ $personal->employee_identity_number }}"
              data-employee_identify="{{ $personal->identify_number }}"
              data-employee_name="{{ $personal->name }}" >
                <i class="fa-solid fa-plus"></i> {{ lang('Add Data') }}
            </button>
            @endpermission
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
                <td>{!! $item->approvalstatus === null ? '<span class="badge bg-secondary">-</span>' : ($item->approvalstatus == '1' ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-danger">Decline</span>') !!}</td>
                <td>{!! $item->activestatus === null ? '<span class="badge bg-secondary">-</span>' : ($item->activestatus == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Not Active</span>') !!}</td>
                <td>
                  @permission('ema.admin-inpassing-promotion-edit')
                  <button class="btn edit-inpassing"
                  data-employee_identity="{{ $item->employeeidentitynumber }}"
                  data-inpassing_history_id="{{ $item->employmentrankfunctionhistoryid }}">
                    <i class="text-info fa-solid fa-info-circle"></i>
                  </button>
                  @endpermission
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
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Employee Classification') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="classificationName" readonly>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Status').' '.lang('Employee') }}</label>
                <select class="form-select" id="employeeClassificationStatus" disabled></select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Employee').' '.lang('Classification').' '.lang('Detail') }}</label>
                <select class="form-select" id="employeeClassificationDetails" disabled></select>
              </div>
              <div class="mb-2">
                <label class="form-label"></label>{{ lang('Work Start Date') }}</label>
                <input class="form-control" type="date" id="classificationStartDate" readonly>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }}</label>
                <input class="form-control" type="number" id="classificationNrp" readonly>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label servant-nip">NIP PNS</label>
                <input class="form-control" type="number" id="classificationServantNip" readonly>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NIDN/NIDK/NITK') }}</label>
                <input class="form-control" type="number" id="classificationNidnK" disabled>
              </div>
            </div>
          </div>
          <div class="row d-none" id="approval-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" id="classificationApprovalStatus" disabled>
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" id="classificationActiveStatus" disabled>
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="text-center mt-2">
            <a class="btn d-none" id="classificationDocument" href="" data-fancybox><i class="text-danger fa-2x fa-solid fa-file-pdf"></i></a>
          </div>
          <div class="d-none" id="approval-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveStatus"></p>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
  </div>
</div>

{{-- functional modal --}}
<div class="modal fade" id="classificationModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-classification"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="classificationName" readonly>
                <input type="hidden" id="employeeIdentity">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Status').' '.lang('Employee') }}</label>
                <select class="form-select" name="employmentcategoryid" id="employeeClassificationStatus"></select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Employee').' '.lang('Classification').' '.lang('Detail') }}</label>
                <select class="form-select" name="employmentstatusid" id="employeeClassificationDetails"></select>
              </div>
              <div class="mb-2">
                <label class="form-label"></label>{{ lang('Work Start Date') }}</label>
                <input class="form-control" type="date" id="classificationStartDate" name="start_date">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }}</label>
                <input class="form-control" type="number" name="employeeidentifynumber" id="classificationNrp" readonly pattern="\d*" maxlength="14">
                <small class="feedback-nrp"></small>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label servant-nip">NIP PNS</label>
                <input class="form-control" type="number" id="classificationServantNip" name="civilservantnumber">
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NIDN/NIDK/NITK') }}</label>
                <input class="form-control" type="number" name="instidentitynumber" id="classificationNidnK">
              </div>
            </div>
          </div>
          <div class="row d-none" id="approval-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" name="approvalstatus" id="classificationApprovalStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" name="active_status" id="classificationActiveStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="text-center mt-2">
            <a class="btn d-none" id="classificationDocument" href="" data-fancybox><i class="text-danger fa-2x fa-solid fa-file-pdf"></i></a>
          </div>
          <div class="mb-3 text-end">
            <button class="btn btn-sm btn-primary" id="btnCollapseClassification" type="button" data-bs-toggle="collapse" data-bs-target="#collapseClassification" aria-expanded="false" aria-controls="collapseClassification">
              {{ lang('Upload File Area') }}
            </button>
          </div>
          <div class="collapse" id="collapseClassification">
            <div class="p-3 mb-3 border">
              <input type="hidden" name="docid" id="classificationDocumentId">
              <div class="row" id="evidanceForm">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Title') }}</label>
                    <input class="form-control" type="text" name="name" id="classificationEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Number') }}</label>
                    <input class="form-control" type="text" name="number" id="classificationEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Type') }}</label>
                    <select class="form-select" name="docsubtypemappingid" id="classificationEvidanceType"></select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Date') }}</label>
                    <input class="form-control" type="date" name="start_date" id="classificationEvidanceDate">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence') }}</label>
                    <input class="form-control" type="file" name="url" id="classificationEvidanceFile">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Description') }}</label>
                    <textarea class="form-control" name="desc" id="classificationEvidanceDesc"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="d-none" id="approval-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveStatus"></p>
                </div>
              </div>
            </div>
          </div>
        </div>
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
        <input type="hidden" name="employmentrankfunctionhistoryid" id="employmentRankFunctionHistoryId">
        <input type="hidden" id="endpointInpassingHistory">
        <input type="hidden" id="endpointDocumentInpassingHistory">
        <input type="hidden" id="endpointEmployeeInpassingDocument">
        <input type="hidden" id="methodInpassingHistory">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="inpassingName" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }}</label>
                <input class="form-control" type="text" name="employeeidentifynumber" id="inpassingNrp" readonly>
                <input type="hidden" name="employeeidentitynumber" id="inpassingIdentity">
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Rank') }}</label>
            <select class="form-select" name="employmentrankid" id="inpassingRank"></select>
          </div>
          <div class="text-center mt-2">
            <a class="btn d-none" id="inpassingDocument" href="" data-fancybox><i class="text-danger fa-2x fa-solid fa-file-pdf"></i></a>
          </div>
          <div class="mb-2 d-flex justify-content-between">
            <label class="form-label">{{ lang('Evidence Upload') }}</label>
            <a class="btn" href="" id="inpassingDocument" data-fancybox></a>
            <button class="btn btn-success btn-sm" id="btnCollapseInpassing" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInpassing" aria-expanded="false" aria-controls="collapseInpassing">add file</button>
          </div>
          <div class="collapse" id="collapseInpassing">
            <div class="p-3 mb-3 border">
              <input type="hidden" name="docid" id="inpassingDocumentId">
              <div class="row" id="evidanceForm">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Title') }}</label>
                    <input class="form-control" type="text" name="name" id="inpassingEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Number') }}</label>
                    <input class="form-control" type="text" name="number" id="inpassingEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Type') }}</label>
                    <select class="form-select" name="docsubtypemappingid" id="inpassingEvidanceType"></select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Date') }}</label>
                    <input class="form-control" type="date" name="start_date" id="inpassingEvidanceDate">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence') }}</label>
                    <input class="form-control" type="file" name="url" id="inpassingEvidanceFile">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Description') }}</label>
                    <textarea class="form-control" name="desc" id="inpassingEvidanceDesc"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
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
          <div class="row d-none" id="approval-inpassing-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" name="approvalstatus" id="inpassingApprovalStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" name="active_status" id="inpassingActiveStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="d-none" id="approval-inpassing-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveInpassingDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveInpassingNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveInpassingStatus"></p>
                </div>
              </div>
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


@endsection
