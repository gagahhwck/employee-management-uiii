@extends('layouts/layoutMaster')

@section('title', 'Manage Employees')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css') }}"/>
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/rateyo/rateyo.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>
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
<script src="{{asset('assets/js/wizard-employee-data.js')}}"></script>
<script>
  $('document').ready(function(){
    // PERSONAL DATA SECTION
    $('#imageUpload').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $("#imageUpload").addClass('is-invalid');
        } else {
          $("#imageUpload").removeClass('is-invalid');
        }
      } else {
        $("#imageUpload").removeClass('is-invalid');
      }
    });

    $('#validate-identify').click(function(){
      Swal.fire({
        title: 'Warning',
        text: `Please continue filling in employee status (required)`,
        icon: 'warning',
        confirmButtonText: 'OK'
      }).then((result) => {
        if (result.isConfirmed) {
          location.href = baseUrl + '/status-pegawai/kelola-status/detail-status-pegawai/' + $(this).data('identity');
        }
      });
    });

    $('#IdentityCardNumber').keyup(function(){
      $('#idCardNumber').val($('#IdentityCardNumber').val());
    });

    $('#idCardFile').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $("#idCardFile").addClass('is-invalid');
        } else {
          $("#idCardFile").removeClass('is-invalid');
        }
      }
    });

    $('#taxCardFile').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $("#taxCardFile").addClass('is-invalid');
        } else {
          $("#taxCardFile").removeClass('is-invalid');
        }
      }
    });

    $('#BpjsKesehatanFile').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $("#BpjsKesehatanFile").addClass('is-invalid');
        } else {
          $("#BpjsKesehatanFile").removeClass('is-invalid');
        }
      }
    });

    $('#BpjsKetenagakerjaanFile').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $("#BpjsKetenagakerjaanFile").addClass('is-invalid');
        } else {
          $("#BpjsKetenagakerjaanFile").removeClass('is-invalid');
        }
      }
    });

    $('#bloodType').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/5c2545d4cc76ebfd7923d61d28f0f638',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item,
              text: item,
          }
        })
    }));

    $('#rhesusType').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/e0255455c96bdc1a691fa833cd9b9ece',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item,
              text: item,
          }
      })
    }));

    $('#nationality').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/656e4f66e3d64b398e28f32c5a364466',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.nationality,
          }
        })
    }));

    $('#gender').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/4dca921574decc447fe18547a9121db7',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.id,
            text: item.nameen,
        }
      })
    }));

    $('#religion').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/6176ad706c225e80e4731d477f318026',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.religionen,
          }
      })
    }));

    $('#form-personal-data').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formPersonalData = new FormData();
      if ($("#imageUpload")[0].files.length > 0) {
        formPersonalData.append('photourl', ($("#imageUpload")[0].files[0]));
      }
      formPersonalData.append('identifynumber', $("#identifyNumber").val()); // required update
      formPersonalData.append('identitycardnumber', $("#IdentityCardNumber").val()); // required update
      formPersonalData.append('name', $('#fullName').val()); // required update
      formPersonalData.append('birthplace', $('#birthPlace').val()); // required update
      formPersonalData.append('birthdate', $('#birthDate').val()); // required update
      formPersonalData.append('bloodtype', $('#bloodType').val() ?? "");
      formPersonalData.append('rhesustype', $('#rhesusType').val() ?? "");
      formPersonalData.append('gender', $('#gender').val()); // required update
      formPersonalData.append('religion', $('#religion').val() ?? "");
      formPersonalData.append('height', $('#height').val() ?? "");
      formPersonalData.append('weight', $('#weight').val() ?? "");
      formPersonalData.append('taxidnumber', $('#taxCardNumber').val() ?? "");
      formPersonalData.append('healthinsurancenumber', $('#healthInsuranceNumber').val() ?? "");
      formPersonalData.append('taxidnumber', $('#taxCardNumber').val() ?? "");
      formPersonalData.append('employmentinsurancenumber', $('#employmentInsuranceNumber').val() ?? "");
      formPersonalData.append('workstartdate', $('#workStartDate').val() ?? "");
      formPersonalData.append('activestatus', $('#activeStatus').val() ?? "");
      formPersonalData.append('_method', 'PUT');
      loading();
      $.ajax({
        url: apiUrl + '/edada5bb23f313fff2ef6e908ccf8061',
        type: 'POST',
        data: formPersonalData,
        processData: false,
        contentType: false,
        success: function(response){
          // update file id card
          if ($('#idCardFile').val() && $('#identityCardId').val()) {
            const formIdCardFile = new FormData();
            const formIdCard = new FormData();
            formIdCardFile.append('docid', $('#identityCardId').val()); // required update
            formIdCardFile.append('identitynumber', $('#IdentityCardNumber').val()); // required update
            formIdCardFile.append('documentcategoryid', 1); // required update
            formIdCardFile.append('documenttypeid', 11); // required update
            formIdCardFile.append('url', $('#idCardFile')[0].files[0]);
            formIdCard.append('docid', $('#identityCardId').val()); // required update
            formIdCard.append('identitynumber', $('#IdentityCardNumber').val()); // required update
            formIdCard.append('documentcategoryid', 1); // required update
            formIdCard.append('documenttypeid', 11); // required update
            formIdCard.append('detailname', 'KTP-'+$('#IdentityCardNumber').val()+'-'+$('#fullName').val());
            formIdCard.append('letternumber', $('#idCardNumber').val() ?? '');
            formIdCard.append('documentdate', $('#documentDateIdCard').val() ?? '');
            $.ajax({
              url : apiUrl + '/03ad4a6721f6c14e6f5a13f66575faed',
              type: 'POST',
              data: formIdCardFile,
              async: false,
              processData: false,
              contentType: false,
              success: function(){
                toastr.success('ID Card File successfully updated');
              },
              error: function(){
                toastr.error('ID Card File failed updated');
              }
            });
            // mapping id card
            $.ajax({
              url : apiUrl + '/61217e2aaf74522090ad373d48161b98',
              type: 'POST',
              data: formIdCard,
              async: false,
              processData: false,
              contentType: false,
              success: function(){
                toastr.success('ID Card Mapping successfully updated');
              },
              error: function(){
                toastr.error('ID Card Mapping failed updated');
              }
            });
          }
          // update file npwp
          if ($('#taxCardFile').val() && $('#taxCardId').val()) {
            const formNpwpFile = new FormData();
            const formNpwp = new FormData();
            formNpwpFile.append('docid', $('#taxCardId').val()); // required update
            formNpwpFile.append('identitynumber', $('#IdentityCardNumber').val()); // required update
            formNpwpFile.append('documentcategoryid', 1); // required update
            formNpwpFile.append('documenttypeid', 13); // required update
            formNpwpFile.append('url', $('#taxCardFile')[0].files[0]);
            formNpwp.append('docid', $('#taxCardId').val()); // required update
            formNpwp.append('identitynumber', $('#IdentityCardNumber').val()); // required update
            formNpwp.append('documentcategoryid', 1); // required update
            formNpwp.append('documenttypeid', 13); // required update
            formNpwp.append('detailname', 'NPWP-'+$('#IdentityCardNumber').val()+'-'+$('#fullName').val());
            formNpwp.append('letternumber', $('#taxCardNumber').val() ?? '');
            formNpwp.append('documentdate', $('#documentDateTaxCard').val() ?? '');
            $.ajax({
              url : apiUrl + '/03ad4a6721f6c14e6f5a13f66575faed',
              type: 'POST',
              data: formNpwpFile,
              async: false,
              processData: false,
              contentType: false,
              success: function(){
                toastr.success('Employee Tax Card File successfully updated');
              },
              error: function(){
                toastr.error('Employee Tax Card File failed updated');
              }
            });
            // mapping npwp
            $.ajax({
              url : apiUrl + '/61217e2aaf74522090ad373d48161b98',
              type: 'POST',
              data: formNpwp,
              async: false,
              processData: false,
              contentType: false,
              success: function(){
                toastr.success('Employee Tax Card Mapping successfully updated');
              },
              error: function(){
                toastr.error('Employee Tax Card Mapping failed updated');
              }
            });
          }
          // update file bpjs
          if ($('#BpjsKesehatanFile').val() && $('#healthInsuranceId').val()) {
            const formBpjsFile = new FormData();
            const formBpjs = new FormData();
            formBpjsFile.append('docid', $('#healthInsuranceId').val()); // required update
            formBpjsFile.append('identitynumber', $('#IdentityCardNumber').val()); // required update
            formBpjsFile.append('documentcategoryid', 1); // required update
            formBpjsFile.append('documenttypeid', 14); // required update
            formBpjsFile.append('url', $('#BpjsKesehatanFile')[0].files[0]);
            formBpjs.append('docid', $('#healthInsuranceId').val()); // required update
            formBpjs.append('identitynumber', $('#IdentityCardNumber').val()); // required update
            formBpjs.append('documentcategoryid', 1); // required update
            formBpjs.append('documenttypeid', 14); // required update
            formBpjs.append('detailname', 'BPJS Kesehatan-'+$('#IdentityCardNumber').val()+'-'+$('#fullName').val());
            formBpjs.append('letternumber', $('#healthInsuranceNumber').val() ?? '');
            formBpjs.append('documentdate', $('#docHealthInsurance').val() ?? '');
            $.ajax({
              url : apiUrl + '/03ad4a6721f6c14e6f5a13f66575faed',
              type: 'POST',
              data: formBpjsFile,
              async: false,
              processData: false,
              contentType: false,
              success: function(){
                toastr.success('Health Insurance File successfully updated');
              },
              error: function(){
                toastr.error('Health Insurance File failed updated');
              }
            });
            // mapping bpjs
            $.ajax({
              url : apiUrl + '/61217e2aaf74522090ad373d48161b98',
              type: 'POST',
              data: formBpjs,
              async: false,
              processData: false,
              contentType: false,
              success: function(){
                toastr.success('Health Insurance Mapping successfully updated');
              },
              error: function(){
                toastr.error('Health Insurance Mapping failed updated');
              }
            });
          }
          // update file insurance
          if ($('#BpjsKetenagakerjaanFile').val() && $('#employeeInsuranceId').val()) {
            const formInsuranceFile = new FormData();
            const formInsurance = new FormData();
            formInsuranceFile.append('docid', $('#employeeInsuranceId').val()); // required update
            formInsuranceFile.append('identitynumber', $('#IdentityCardNumber').val()); // required update
            formInsuranceFile.append('documentcategoryid', 1); // required update
            formInsuranceFile.append('documenttypeid', 34); // required update
            formInsuranceFile.append('url', $('#BpjsKetenagakerjaanFile')[0].files[0]);
            formInsurance.append('docid', $('#employeeInsuranceId').val()); // required update
            formInsurance.append('identitynumber', $('#IdentityCardNumber').val()); // required update
            formInsurance.append('documentcategoryid', 1); // required update
            formInsurance.append('documenttypeid', 34); // required update
            formInsurance.append('detailname', 'BPJS Ketenagakerjaan-'+$('#IdentityCardNumber').val()+'-'+$('#fullName').val());
            formInsurance.append('letternumber', $('#employmentInsuranceNumber').val() ?? '');
            formInsurance.append('documentdate', $('#documentDateBpjsK').val() ?? '');
            $.ajax({
              url : apiUrl + '/03ad4a6721f6c14e6f5a13f66575faed',
              type: 'POST',
              data: formInsuranceFile,
              async: false,
              processData: false,
              contentType: false,
              success: function(){
                toastr.success('Employment Insurance File successfully updated');
              },
              error: function(){
                toastr.error('Employment Insurance File failed updated');
              }
            });
            // mapping insurance
            $.ajax({
              url : apiUrl + '/61217e2aaf74522090ad373d48161b98',
              type: 'POST',
              data: formInsurance,
              async: false,
              processData: false,
              contentType: false,
              success: function(){
                toastr.success('Employment Insurance Mapping successfully updated');
              },
              error: function(){
                toastr.error('Employment Insurance Mapping failed updated');
              }
            });
          }

          // add id card
          if ($('#idCardFile').val() && !$('#identityCardId').val()) {
            const formIdCard = new FormData();
            formIdCard.append('detailname', 'KTP-'+$('#IdentityCardNumber').val()+'-'+$('#fullName').val()); // required create
            formIdCard.append('identitynumber',$('#IdentityCardNumber').val()); // required create
            formIdCard.append('documentcategoryid', 1); // required create
            formIdCard.append('documenttypeid', 11); // required create
            formIdCard.append('letternumber',$('#idCardNumber').val()); // required create
            formIdCard.append('documentdate', $('#documentDateIdCard').val() ?? "");
            formIdCard.append('url', $('#idCardFile')[0].files[0]);
            formIdCard.append('description', 'KARTU TANDA PENDUDUK');
            $.ajax({
              url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
              type: 'POST',
              data: formIdCard,
              async: false,
              contentType: false,
              processData: false,
              success: function(response){
                //Tambah mappingan data dokumen personal
                $.ajax({
                  url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                  type: 'POST',
                  async: false,
                  data: {
                    employeeidentitynumber: $('#IdentityCardNumber').val(),
                    documentid: response.id
                  },
                  success: function(){
                    toastr.success('Employee ID Card successfully added');
                  },
                  error: function(){
                    toastr.error('Employee ID Card failed to add');
                  }
                });
              },
              error: function(){
                toastr.error('Employee ID Card failed to add');
              }
            });
          }

          // add npwp
          if ($('#taxCardFile').val() && !$('#taxCardId').val()) {
            const formNpwp = new FormData();
            formNpwp.append('detailname', 'NPWP-'+$('#IdentityCardNumber').val()+'-'+$('#fullName').val()); // required create
            formNpwp.append('identitynumber',$('#IdentityCardNumber').val()); // required create
            formNpwp.append('documentcategoryid', 1); // required create
            formNpwp.append('documenttypeid', 13); // required create
            formNpwp.append('letternumber',$('#taxCardNumber').val()); // required create
            formNpwp.append('documentdate', $('#documentDateTaxCard').val() ?? "");
            formNpwp.append('url', $('#taxCardFile')[0].files[0]);
            formNpwp.append('description', 'NPWP');
            $.ajax({
              url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
              type: 'POST',
              data: formNpwp,
              async: false,
              contentType: false,
              processData: false,
              success: function(response){
                //Tambah mappingan data dokumen personal
                $.ajax({
                  url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                  type: 'POST',
                  async: false,
                  data: {
                    employeeidentitynumber: $('#IdentityCardNumber').val(),
                    documentid: response.id
                  },
                  success: function(){
                    toastr.success('Employee Tax Card successfully added');
                  },
                  error: function(){
                    toastr.error('Employee Tax Card failed to add');
                  }
                });
              },
              error: function(){
                toastr.error('Employee Tax Card failed to add');
              }
            });
          }

          // add bpjs
          if ($('#BpjsKesehatanFile').val() && !$('#healthInsuranceId').val()) {
            const formBpjs = new FormData();
            formBpjs.append('detailname', 'BPJS Kesehatan-'+$('#IdentityCardNumber').val()+'-'+$('#fullName').val()); // required create
            formBpjs.append('identitynumber',$('#IdentityCardNumber').val()); // required create
            formBpjs.append('documentcategoryid', 1); // required create
            formBpjs.append('documenttypeid', 14); // required create
            formBpjs.append('letternumber',$('#healthInsuranceNumber').val()); // required create
            formBpjs.append('documentdate', $('#docHealthInsurance').val() ?? "");
            formBpjs.append('url', $('#BpjsKesehatanFile')[0].files[0]);
            formBpjs.append('description', 'BPJS KESEHATAN');
            $.ajax({
              url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
              type: 'POST',
              data: formBpjs,
              async: false,
              contentType: false,
              processData: false,
              success: function(response){
                //Tambah mappingan data dokumen personal
                $.ajax({
                  url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                  type: 'POST',
                  async: false,
                  data: {
                    employeeidentitynumber: $('#IdentityCardNumber').val(),
                    documentid: response.id
                  },
                  success: function(){
                    toastr.success('Employee Health Insurance successfully added');
                  },
                  error: function(){
                    toastr.error('Employee Health Insurance failed to add');
                  }
                });
              },
              error: function(){
                toastr.error('Employee Health Insurance failed to add');
              }
            });
          }

          // add insurance
          if ($('#BpjsKetenagakerjaanFile').val() && !$('#employeeInsuranceId').val()) {
            const formInsurance = new FormData();
            formInsurance.append('detailname', 'BPJS Ketenagakerjaan-'+$('#IdentityCardNumber').val()+'-'+$('#fullName').val()); // required create
            formInsurance.append('identitynumber',$('#IdentityCardNumber').val()); // required create
            formInsurance.append('documentcategoryid', 1); // required create
            formInsurance.append('documenttypeid', 34); // required create
            formInsurance.append('letternumber',$('#employmentInsuranceNumber').val()); // required create
            formInsurance.append('documentdate', $('#documentDateBpjsK').val() ?? "");
            formInsurance.append('url', $('#BpjsKetenagakerjaanFile')[0].files[0]);
            formInsurance.append('description', 'BPJS KETENAGAKERJAAN');
            $.ajax({
              url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
              type: 'POST',
              data: formInsurance,
              async: false,
              contentType: false,
              processData: false,
              success: function(response){
                //Tambah mappingan data dokumen personal
                $.ajax({
                  url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                  type: 'POST',
                  async: false,
                  data: {
                    employeeidentitynumber: $('#IdentityCardNumber').val(),
                    documentid: response.id
                  },
                  success: function(){
                    toastr.success('Employee Employment Insurance successfully added');
                  },
                  error: function(){
                    toastr.error('Employee Employment Insurance failed to add');
                  }
                });
              },
              error: function(){
                toastr.error('Employee Employment Insurance failed to add');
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
        error:function(res){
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
    // END PERSONAL DATA SECTION

    // START CONTACT & ADDRESS SECTION
    // address type
    $('#addressType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#addressModal',
      url: apiUrl + '/80b547d161bb166ec6c32e97bf639ef7',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.detail_name,
          }
        })
    }));

    // address country
    $('#country').select2(data_select2({
      placeholder: 'Select Country',
      dropdownParent: '#addressModal',
      url: apiUrl + '/06438e76eea47b9bf69ba2fcb1e2cb58',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.countryid,
            text: item.countryname,
        }
      })
    }));

    // address province
    $("#country").change(function () {
      $('#province').val(null).trigger('change');
      $('#province').select2(data_select2({
          placeholder: 'Select Province',
          dropdownParent: '#addressModal',
          url: apiUrl + '/6149250ac4ddaeec48682e5dd95e97ba/' + $('#country').val(),
          callback: (response) => response.Data.map(function(item) {
            return {
                id: item.provinceid,
                text: item.provincename,
            }
          })
      }));
    });

    // address city
    $("#province").change(function () {
      $('#city').val(null).trigger('change');
      $('#city').select2(data_select2({
          placeholder: 'Select City',
          dropdownParent: '#addressModal',
          url: apiUrl + '/f4968a236a3e8567e6997f48bbf47410/' + $('#country').val() + '/' + $('#province').val() ,
          callback: (response) => response.Data.map(function(item) {
            return {
                id: item.cityregionid,
                text: item.cityregionname,
            }
          })
      }));
    });

    // contact type
    $('#contactType').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#contactModal',
      url: apiUrl + '/1e7ef12e1fc3b04caa971cd07cb2e0d4',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.type,
          }
        })
    }));

    $('.add-address').click(function(){
      $('#title-address').html('Add Address')
      $('#employeeIdentityNumber').val($(this).data('id'))
      $('#endpointAddress').val('/81b365d7cbd61e2520cbfb734380825e')
      $('#methodAddress').val('post')
      $('#addressType').html('')
      $('#address').val('')
      $('#country').html('')
      $('#province').html('')
      $('#city').html('')
      $('#postalCode').val('')
      $('#button-address').addClass('btn-primary')
      $('#button-address').html('Submit')
    })

    $('.edit-address').click(function(){
      $('#title-address').html('Edit Address')
      $('#employeeIdentityNumber').val($(this).data('employee'))
      $('#endpointAddress').val('/8fc9070f7524bd116db7d089a3e605dc')
      $('#methodAddress').val('put')
      $('#idAddress').val($(this).data('id'))
      $("#addressType").html('<option value="'+$(this).data('address_type_id')+'" selected>'+$(this).data('address_type')+'<option>');
      $("#address").html($(this).data('address'));
      $("#city").html('<option value="'+$(this).data('city_id')+'" selected>'+$(this).data('city')+'<option>');
      Swal.fire({
          title: 'Please Wait !',
          html: 'Processing...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
              Swal.showLoading();
          },
      });
      if ($('#city').val()) {
        $.ajax({
        url: apiUrl + '/f4968a236a3e8567e6997f48bbf47410/0/0/'+$(this).data('city_id')+'/'+$(this).data('city'),
        type: 'get',
        success: function(response){
          $.ajax({
            url: apiUrl + '/6149250ac4ddaeec48682e5dd95e97ba/'+response.Data[0].countryid+'/'+response.Data[0].provinceid,
            type: 'get',
            success: function(response){
              $("#province").html('<option value="'+response.Data[0].provinceid+'" selected>'+response.Data[0].provincename+'<option>');
                $.ajax({
                  url: apiUrl + '/06438e76eea47b9bf69ba2fcb1e2cb58/'+response.Data[0].countryid,
                  type: 'get',
                  success: function(response){
                    Swal.close()
                    $("#country").html('<option value="'+response.Data[0].countryid+'" selected>'+response.Data[0].countryname+'<option>');
                  }
                })
              }
            })
          }
        })
      }
      Swal.close()
      $("#postalCode").val($(this).data('postal_code'));
      $('#button-address').addClass('btn-warning')
      $('#button-address').html('Update')
    })

    $('#form-address').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const formAddress = new FormData();
      formAddress.append('employeeidentitynumber', $("#employeeIdentityNumber").val() ?? "");
      formAddress.append('addresstypeid', $('#addressType').val() ?? "");
      formAddress.append('cityregionid', $('#city').val() ?? "");
      formAddress.append('address', $('#address').val() ?? "");
      formAddress.append('postalcode', $('#postalCode').val() ?? "");
      formAddress.append('_method',$('#methodAddress').val());
      formAddress.append('endpoint', $('#endpointAddress').val());
      formAddress.append('id', $('#idAddress').val() ?? "");
      if ($('#idAddress').val() && $('.permission-employee').val() == 1) {
        formAddress.append('activestatus', 1);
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
      $.ajax({
        url: apiUrl + $('#endpointAddress').val(),
        type: 'POST',
        data: formAddress,
        processData: false,
        contentType: false,
        success: function(response){
          if (response.success || response.status == 'Success') {
            if ($('#methodAddress').val() == 'put') {
              Swal.fire({
                position: "center",
                icon: "warning",
                title: "Address successfully updated",
                showConfirmButton: false,
                timer: 1500
              });
            }else{
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Address successfully saved",
                showConfirmButton: false,
                timer: 1500
              });
            }
            location.reload()
          } else {
            Swal.fire({
              position: "center",
              icon: "error",
              title: "Address failed saved",
              showConfirmButton: false,
              timer: 1500
            });
            toastr.error(response.message);
          }
        },
        error: function(res){
          Swal.fire({
            position: "center",
            icon: "error",
            title: "Address failed saved",
            showConfirmButton: false,
            timer: 1500
          });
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
      })
    });

    $('.add-contact').click(function(){
      $('#title-contact').html('Add Contacts');
      $('#endpointContact').val('/d67caa8b9c91f3c21b33455cc8418137');
      $('#employeeIdentityContact').val($(this).data('id'));
      $('#methodContact').val('post');
      $('#contactType').html('');
      $('#accountValue').val('');
      $('#button-contact').addClass('btn-primary');
      $('#button-contact').html('Submit');
    });

    $('.edit-contact').click(function(){
      if ($(this).data('id_contact')) {
        $('#input-name').removeClass('d-none');
        $('#btn-check-email').addClass('d-none');
        $('#button-contact').attr('disabled',false);
      }
      if ($(this).data('contact_type_id') == 2) {
        $('#input-name').attr('readonly',true);
        $('#button-contact').attr('disabled',true);
      }
      $('#title-contact').html('Edit Contacts');
      $('#endpointContact').val('/ab51236db79dee3ce8e9e4851d505f81');
      $('#methodContact').val('put');
      $('#idContact').val($(this).data('id_contact'));
      $('#employeeIdentityContact').val($(this).data('employee_contact'));
      $('#contactType').html('<option value='+$(this).data('contact_type_id')+' selected>'+$(this).data('contact_type')+'<option>');
      $('#accountValue').val($(this).data('account_value'));
      $('#button-contact').addClass('btn-warning');
      $('#button-contact').html('Update');
    });

    // start contact check
    $('#contactType').change(function(){
      $('#input-name').removeClass('d-none');
      if ($('#contactType').val() == 2) {
        $('#btn-check-email').removeClass('d-none');
      } else {
        $('#btn-check-email').addClass('d-none');
      }
    });

    $('#accountValue').keyup(function(){
      if ($('#accountValue').val()) {
        $('#button-contact').attr('disabled',false);
        $('#btn-check-email').attr('disabled',false);
      } else {
        $('#button-contact').attr('disabled',true);
        $('#btn-check-email').attr('disabled',true);
      }
    });

    $('#btn-check-email').click(function(){
      $('#btn-check-email').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Checking...');
      const emailInstitution = $('#accountValue').val();
      const regex = /^[a-zA-Z0-9._%+-]+@uiii\.ac\.id$/;
      if (regex.test(emailInstitution)) {
        $.ajax({
          url: apiUrl + '/4c6a1b1f71da885e04eead0c55bd8eff/' + $('#accountValue').val(),
          type: 'get',
          success: function(response){
            $('#btn-check-email').html('Check Email');
            if (response.data == null) {
              Swal.fire({
                title: 'Email Available',
                text: 'Email available, you can use this email',
                icon: 'success',
                showConfirmButton: false,
                timer: 1500
              });
              $('#button-contact').attr('disabled',false);
            } else {
              Swal.fire({
                title: 'Email Already Registered',
                text: 'Email already registered, please use another email',
                icon: 'warning',
                showConfirmButton: false,
                timer: 1500
              });
              $('#button-contact').attr('disabled',true);
            }
          }
        });
      } else {
        Swal.fire({
          title: 'Invalid Email',
          text: 'Please use email with domain uiii.ac.id',
          icon: 'warning',
          showConfirmButton: false,
          timer: 1500
        });
        $('#button-contact').attr('disabled',true);
        $('#btn-check-email').html('Check Email');
      }
    });

    $('#form-contact').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const formContact = new FormData();
      const formMappingContact = new FormData();
      formContact.append('employeeidentitynumber', $('#employeeIdentityContact').val());
      formContact.append('id', $('#idContact').val() ?? "");
      formContact.append('contacttypeid', $('#contactType').val());
      formContact.append('accountvalue', $('#accountValue').val());
      formContact.append('accountname', $('#accountName').val() ?? "");
      formContact.append('privacystatus', $('#privacyStatus').val() ?? "");
      formContact.append('mainprioritystatus', $('#mainPriorityStatus').val() ?? "");
      formContact.append('_method',$('#methodContact').val());
      formContact.append('endpoint', $('#endpointContact').val());
      if ($('#idContact').val() && $('.permission-employee').val() == 1) {
        formContact.append('activestatus', 1);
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
      $.ajax({
        url: apiUrl + $('#endpointContact').val(),
        type: 'POST',
        data: formContact,
        processData: false,
        contentType: false,
        success: function(response){
          if ($('#contactType').val() == 2){
            $.ajax({
              url: apiUrl + '/mapping_employee_user',
              type: 'POST',
              data: {
                employee_identity_number: $('#employeeIdentityContact').val(),
                accountvalue: $('#accountValue').val(),
              },
              success: function(response){
                if ($('#methodContact').val() == 'put') {
                  Swal.fire({
                    position: "center",
                    icon: "warning",
                    title: response.message,
                    showConfirmButton: false,
                    timer: 1500
                  });
                } else {
                  Swal.fire({
                    position: "center",
                    icon: "success",
                    title: response.message,
                    showConfirmButton: false,
                    timer: 1500
                  });
                }
              },
              error: function(res){
                Swal.fire({
                  position: "center",
                  icon: "error",
                  title: JSON.parse(res.responseText).message,
                  showConfirmButton: false,
                  timer: 1500
                });
              }
            })
          }
          if (response.success || response.status == 'Success') {
            if ($('#methodContact').val() == 'put') {
              Swal.fire({
                position: "center",
                icon: "warning",
                title: "Contact successfully updated",
                showConfirmButton: false,
                timer: 1500
              });
            }else{
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Contact successfully saved",
                showConfirmButton: false,
                timer: 1500
              });
            }
            location.reload();
          } else {
            Swal.fire({
              position: "center",
              icon: "error",
              title: "Contact failed saved",
              showConfirmButton: false,
              timer: 1500
            });
            toastr.error(response.message);
          }
        },
        error: function(res){
          Swal.fire({
            position: "center",
            icon: "error",
            title: "Contact failed saved",
            showConfirmButton: false,
            timer: 1500
          });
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
      })
    });

    // END CONTACT & ADDRESS SECTION

    // START EDUCATION SECTION
    // education
    $('#eduCategory').select2(data_select2({
      placeholder: 'Select Category',
      dropdownParent: '#educationModal',
      url: apiUrl + '/87db2096cef82b7759f23a7961a01962',
      callback: (response) => response.Data.map(function(item) {
        return {
          id: item.id,
          text: item.description,
        }
      })
    }));

    // start school

    // country
    $('#countryEdu').select2(data_select2({
      placeholder: 'Select Country',
      dropdownParent: '#educationModal',
      url: apiUrl + '/06438e76eea47b9bf69ba2fcb1e2cb58',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.countryid,
            text: item.countryname,
        }
      })
    }));

    // province
    $("#countryEdu").change(function () {
      $('#provinceEdu').val(null).trigger('change');
      $('#provinceEdu').select2(data_select2({
          placeholder: 'Select Province',
          dropdownParent: '#educationModal',
          url: apiUrl + '/6149250ac4ddaeec48682e5dd95e97ba/' + $('#countryEdu').val(),
          callback: (response) => response.Data.map(function(item) {
            return {
                id: item.provinceid,
                text: item.provincename,
            }
          })
      }));
    });

    // city
    $("#provinceEdu").change(function () {
      $('#cityEdu').val(null).trigger('change');
      $('#cityEdu').select2(data_select2({
          placeholder: 'Select City',
          dropdownParent: '#educationModal',
          url: apiUrl + '/f4968a236a3e8567e6997f48bbf47410/' + $('#countryEdu').val() + '/' + $('#provinceEdu').val() ,
          callback: (response) => response.Data.map(function(item) {
            return {
                id: item.cityregionid,
                text: item.cityregionname,
            }
          })
      }));
    });

    // highschool
    $("#cityEdu").change(function () {
      $('#HighSchoolEdu').val(null).trigger('change');
      $('#HighSchoolEdu').select2(data_select2({
          placeholder: 'Select School',
          dropdownParent: '#educationModal',
          url: apiUrl + '/df26ad9a308fe26a0d6dfce02570b7b3/0/' + $('#cityEdu').val() ,
          callback: (response) => response.Data.map(function(item) {
            return {
                id: item.id,
                text: item.name,
            }
          })
      }));
    });

    // end school

    // institusi
    $('#institutionList').select2(data_select2({
      placeholder: 'Select Institution',
      dropdownParent: '#educationModal',
      url: apiUrl + '/d6b065e96d3522465cabd7ab2587b3dd',
      callback: (response) => response.Data.map(function(item) {
        return {
          id: item.id,
          text: item.name,
        }
      })
    }));

    // education program
    $('#eduProgramList').select2(data_select2({
      placeholder: 'Select Program',
      dropdownParent: '#educationModal',
      url: apiUrl + '/a9ca61237fc671767eb6b0626dd64ea2',
      callback: (response) => response.Data.map(function(item) {
        return {
          id: item.id,
          text: item.program_name,
        }
      })
    }));

    $('#eduCategory').change(function(){
      var id = $('#eduCategory').val();
      if (id == 1 || id == 2) {
        $("#sd-smp").removeClass('d-none');
        $('#sma').addClass('d-none');
        $('#highSchool').val('');
        $('#highSchool').attr('disabled',true);
        $('#HighSchoolEdu').html();
        $('.sarjana').addClass('d-none');
        $('#diplomaSchool').val('');
        $('#programName').val('');
        $('#eduProgramList').html('');
        $('#academicDegree').addClass('d-none');
        $('#other-institution').attr('data-id_decree', 1);
      }else if(id == 3){
        $("#sd-smp").addClass('d-none');
        $('#eduInstitution').val('');
        $('#sma').removeClass('d-none');
        $('.sarjana').addClass('d-none');
        $('#diplomaSchool').val('');
        $('#programName').val('');
        $('#eduProgramList').html('');
        $('#institutionList').html('');
        $('#academicDegree').addClass('d-none');
        $('#other-institution').attr('data-id_decree', 1);
      }else {
        $("#sd-smp").addClass('d-none');
        $('#eduInstitution').val('');
        $('#sma').addClass('d-none');
        $('#highSchool').val('');
        $('#highSchool').attr('disabled',true);
        $('#HighSchoolEdu').html();
        $('#HighSchoolEdu').attr('disabled',true);
        $('.sarjana').removeClass('d-none');
        $('#academicDegree').removeClass('d-none');
        $('#other-institution').attr('data-id_decree', 2);
      }
    });

    // start education modal
    $('.add-education').click(function(){
      $("#title-edu").html('Add Education History');
      $('#endpointEdu').val('/30e33c31b666c068ec302d7e7d895833')
      $('#approvalStatusBox').addClass('d-none')
      $('#methodEdu').val('POST')
      $("#employeeIdentityEdu").val($(this).data('id'));
      $('#EmployeeName').val($(this).data('employee_name'));
      $("#eduCategory").html('');
      $("#eduInstitution").val('');
      $("#countryEdu").html('');
      $("#provinceEdu").html('');
      $("#cityEdu").html('');
      $('#HighSchoolEdu').html('');
      $('#institutionList').html('');
      $('#eduProgramList').html('');
      $("#finalScore").val('');
      $("#startDate").val('');
      $("#endDate").val('');
      $("#gpaEdu").val('');
      $("#startDateEdu").val('');
      $("#startDateEdu").val('');
      $("#sd-smp").addClass('d-none');
      $("#sma").addClass('d-none');
      $(".sarjana").addClass('d-none');
      $('#academicDegree').addClass('d-none');
      $('#diplomaDocNumber').val('');
      $('#diplomaDocDate').val('');
      $('#diplomaEvidanceUrl').removeAttr('href');
      $('#diplomaEvidanceUrl').addClass('d-none');
      $('#transcriptDocNumber').val('');
      $('#transcriptDocDate').val('');
      $('#transcriptEvidanceUrl').removeAttr('href');
      $('#transcriptEvidanceUrl').addClass('d-none');
      $('#button-edu').addClass('btn btn-primary');
      $('#button-edu').html('Submit');
    });

    $('.edit-education').click(function(){
      $("#title-edu").html('Edit Education History');
      $('#endpointEdu').val('/9b36ecfc6cc21dcdb36a5a025ab83576')
      $('#methodEdu').val('PUT')
      $("#employeeIdentityEdu").val($(this).data('id'));
      $('#educationHistoryId').val($(this).data('education_history_id'));
      $('#educationProgramId').val($(this).data('education_program_id'));
      $('#eduInstitution').val($(this).data('school_name'));
      $('#institutionList').html('<option value='+$(this).data('school_id')+' selected>'+$(this).data('school_name')+'</option>')
      $('#eduProgramList').html('<option value='+$(this).data('education_program_id')+' selected>'+$(this).data('program_name')+'</option>')
      $('#HighSchoolEdu').html('<option value='+$(this).data('school_id')+' selected>'+$(this).data('school_name')+'</option>')
      $('#finalScore').val($(this).data('final_score'));
      $('#startDate').val($(this).data('start_date'));
      $('#endDate').val($(this).data('end_date'));
      $('#approvedStatus').html($(this).data('approval_status') == '0' ? 'REJECTED' : 'APPROVED')
      $('#approvedDate').html($(this).data('approval_date') ?? '-')
      $('#approvedReason').html($(this).data('approval_comment') ?? '-')
      if ($(this).data('approval_status') == '0') {
        $('#approvalStatusBox').css({
          "background-color": "#ffdcdc",
          "color": "#852b2b",
        });
      }else{
        $('#approvalStatusBox').css({
          "background-color": "#9ccc65",
          "color": "#000000",
        });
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
      // START get category education
      $.ajax({
        url: apiUrl + '/87db2096cef82b7759f23a7961a01962/'+$(this).data('education_category'),
        type: 'get',
        processData: false,
        contentType: false,
        success: function(response){
          $('#eduCategory').html('<option value='+response.Data[0].id+' selected>'+response.Data[0].description+'</option>')
          if (response.Data[0].id == 1 || response.Data[0].id == 2) {
            $("#sd-smp").removeClass('d-none');
            $('#sma').addClass('d-none');
            $('#highSchool').val('');
            $('#highSchool').attr('disabled',true);
            $('#HighSchoolEdu').html();
            $('.sarjana').addClass('d-none');
            $('#diplomaSchool').val('');
            $('#programName').val('');
            $('#eduProgramList').html('');
            $('#academicDegree').addClass('d-none');
          }else if(response.Data[0].id == 3){
            $("#sd-smp").addClass('d-none');
            $('#eduInstitution').val('');
            $('#sma').removeClass('d-none');
            $('.sarjana').addClass('d-none');
            $('#diplomaSchool').val('');
            $('#programName').val('');
            $('#eduProgramList').html('');
            $('#institutionList').html('');
            $('#academicDegree').addClass('d-none');
            // GET CITY,PROVINCE,COUNTRY
            $.ajax({
              url: apiUrl + '/df26ad9a308fe26a0d6dfce02570b7b3/'+ $('#HighSchoolEdu').val(),
              type: 'get',
              success: function(response){
                $.ajax({
                  url: apiUrl + '/f4968a236a3e8567e6997f48bbf47410/0/0/'+ response.Data[0].city_region_id,
                  type: 'get',
                  success: function(response){
                    $('#cityEdu').html('<option value='+response.Data[0].cityregionid+' selected>'+response.Data[0].cityregionname+'</option>')
                    $('#provinceEdu').html('<option value='+response.Data[0].provinceid+' selected>'+response.Data[0].provincename+'</option>')
                    $('#countryEdu').html('<option value='+response.Data[0].countryid+' selected>'+response.Data[0].countryname+'</option>')
                  }
                })
              }
            })
            // END GET CITY,PROVINCE,COUNTRY
          }else {
            $("#sd-smp").addClass('d-none');
            $('#eduInstitution').val('');
            $('#sma').addClass('d-none');
            $('#highSchool').val('');
            $('#highSchool').attr('disabled',true);
            $('#HighSchoolEdu').html();
            $('.sarjana').removeClass('d-none');
            $('#academicDegree').removeClass('d-none');
            // START GET PERSONAL EMPLOYEE
            $.ajax({
              url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/'+ $('#employeeIdentityEdu').val(),
              type: 'get',
              success: function(response){
                $('#frontTitle').val(response.Data[0].fronttitle ?? '')
                $('#EmployeeName').val(response.Data[0].name)
                $('#back-title').val(response.Data[0].backtitle ?? '')
              }
            })
            // END GET PERSONAL EMPLOYEE
          }
        }
      })
      // END get category education
      // START get document education
      $.ajax({
        url: apiUrl + '/4d445686022c1896439b81fd6fb2a6c5/'+$(this).data('id'),
        type: 'get',
        success: function(response){
          if (response.Data > 0) {
            let ijazah = response.Data.filter((item)=> item.education_id == $('#educationHistoryId').val() && item.document_type_id == 15);
            let transcript = response.Data.filter((item)=> item.education_id == $('#educationHistoryId').val() && item.document_type_id == 16);
            $('#diplomaDocNumber').val(ijazah[0].letter_number);
            $('#diplomaDocDate').val(ijazah[0].document_date.split(" ")[0]);
            $('#transcriptDocNumber').val(transcript[0].letter_number);
            $('#transcriptDocDate').val(transcript[0].document_date.split(" ")[0]); ;
            if (ijazah) {
              $('#diplomaEvidanceUrl').removeClass('d-none')
              $('#diplomaEvidanceUrl').attr('href', ijazah[0].url)
            }
            if (transcript) {
              $('#transcriptEvidanceUrl').removeClass('d-none')
              $('#transcriptEvidanceUrl').attr('href', transcript[0].url)
            }
          } else {
            console.log('ga ada data ijazah dan document transript');
          }
        }
      })
      // END GET DOCUMENT EDUCATION
      Swal.close();
      $('#button-edu').addClass('btn btn-warning');
      $('#button-edu').html('Update');
    })
    // END education modal

    // OTHER INSTITUTION
    $('#other-institution').click(function(e){
      e.preventDefault();
      let decreeId = $(this).data('id_decree');
      $('#institutionList').html('');
      Swal.fire({
        title: 'Submit your School Info',
        html:
          '<form id="schoolForm">' +
            '<input type="hidden" name="educationdegreeid" id="educationDecreeId" value="' + decreeId + '">' +
            '<div class="mb-2">' +
              '<label class="form-label">School Name</label>' +
              '<input class="form-control" type="text" name="schoolname" id="schoolName" oninput="this.value = this.value.toUpperCase()">' +
            '</div>' +
          '</form>',
        showCancelButton: true,
        confirmButtonText: 'Submit',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
          const schoolName = document.getElementById('schoolName').value;
          const educationDecreeId = document.getElementById('educationDecreeId').value;

          if (!schoolName) {
            Swal.showValidationMessage('Please fill in both fields');
          }

          return {
            name: schoolName,
            educationdegreeid: educationDecreeId // Menambahkan educationDecreeId ke dalam data yang dikirim
          };
        }
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: apiUrl + '/a9cad555a08a541fc04a4c613297a4a0', // Ganti dengan URL endpoint API yang sesuai
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(result.value),
            success: function(response) {
              Swal.fire('Success', 'Data has been submitted successfully!', 'success');
            },
            error: function(xhr, status, error) {
              Swal.fire('Error', 'There was an error submitting the data', 'error');
            }
          });
        }
      });
    });

    $('#other-study').click(function(e){
      e.preventDefault();
      $('#eduProgramList').html('');
      Swal.fire({
        title: 'Submit your Study Program Info',
        html:
          '<form id="studyForm">' +
            '<div class="mb-2">' +
              '<label class="form-label">Program Name</label>' +
              '<input class="form-control" type="text" name="programname" id="programName" oninput="this.value = this.value.toUpperCase()">' +
            '</div>' +
          '</form>',
        showCancelButton: true,
        confirmButtonText: 'Submit',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
          const programName = document.getElementById('programName').value;

          if (!programName) {
            Swal.showValidationMessage('Please fill in both fields');
          }

          return {
            programname: programName,
          };
        }
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: apiUrl + '/6031effb1090525ea3426712922b770c', // Ganti dengan URL endpoint API yang sesuai
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(result.value),
            success: function(response) {
              Swal.fire('Success', 'Data has been submitted successfully!', 'success');
            },
            error: function(xhr, status, error) {
              Swal.fire('Error', 'There was an error submitting the data', 'error');
            }
          });
        }
      });
    });

    // start post education
    $('#form-edu').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const formEducation = new FormData();
      const formEmpTitle = new FormData();
      const formNewInstitution = new FormData();
      formEducation.append('id', $('#educationHistoryId').val() ?? "");
      formEducation.append('employeeidentitynumber', $("#employeeIdentityEdu").val());
      formEducation.append('educationcategoryid', $('#eduCategory').val());
      if ($('#eduCategory').val() == 3) {
        formEducation.append('schoolid', $('#HighSchoolEdu').val() ?? "");
        $('#institutionList').attr('disabled',true)
      } else {
        formEducation.append('schoolid', $('#institutionList').val() ?? "");
        $('#HighSchoolEdu').attr('disabled',true);
      }
      formEducation.append('educationprogramid', $('#eduProgramList').val() ?? "");
      formEducation.append('finalscore', $('#finalScore').val() ?? "");
      formEducation.append('startdate', $('#startDate').val() ?? "");
      formEducation.append('enddate', $('#endDate').val() ?? "");
      formEducation.append('graduatedyear', $('#graduatedYear').val() ?? "");
      formEducation.append('_method',$('#methodEdu').val());
      formEducation.append('endpoint', $('#endpointEdu').val());
      Swal.fire({
          title: 'Please Wait !',
          html: 'Processing...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
              Swal.showLoading();
          },
      });
      if ($('#frontTitle').val() || $('#back-title').val()) {
        console.log($('#back-title').val());
        formEmpTitle.append('identitycardnumber', $("#employeeIdentityEdu").val());
        formEmpTitle.append('fronttitle', $('#frontTitle').val());
        formEmpTitle.append('backtitle', $('#back-title').val());
        formEmpTitle.append('_method','PUT');
        $.ajax({
          url: apiUrl + '/4149e0e1196050c8ea23f828ea8de038',
          type: 'POST',
          data: formEmpTitle,
          processData: false,
          contentType: false,
          async: false,
          success: function(response){
            console.log(response.message);
          },
          error: function(res){
            console.log(JSON.parse(res.responseText).message);
          }
        });
      }
      $.ajax({
          url: apiUrl + $('#endpointEdu').val(),
          type: 'POST',
          data: formEducation,
          processData: false,
          contentType: false,
          success: function(response){
              let educationId = response.id
              if (response.success || response.status == 'Success') {
                if ($('.permission-employee').val() == 1) {
                  $.ajax({
                    url: apiUrl + '/40efa6b2092e0a769d8692b400e47591',
                    type: 'POST',
                    data: {
                      id: educationId,
                      approvalcomment: "APPROVED",
                      approvalstatus: 1,
                      approveddate: new Date().toISOString().split("T")[0],
                      _method: 'PUT'
                    },
                    success: function(response){
                      if (response.success || response.status == 'Success') {
                        Swal.close();
                      } else {
                        Swal.close();
                        toastr.error(response.message);
                      }
                    },
                  })
                }
                toastr.success(response.message);

                // start ijazah upload
                if ($("#diplomaEvidanceDocument")[0].files.length > 0) {
                  const diplomaDocs = new FormData()
                  diplomaDocs.append('detailname', 'IJAZAH-'+$("#employeeIdentityEdu").val()+'-'+$('#employeeName').val())
                  diplomaDocs.append('identitynumber',$("#employeeIdentityEdu").val())
                  diplomaDocs.append('documentcategoryid', 4)
                  diplomaDocs.append('documenttypeid', 15)
                  diplomaDocs.append('letternumber',$('#diplomaDocNumber').val())
                  diplomaDocs.append('documentdate', $('#diplomaDocDate').val() ?? "")
                  if ($("#diplomaEvidanceDocument")[0].files.length > 0) {
                    diplomaDocs.append('url', ($("#diplomaEvidanceDocument")[0].files[0]));
                  }
                  $.ajax({
                    url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
                    type: 'POST',
                    data: diplomaDocs,
                    processData: false,
                    contentType: false,
                    success: function(response){
                      if (response.success || response.status == 'Success') {
                        let documentId = response.id
                        const formMappingDoc2 = new FormData()
                        formMappingDoc2.append('educationid', educationId)
                        formMappingDoc2.append('documentid', documentId)
                        $.ajax({
                          url: apiUrl + '/26618ee2388a4805474c40963ded90d7',
                          type: 'POST',
                          data: formMappingDoc2,
                          processData: false,
                          contentType: false,
                          success: function(response){
                            if (response.success || response.status == 'Success') {
                              Swal.close();
                            } else {
                              Swal.close();
                              toastr.error(response.message);
                            }
                          },
                          error: function(res){
                            Swal.close();
                            toastr.error(JSON.parse(res.responseText).message);
                          }
                        })
                      } else {
                        Swal.close();
                        toastr.error(response.message);
                      }
                    },
                    error: function(res){
                      Swal.close();
                      toastr.error(JSON.parse(res.responseText).message);
                    }
                  })
                }
                // end izajah upload
                // Start Transcript Nilai
                if ($("#transcriptEvidanceDocument")[0].files.length > 0) {
                  const transcriptDocs = new FormData()
                  transcriptDocs.append('detailname', 'TRANSKRIP NILAI-'+$("#employeeIdentityEdu").val()+'-'+$('#employeeName').val())
                  transcriptDocs.append('identitynumber',$("#employeeIdentityEdu").val())
                  transcriptDocs.append('documentcategoryid', 1)
                  transcriptDocs.append('documenttypeid', 16)
                  transcriptDocs.append('letternumber',$('#transcriptDocNumber').val())
                  transcriptDocs.append('documentdate', $('#transcriptDocDate').val() ?? "")
                  if ($("#transcriptEvidanceDocument")[0].files.length > 0) {
                    transcriptDocs.append('url', ($("#transcriptEvidanceDocument")[0].files[0]));
                  }
                  $.ajax({
                    url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
                    type: 'POST',
                    data: transcriptDocs,
                    processData: false,
                    contentType: false,
                    success: function(response){
                      if (response.success || response.status == 'Success') {
                        let documentId = response.id
                        const formMappingDoc3 = new FormData()
                        formMappingDoc3.append('educationid', educationId)
                        formMappingDoc3.append('documentid', documentId)
                        $.ajax({
                          url: apiUrl + '/26618ee2388a4805474c40963ded90d7',
                          type: 'POST',
                          data: formMappingDoc3,
                          processData: false,
                          contentType: false,
                          success: function(response){
                            if (response.success || response.status == 'Success') {
                              Swal.close();
                            } else {
                              Swal.close();
                              toastr.error(response.message);
                            }
                          },
                          error: function(res){
                            Swal.close();
                            toastr.error(JSON.parse(res.responseText).message);
                          }
                        })
                      } else {
                        Swal.close();
                        toastr.error(response.message);
                      }
                    },
                    error: function(res){
                      Swal.close();
                      toastr.error(JSON.parse(res.responseText).message);
                    }
                  })
                }
                Swal.close();
                location.reload();
              } else {
                Swal.close();
                toastr.error(response.message);
              }
            },
            error: function(res) {
              Swal.close();
              let focus = true;
              toastr.error((JSON.parse(res.responseText).message));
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
    // end post education
    // END EDUCATION SECTION

    // START BANK SECTION

    // get bank
    $('#bankList').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#modalBank',
      url: apiUrl + '/4f3a695ae6b42be415e9ffea41fa59a0',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.bankid,
              text: item.bankname,
          }
      })
    }));

    // START BANK MODAL
      $('.add-bank').click(function(){
        $('#title-bank').html('Add Bank Account');
        $('#endpointAccountBank').val('/4b5d69e584f72e529157af82ab9a94d8');
        $('#methodAccountBank').val('post');
        $('#employeeIdentityBank').val($(this).data('id'));
        $('#permissionBank').val($(this).data('permission'));
        $('#bankList').html('');
        $('#accountName').val('');
        $('#accountNumber').val('');
        $('#mainPriority').val('');
        $('#DocumentNumber').val('');
        $('#DocumentDate').val('');
        $('#DocumentFile').val('');
        Swal.fire({
          title: 'Please Wait !',
          html: 'Processing...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
              Swal.showLoading();
          },
        });
        // START GET PERSONAL EMPLOYEE
        $.ajax({
          url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/'+ $('#employeeIdentityBank').val(),
          type: 'get',
          success: function(response){
            Swal.close();
            $('#employeeNameBank').val(response.Data[0].name)
          }
        });
        // END GET PERSONAL EMPLOYEE
        $('#AccountEvidanceUrl').removeAttr('href')
        $('#AccountEvidanceUrl').addClass('d-none')
        $('#btn-bank').html('Submit')
        $('#btn-bank').addClass('btn-primary')
      });

    $('.edit-bank').click(function(){
      $('#title-bank').html('Edit Bank Account');
      $('#endpointAccountBank').val('/6cc0216c8141944f8ed53de8d2518918');
      $('#methodAccountBank').val('put');
      $('#employee_bank_id').val($(this).data('employee_bank_id'));
      $('#bankDocumentId').val($(this).data('document_id'));
      $('#employeeIdentityBank').val($(this).data('id'));
      $('#bankList').html('<option value='+$(this).data('bank_id')+' selected>'+$(this).data('bank_name')+'</option>');
      $('#accountName').val($(this).data('account_name'));
      $('#accountNumber').val($(this).data('account_number'));
      $('#mainPriority').val($(this).data('main_priority_status'));
      $('#permissionBank').val($(this).data('permission'));
      Swal.fire({
        title: 'Please Wait !',
        html: 'Processing...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
      });
        // START GET DOCUMENT BANK
        if ($('#bankDocumentId').val() !== '') {
          $.ajax({
            url: apiUrl + '/a29cb7a07bc9874c442f05ca1e620142/'+$('#employeeIdentityBank').val()+'/8',
            type: 'get',
            success: function(response){
              Swal.close();
              let docFileBank = response.Data.filter((item)=> item.document_id == $('#bankDocumentId').val() && item.document_type_id == 8);
              $('#DocumentNumber').val(docFileBank[0].letter_number);
              $('#DocumentDate').val(docFileBank[0].document_date.split(" ")[0]);
              if (docFileBank) {
                $('#AccountEvidanceUrl').removeClass('d-none');
                $('#AccountEvidanceUrl').attr('href', docFileBank[0].url);
              }
            }
          })
        }else{
          $('#DocumentNumber').val('');
          $('#DocumentDate').val('');
          $('#AccountEvidanceUrl').addClass('d-none');
        }
        // START GET PERSONAL EMPLOYEE
        $.ajax({
          url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/'+ $('#employeeIdentityBank').val(),
          type: 'get',
          success: function(response){
            Swal.close();
            $('#employeeNameBank').val(response.Data[0].name)
          }
        })
        // END GET PERSONAL EMPLOYEE
        // END GET DOCUMENT BANK
      $('#btn-bank').html('Update');
      $('#btn-bank').addClass('btn-warning');
    })
    // END BANK MODAL

    // START POST BANK
    $('#form-bank').submit(function(event){
      event.preventDefault();
      const form = $(this);
      if ($("#DocumentFile")[0].files.length > 0) {
        console.log('pengguna upload dengan document');
        const formBankDoc = new FormData();
        formBankDoc.append('letternumber',$('#DocumentNumber').val() ?? "");
        formBankDoc.append('documentdate',$('#DocumentDate').val() ?? "");
        formBankDoc.append('documentcategoryid', 1);
        formBankDoc.append('documenttypeid', 8);
        formBankDoc.append('detailname','BUKU TABUNGAN-'+$('#employeeIdentityBank').val()+'-'+$('#employeeNameBank').val());
        formBankDoc.append('identitynumber', $('#employeeIdentityBank').val());
        formBankDoc.append('_method', 'post');
        if ($("#DocumentFile")[0].files.length > 0) {
          formBankDoc.append('url', ($("#DocumentFile")[0].files[0]));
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
        // POST DOCUMENTS
        $.ajax({
          url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
          type: 'POST',
          data: formBankDoc,
          processData: false,
          contentType: false,
          success: function(response){
            if (response.success || response.status == 'Success') {
              resDocId = response.id;
              const personalDocument = new FormData();
              personalDocument.append('employeeidentitynumber', $('#employeeIdentityBank').val());
              personalDocument.append('documentid', resDocId);
              $.ajax({
                url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                type: 'post',
                data: personalDocument,
                processData: false,
                contentType: false,
                success: function(response){
                  if (response.success || response.status == 'Success') {
                    const formBankWithDoc = new FormData();
                    formBankWithDoc.append('employeeidentitynumber', $('#employeeIdentityBank').val());
                    formBankWithDoc.append('id', $('#employee_bank_id').val() ?? "");
                    formBankWithDoc.append('bankid', $('#bankList').val());
                    formBankWithDoc.append('accountnumber', $('#accountNumber').val() ?? "");
                    formBankWithDoc.append('accountname', $('#accountName').val() ?? "");
                    formBankWithDoc.append('activestatus', 1);
                    if ($('#methodAccountBank').val() == 'post') {
                      formBankWithDoc.append('documentid', response.id);
                    } else {
                      formBankWithDoc.append('personaldocumentid', response.id);
                    }
                    formBankWithDoc.append('mainprioritystatus', $('#mainPriority').val() ?? "");
                    formBankWithDoc.append('_method',$('#methodAccountBank').val());
                    formBankWithDoc.append('endpoint', $('#endpointAccountBank').val());
                    $.ajax({
                      url: apiUrl + $('#endpointAccountBank').val(),
                      type: 'post',
                      data: formBankWithDoc,
                      processData: false,
                      contentType: false,
                      success: function(response){
                        let resBankWDocId = response.id;
                        console.log(resBankWDocId);
                        if ($('#permissionBank').val() == 1) {
                          $.ajax({
                            url: apiUrl + '/4f6a147213ad8e3368c9f049ca8bc024',
                            type: 'POST',
                            async: false,
                            data: {
                              id: resBankWDocId,
                              approvalcomment: "APPROVED",
                              approvalstatus: 1,
                              approveddate: new Date().toISOString().split("T")[0],
                              _method: 'PUT'
                            },
                            success: function(response){
                              if (response.success || response.status == 'Success') {
                                Swal.close();
                              } else {
                                Swal.close();
                                toastr.error(response.message);
                              }
                            },
                          })
                        }
                        if(response.success || response.status == 'Success'){
                          if ($('#methodAccountBank').val() == 'post') {
                            Swal.fire({
                              position: "center",
                              icon: "success",
                              title: "Bank Account successfully saved",
                              showConfirmButton: false,
                              timer: 1500
                            });
                          }else{
                            Swal.fire({
                              position: "center",
                              icon: "warning",
                              title: "Bank Account successfully Updated",
                              showConfirmButton: false,
                              timer: 1500
                            });
                          }
                          location.reload();
                        }
                      },
                      error: function(res){
                        Swal.fire({
                          position: "center",
                          icon: "error",
                          title: "Bank Account failed saved",
                          showConfirmButton: false,
                          timer: 1500
                        });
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
                        Swal.close();
                      }
                    });
                  }else{
                    Swal.close();
                    toastr.error(response.message);
                  }
                },
                error: function(res){
                  Swal.close();
                  toastr.error(JSON.parse(res.responseText).message);
                }
              });

            } else {
              Swal.close();
              toastr.error(response.message);
            }
          },
          error: function(res){
            Swal.close();
            toastr.error(JSON.parse(res.responseText).message);
          }
        })
      }else{
        console.log('pengguna tidak upload document');
        const formBank = new FormData();
        formBank.append('employeeidentitynumber', $('#employeeIdentityBank').val());
        formBank.append('id', $('#employee_bank_id').val() ?? "");
        formBank.append('bankid', $('#bankList').val());
        formBank.append('accountnumber', $('#accountNumber').val() ?? "");
        formBank.append('accountname', $('#accountName').val() ?? "");
        formBank.append('activestatus', 1);
        formBank.append('documentid', "");
        formBank.append('mainprioritystatus', $('#mainPriority').val() ?? "");
        formBank.append('_method',$('#methodAccountBank').val());
        formBank.append('endpoint', $('#endpointAccountBank').val());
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
          url: apiUrl + $('#endpointAccountBank').val(),
          type: 'POST',
          data: formBank,
          processData: false,
          contentType: false,
          success: function(response){
            // auto approve bank account if user is admin
            if ($('#permissionBank').val() == 1) {
              $.ajax({
                url: apiUrl + '/4f6a147213ad8e3368c9f049ca8bc024',
                type: 'POST',
                data: {
                  id: $('#employee_bank_id').val(),
                  approvalcomment: "APPROVED",
                  approvalstatus: 1,
                  approveddate: new Date().toISOString().split("T")[0],
                  _method: 'PUT'
                },
                success: function(response){
                  if (response.success || response.status == 'Success') {
                    Swal.close();
                  } else {
                    Swal.close();
                    toastr.error(response.message);
                  }
                },
              })
            }
            if (response.success || response.status == 'Success') {
              if ($('#methodAccountBank').val() == 'post') {
                Swal.fire({
                  position: "center",
                  icon: "success",
                  title: "Bank Account successfully saved",
                  showConfirmButton: false,
                  timer: 1500
                });
              }else{
                Swal.fire({
                  position: "center",
                  icon: "warning",
                  title: "Bank Account successfully Updated",
                  showConfirmButton: false,
                  timer: 1500
                });
              }
              location.reload();
            } else {
              Swal.fire({
                position: "center",
                icon: "error",
                title: "Bank Account failed saved",
                showConfirmButton: false,
                timer: 1500
              });
              toastr.error(response.message);
            }
          },
          error: function(res){
            Swal.fire({
              position: "center",
              icon: "error",
              title: "Bank Account failed saved",
              showConfirmButton: false,
              timer: 1500
            });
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
        })
      }
    });
    // END BANK SECTION

    // START FAMILY SECTION
    $('#familyStatus').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#familyModal',
      url: apiUrl + '/2e1975e6ba12b258c7710296120ac20c',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.relations,
          }
        })
    }));

    $('#fieldOfWork').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#familyModal',
      url: apiUrl + '/d71df24d732f13050f0b2b3fab395786',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
        })
    }));

    $('#fieldOfWork').change(function(){
      if ($(this).val() == 1) {
        $('#civilServant').removeClass('d-none');
      } else {
        $('#civilServant').addClass('d-none');
      }
    });

    $('#genderFamilyMember').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#familyModal',
      url: apiUrl + '/4dca921574decc447fe18547a9121db7',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.name,
          }
        })
    }));

    $('#livingStatusFamilyMember').change(function(){
      if ($(this).val() == 0) {
        $('#deathDate').removeClass('d-none');
      } else {
        $('#deathDate').addClass('d-none');
      }
    });

    $('.add-family').click(function(){
      $('#employeeIdentityFamily').val($(this).data('id'));
      // START GET PERSONAL EMPLOYEE
      $.ajax({
        url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b/'+ $('#employeeIdentityFamily').val(),
        type: 'get',
        success: function(response){
          $('#employeeNameFamily').val(response.Data[0].name);
          $('#identity-card-number').val(response.Data[0].employee_identity_number);
        }
      })

      // END GET PERSONAL EMPLOYEE
      if ($(this).data('family_card') == 0) {
        Swal.fire({
          title: "Attention",
          text: "To add Family Members, please upload your family card first",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#aaa",
          confirmButtonText: "OK"
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: apiUrl + '/profile',
              type: 'get',
              success: function(response){
                roleName = response.data.role_names.filter((item)=> item == 'Admin OKH');
                if (roleName == 'Admin OKH') {
                  console.log('admin');
                  $('#familyCardModal').modal('show');
                } else {
                  console.log('bkn admin');
                  location.href = baseUrl + '/manage-dokumen-pribadi';
                }
              }
            })
          }
        });
      }else{
        $('#familyModal').modal('show');
        $('#title-family').html('Add Family Member');
        $('#btn-family').html('Submit');
        $('#btn-family').addClass('btn-primary');
        $('#famiyStatus').html('');
        $('#identityCardFamilyMember').val('');
        $('#nameFamilyMember').val('');
        $('#birthPlaceFamilyMember').val('');
        $('#birthDateFamilyMember').val('');
        $('#genderFamilyMember').html('');
        $('#livingStatusFamilyMember').val('');
        $('#deathDate').addClass('d-none');
        $('#methodFamily').val('post');
        $('#endpointFamily').val('/af2f922d3f5a3f28203c073cd1418552');
      }
    });

    $('.edit-family').click(function(){
      $('#title-family').html('Edit Family Member');
      $('#methodFamily').val('put');
      $('#endpointFamily').val('/7d6516d99d6027c594b7aa54c1eac3a3');
      $('#idFamilyMember').val($(this).data('family_id'));
      $('#employeeIdentityFamily').val($(this).data('id_employee_family'));
      $('#familyStatus').html('<option value='+$(this).data('family_relation_id')+' selected>'+$(this).data('relations')+'</option>');
      $('#identityCardFamilyMember').val($(this).data('identity_number') ?? "");
      $('#nameFamilyMember').val($(this).data('fullname_family'));
      $('#birthPlaceFamilyMember').val($(this).data('birth_place'));
      $('#birthDateFamilyMember').val($(this).data('birth_date'));
      $('#genderFamilyMember').html('<option value='+$(this).data('gender_id')+' selected>'+$(this).data('gender')+'</option>');
      $('#livingStatusFamilyMember').val($(this).data('living_status'));
      if ($(this).data('job_type_id') == 2) {
        $('#workFamilyMember').val(2);
        $('#workDetail').removeClass('d-none');
        $('#fieldOfWork').html('<option value='+$(this).data('job_type_id')+' selected>'+$(this).data('job_type_name')+'</option>');
      }
      if ($('#livingStatusFamilyMember').val() === '0') {
        $('#deathDate').removeClass('d-none');
        $('#deathDateFamilyMember').val($(this).data('death_date'));
      } else {
        $('#deathDate').addClass('d-none');
        $('#deathDateFamilyMember').val('');
      }
      $('#btn-family').html('Update');
      $('#btn-family').addClass('btn-warning');
    })

    // START POST FAMILY CARD
    $('#form-family-card').submit(function(event){
      event.preventDefault();
      const form = $(this);
      const familyCardDocs = new FormData();
      familyCardDocs.append('detailname', 'KARTU KELUARGA-'+$('#identity-card-number').val()+'-'+$('#employeeNameFamily').val());
      familyCardDocs.append('identitynumber', $('#identity-card-number').val());
      familyCardDocs.append('documentcategoryid', 1);
      familyCardDocs.append('documenttypeid', 7);
      familyCardDocs.append('letternumber',$('#DocNumFamilyCard').val() ?? "");
      familyCardDocs.append('documentdate', $('#DocDateFamilyCard').val() ?? "");
      if ($("#DocUrlFamilyCard")[0].files.length > 0) {
        familyCardDocs.append('url', ($("#DocUrlFamilyCard")[0].files[0]));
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
      $.ajax({
        url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
        type: 'POST',
        data: familyCardDocs,
        processData: false,
        contentType: false,
        success: function(response){
          if (response.success || response.status == 'Success') {
            const formMappingDoc5 = new FormData()
            formMappingDoc5.append('documentid', response.id)
            formMappingDoc5.append('employeeidentitynumber', $('#identity-card-number').val())
            $.ajax({
              url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
              type: 'POST',
              data: formMappingDoc5,
              processData: false,
              contentType: false,
              success: function(response){
                if (response.success || response.status == 'Success') {
                  Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Family Card successfully saved",
                    showConfirmButton: false,
                    timer: 1500
                  });
                  Swal.close();
                  location.reload();
                } else {
                  Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "Family Card failed saved",
                    showConfirmButton: false,
                    timer: 1500
                  });
                  Swal.close();
                  toastr.error(response.message);
                }
              },
              error: function(res){
                Swal.close();
                toastr.error(JSON.parse(res.responseText).message);
              }
            })
          } else {
            Swal.close();
            toastr.error(response.message);
          }
        },
        error: function(res){
          Swal.fire({
            position: "center",
            icon: "error",
            title: "Family Card failed saved",
            showConfirmButton: false,
            timer: 1500
          });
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

    })
    // END POST FAMILY CARD

    // POST FAMILY
    $('#form-family-data').submit(function(e) {
        e.preventDefault();
        var formDataFamily = new FormData();
        formDataFamily.append('employeeidentitynumber', $('#employeeIdentityFamily').val());
        formDataFamily.append('familyrelationshipid', $('#familyStatus').val());
        formDataFamily.append('identitynumber', $('#identityCardFamilyMember').val());
        formDataFamily.append('fullname', $('#nameFamilyMember').val());
        formDataFamily.append('gender', $('#genderFamilyMember').val());
        formDataFamily.append('birthplace', $('#birthPlaceFamilyMember').val());
        formDataFamily.append('birthdate', $('#birthDateFamilyMember').val());
        formDataFamily.append('job_type_id', $('#fieldOfWork').val() ?? "");
        formDataFamily.append('institution', $('#civilServentAgency').val() ?? "");
        formDataFamily.append('livingstatus', $('#livingStatusFamilyMember').val());
        formDataFamily.append('deathdate', $('#deathDateFamilyMember').val() ?? "");
        formDataFamily.append('_method', $('#methodFamily').val());
        formDataFamily.append('endpoint', $('#endpointFamily').val());
        formDataFamily.append('id', $('#idFamilyMember').val() ?? "");
        if ($('#methodFamily').val() === 'put') {
          formDataFamily.append('activestatus', 1);
          formDataFamily.append('approved_date', '');
          formDataFamily.append('approved_status', '');
          formDataFamily.append('approved_comment', '');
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
        // Make AJAX request
        $.ajax({
            url: apiUrl + $('#endpointFamily').val(),
            type: 'POST',
            data: formDataFamily,
            async: true,
            cache: false,
            contentType: false,
            processData: false,
            success: function(response) {
              Swal.close();
              if ($('#methodFamily').val() === 'post') {
                Swal.fire({
                  position: "center",
                  icon: "success",
                  title: "Family Member successfully added",
                  showConfirmButton: false,
                  timer: 1500
                });
              } else {
                Swal.fire({
                  position: "center",
                  icon: "success",
                  title: "Family Member successfully updated",
                  showConfirmButton: false,
                  timer: 1500
                });
              }
              $('#familyModal').modal('hide');
              location.reload();
            },
            error: function(res) {
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "error",
                title: "Family Member failed added",
                showConfirmButton: false,
                timer: 1500
              });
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
    // END POST FAMILY

    // FAMILY WORK DETAIL
    $('#workFamilyMember').change(function(){
      if ($(this).val() == 2) {
        $('#workDetail').removeClass('d-none');
      } else {
        $('#workDetail').addClass('d-none');
      }
    });

    // DISABLED BUTTON MARITAL

    if ($('#identityCardNumber').val()) {
      $.ajax({
        url: apiUrl + '/9a01bca1e20f48f736f8238943518334/' + $('#identityCardNumber').val(),
        type: 'get',
        success: function(response){
          const filteredData = response.Data.filter(item => item.family_relationship_id == 1 || item.family_relationship_id == 2);
          if (filteredData[0]) {
            $.ajax({
              url: apiUrl + '/ce615625f27ad8a56a45037ab2364141/' + filteredData[0].identify_number,
              type: 'get',
              success: function(res){
                if (res.Data.length > 0) {
                  $('#add-martial').addClass('disabled');
                } else {
                  $('#add-martial').removeClass('disabled');
                }
              }
            });
          }
        }
      });
    }
    // DISABLED BUTTON MARITAL

    // MARITAL STATUS SECTION
    $('#marriageStatusId').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#martialModal',
      url: apiUrl + '/d2544b6ed728ba61d3123ebc5d750f2c',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.id,
            text: item.marriage_status,
        }
      })
    }));

    $('#marriageStatusId').change(function(){
      if ($(this).val() == 2) {
        $('#spounse-name').removeClass('d-none');
      } else {
        $('#spounse-name').addClass('d-none');
      }
    });

    $('#spounceNameMaritals').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: '#martialModal',
      url: apiUrl + '/9a01bca1e20f48f736f8238943518334/' + $('#identityCardNumber').val(),
      callback: (response) => response.Data
      .filter(item => item.family_relationship_id == 1 || item.family_relationship_id == 2)
      .map(function(item) {
        return {
          id: item.employee_family_id,
          text: item.fullname_family,
        }
      })
    }));
    // END MARITAL STATUS SECTION

    // START MODAL MARTIAL STATUS
    $('#add-martial').click(function(){
      $('#title-martial').html('Add Marital Status');
      $('#endpointMarital').val('/07b76789df792ac0482a326cba6a12c1');
      $('#methodMarital').val('POST');
      $('#button-martial').addClass('btn-primary');
      $('#button-martial').html('Submit');
      $('#marriageStatusId').html('');
      $('#active-status').addClass('d-none');
      $('#employeeIdentityMarital').val($(this).data('id'));
      $('#spounceNameMaritals').html('');
      $('#maritalStatusTime').val('');
      $('#documentMarriageNumber').val('');
      $('#documentMarriageDate').val('');
      $('#documentMarriageFile').val('');
    });
    // END MODAL MARTIAL STATUS

    $('.edit-martial').click(function(){
      $('#title-martial').html('Edit Marital Status');
      $('#endpointMarital').val('/330ffadfc43099e8d0081691061528aa');
      $('#methodMarital').val('PUT');
      $('#button-martial').addClass('btn-warning');
      $('#button-martial').html('Update');
      $('#employeeIdentityMarital').val($(this).data('id'));
      $('#active-status').removeClass('d-none');
      loading();
      $.ajax({
        url: apiUrl + '/ce615625f27ad8a56a45037ab2364141/'+ $('#employeeIdentityMarital').val(),
        type: 'GET',
        success: function(response){
          var maritalStatus = response.Data[0].marital_status;
          var familyId = response.Data[0].family_id;
          var maritalStatusDate = response.Data[0].marital_status_time.split(" ")[0];
          $('#maritalStatusTime').val(maritalStatusDate);
          $('#employeeMaritalId').val(response.Data[0].employee_marital_id);
          // GET MARRIAGE STATUS
          $.ajax({
            url: apiUrl + '/d2544b6ed728ba61d3123ebc5d750f2c',
            type: 'GET',
            success: function(response){
              var marriageStatus = response.Data.filter((item)=> item.marriage_status === maritalStatus);
              $('#marriageStatusId').html('<option value='+marriageStatus[0].id+' selected>'+marriageStatus[0].marriage_status+'</option>');
              $('#spounse-name').removeClass('d-none');
              // GET SPOUNSE NAME
              $.ajax({
                url: apiUrl + '/9a01bca1e20f48f736f8238943518334/'+ $('#employeeIdentityMarital').val(),
                type: 'GET',
                success: function(response){
                  Swal.close();
                  $('#martialModal').modal('show');
                  var familyName = response.Data.filter((item) => item.employee_family_id === familyId);
                  $('#spounceNameMaritals').html('<option value='+familyName[0].employee_family_id+' selected>'+familyName[0].fullname_family+'</option>');
                }
              })
            }
          })
        }
      })
    });
    // END MODAL MARTIAL STATUS

    // START POST MARITAL STATUS
    $('#form-martial-data').submit(function(e){
      e.preventDefault();
      var formMaritalData = new FormData();
      formMaritalData.append('id', $('#employeeMaritalId').val() ?? "");
      formMaritalData.append('employeeidentitynumber', $('#employeeIdentityMarital').val());
      formMaritalData.append('familyid', $('#spounceNameMaritals').val());
      formMaritalData.append('maritalstatus', $('#marriageStatusId').val());
      formMaritalData.append('maritalstatustime', $('#maritalStatusTime').val());
      formMaritalData.append('activestatus', $('#activeStatusMarital').val());
      formMaritalData.append('_method', $('#methodMarital').val());
      formMaritalData.append('endpoint', $('#endpointMarital').val());
      loading();
      $.ajax({
          url: apiUrl + $('#endpointMarital').val(),
          type: 'POST',
          data: formMaritalData,
          async: true,
          cache: false,
          contentType: false,
          processData: false,
          success: function(response) {
            $('#martialModal').modal('hide');
            if ($('#methodMarital').val() === 'POST') {
              Swal.close();
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Marital successfully added",
                showConfirmButton: false,
                timer: 1500
              });
            } else {
              Swal.fire({
                position: "center",
                icon: "success",
                title: "Marital successfully updated",
                showConfirmButton: false,
                timer: 1500
              });
            }
            location.reload();
          },
          error: function(res) {
            Swal.close();
            Swal.fire({
              position: "center",
              icon: "error",
              title: "Marital failed added",
              showConfirmButton: false,
              timer: 1500
            });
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
    // END POST MARITAL STATUS
    // END FAMILY SECTION

    // BTN FINISH
    $('#finishBtn').click(function(){
      Swal.fire({
        title: "Employee Data successfully saved",
        text: "Do you want to update employee Status?",
        icon: "success",
        showDenyButton: true,
        showCancelButton: false,
        confirmButtonText: "Yes",
        denyButtonText: `No`
      }).then((result) => {
        if (result.isConfirmed) {
          location.href = baseUrl + '/status-pegawai/kelola-status/detail-status-pegawai/'+$('#employee-identity').val();
        } else if (result.isDenied) {
          location.href = baseUrl + '/data-pegawai';
        }
      });
    })
    // BTN FINISH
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
      <a href="javascript:void(0);">{{ lang('Employee Data') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('employee-data.data-pegawai') }}">{{ lang('Manage Employee Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Edit').' - '. $data->name }}</li>
  </ol>
</nav>
<!-- Checkout Wizard -->
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.employees.step', ['id' => 'employee-data', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'Employee Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.step', ['id' => 'employee-contact', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Contact'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.step', ['id' => 'employee-education', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Education'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.step', ['id' => 'employee-bank', 'no' => '4', 'icon' => '<i class="fa-solid fa-4"></i>','title' => 'Bank Account'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.step', ['id' => 'employee-family', 'no' => '5', 'icon' => '<i class="fa-solid fa-5"></i>','title' => 'Family'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
      <!-- employee -->
      <input type="hidden" class="permission-employee" value="{{ hasPermission('old-admin-sdm') ? '1' : '0' }}">
      <input type="hidden" id="employee-identity" value="{{ $data->employee_identity_number }}">
      <div id="employee-data" class="content">
        @include('content.employees.steps.employee-data')
      </div>

      <!-- contact & Address -->
      <div id="employee-contact" class="content">
        @include('content.employees.steps.employee-contact')
      </div>

      <!-- education -->
      <div id="employee-education" class="content">
        @include('content.employees.steps.employee-education')
      </div>

      <!-- bank -->
      <div id="employee-bank" class="content">
        @include('content.employees.steps.employee-bank')
      </div>

      <div id="employee-family" class="content">
        @include('content.employees.steps.employee-family')
      </div>
  </div>
</div>
<!--/ Checkout Wizard -->

@endsection
