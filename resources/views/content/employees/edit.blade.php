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
@include('content.employees.scripts.script')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
      title: 'Please Wait !',
      html: 'Processing...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: () => {
          Swal.showLoading();
      },
    });
    // EMPLOYEE NATIONALITY
    $.ajax({
      url: apiUrl + '/6a26431bf91938ba604b384480f623d1/{{ $data->employee_identity_number }}',
      type: 'GET',
      success: function(response){
        response.Data.forEach(function(item) {
            $('#nationality').html('<option value='+item.nationality_id+' selected>'+item.nationality_name+'<option>');
        });
      },
      error: function(res){
        Swal.close();
        toastr.error(JSON.parse(res.responseText).message);
      }
    })

    // BPJS
    $.ajax({
      url: apiUrl + '/20764598aa9148dd2e81dff88ab7e247/{{ $data->employee_identity_number }}',
      type: 'GET',
      success: function(response){
        Swal.close();
        let kesehatan = response.Data.filter((item)=> item.document_id && item.document_type_id == 14);
        let ketenagakerjaan = response.Data.filter((item)=> item.document_id && item.document_type_id == 34);
        let ktp = response.Data.filter((item)=> item.document_id && item.document_type_id == 11);
        let npwp = response.Data.filter((item)=> item.document_id && item.document_type_id == 13);
        console.log(response);
        // KTP
        $('#idCardNumber').val(ktp[0] ? ktp[0].employee_identity_number : '');
        $('#documentDateIdCard').val(ktp[0] ? ktp[0].document_date.split(" ")[0] : '');
        if (ktp[0].url) {
          $('.btn-id-card').removeClass('d-none');
          $('.btn-id-card').attr('href', ktp[0].url);
        }
        // NPWP
        $('#taxCardNumber').val(npwp[0] ? npwp[0].letter_number : '');
        $('#documentDateTaxCard').val(npwp[0] ? npwp[0].document_date.split(" ")[0] : '');
        if (npwp[0] ? npwp[0].url : '') {
          $('.btn-tax-card').removeClass('d-none');
          $('.btn-tax-card').attr('href', npwp[0].url);
        }
        // BPJS
        $('#healthInsuranceNumber').val(kesehatan[0] ? kesehatan[0].letter_number : '');
        $('#docHealthInsurance').val(kesehatan[0] ? kesehatan[0].document_date.split(" ")[0] : '');
        if (kesehatan[0] ? kesehatan[0].url : '') {
          $('#healthInsuranceFile').removeClass('d-none');
          $('#healthInsuranceFile').attr('href', kesehatan[0].url);
        }
        // BPJS KETENAGAKERJAAN
        $('#employmentInsuranceNumber').val(ketenagakerjaan[0] ? kesehatan[0].letter_number : '');
        $('#documentDateBpjsK').val(ketenagakerjaan[0] ? kesehatan[0].document_date.split(" ")[0] : '');
        if (ketenagakerjaan[0] ? kesehatan[0].url : '') {
          $('#bpjsKfile').removeClass('d-none');
          $('#bpjsKfile').attr('href', ketenagakerjaan[0].url);
        }
      },
      error: function(res){
        Swal.close();
        toastr.error(JSON.parse(res.responseText).message);
      }
    })
  });

  $('document').ready(function(){

    $('#update-form-personal-data').submit(function(event){
      event.preventDefault();
      const form = $(this);
      var formUpdatePersonalData = new FormData();
      if ($("#imageUpload")[0].files.length > 0) {
        formUpdatePersonalData.append('photourl', ($("#imageUpload")[0].files[0]));
      }
      formUpdatePersonalData.append('identifynumber', $("#identifyNumber").val() ?? "");
      formUpdatePersonalData.append('identitycardnumber', $("#identityCardNumber").val() ?? "");
      formUpdatePersonalData.append('name', $('#fullName').val() ?? "");
      formUpdatePersonalData.append('birthplace', $('#birthPlace').val() ?? "");
      formUpdatePersonalData.append('birthdate', $('#birthDate').val() ?? "");
      formUpdatePersonalData.append('bloodtype', $('#bloodType').val() ?? "");
      formUpdatePersonalData.append('rhesustype', $('#rhesusType').val() ?? "");
      formUpdatePersonalData.append('gender', $('#gender').val() ?? "");
      formUpdatePersonalData.append('religion', $('#religion').val() ?? "");
      formUpdatePersonalData.append('height', $('#height').val() ?? "");
      formUpdatePersonalData.append('weight', $('#weight').val() ?? "");
      formUpdatePersonalData.append('healthinsurancenumber', $('#healthInsuranceNumber').val() ?? "");
      formUpdatePersonalData.append('employmentinsurancenumber', $('#employmentInsuranceNumber').val() ?? "");
      formUpdatePersonalData.append('workstartdate', $('#workStartDate').val() ?? "");
      formUpdatePersonalData.append('activestatus', $('#activeStatus').val() ?? "");
      formUpdatePersonalData.append('_method', $('#personalUpdateMethod').val());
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
        url: apiUrl + '/edada5bb23f313fff2ef6e908ccf8061',
        type: 'POST',
        data: formUpdatePersonalData,
        processData: false,
        contentType: false,
        success: function(response){
          if (response.success || response.status == 'Success') {
            toastr.success(response.message);
            // START UPDATE NATIONALITY
            if ($('#nationality').val()) {
              $.each($('#nationality').val(), function(key, item){
                let formNationality = new FormData()
                formNationality.append('nationalityid', parseInt(item))
                formNationality.append('activestatus', 1)
                formNationality.append('employeeidentitynumber', $("#identityCardNumber").val())
                $.ajax({
                  url: apiUrl + '/cfddad1709e4bb0b4c8d07128d99520f',
                  type: 'POST',
                  data: formNationality,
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
              });
            }
            // END ADD NATIONALITY

            // START BPJS KESEHATAN
            if ($("#BpjsKesehatanFile")[0].files.length > 0) {
              const formBpjsKesehatan = new FormData()
              formBpjsKesehatan.append('detailname', 'BPJS-'+response.identity_card_number+'-'+$('#fullName').val())
              formBpjsKesehatan.append('identitynumber',response.identity_card_number)
              formBpjsKesehatan.append('documentcategoryid', 1)
              formBpjsKesehatan.append('documenttypeid', 14)
              formBpjsKesehatan.append('letternumber',$('#healthInsuranceNumber').val())
              formBpjsKesehatan.append('documentdate', $('#documentDateBpjs').val() ?? "")
              if ($("#BpjsKesehatanFile")[0].files.length > 0) {
                formBpjsKesehatan.append('url', ($("#BpjsKesehatanFile")[0].files[0]));
              }
              $.ajax({
                url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
                type: 'POST',
                data: formBpjsKesehatan,
                processData: false,
                contentType: false,
                success: function(response){
                  if (response.success || response.status == 'Success') {
                    Swal.close();
                    const formMappingDoc = new FormData()
                    formMappingDoc.append('documentid', response.id)
                    formMappingDoc.append('employeeidentitynumber', $('#identityCardNumber').val())
                    $.ajax({
                      url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                      type: 'POST',
                      data: formMappingDoc,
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
            // END BPJS KESEHATAN
            // START BPJS KETENAGAKERJAAN
            if ($("#BpjsKetenagakerjaanFile")[0].files.length > 0) {
              const formBpjsKetenagakerjaan = new FormData()
              formBpjsKetenagakerjaan.append('detailname', 'BPJSK-'+response.identity_card_number+'-'+$('#fullName').val())
              formBpjsKetenagakerjaan.append('identitynumber',response.identity_card_number)
              formBpjsKetenagakerjaan.append('documentcategoryid', 1)
              formBpjsKetenagakerjaan.append('documenttypeid', 14)
              formBpjsKetenagakerjaan.append('letternumber',$('#employmentInsuranceNumber').val())
              formBpjsKetenagakerjaan.append('documentdate', $('#documentDateBpjsK').val() ?? "")
              if ($("#BpjsKetenagakerjaanFile")[0].files.length > 0) {
                formBpjsKetenagakerjaan.append('url', ($("#BpjsKetenagakerjaanFile")[0].files[0]));
              }
              $.ajax({
                url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
                type: 'POST',
                data: formBpjsKetenagakerjaan,
                processData: false,
                contentType: false,
                success: function(response){
                  if (response.success || response.status == 'Success') {
                    Swal.close();
                    const formMappingDoc = new FormData()
                    formMappingDoc.append('documentid', response.id)
                    formMappingDoc.append('employeeidentitynumber', $('#identityCardNumber').val())
                    $.ajax({
                      url: apiUrl + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                      type: 'POST',
                      data: formMappingDoc,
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
            // END BPJS KETENAGAKERJAAN
            Swal.close();
            location.reload();
          } else {
            Swal.close();
            toastr.error(response.message);
            location.reload()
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
      <input type="hidden" class="permission-employee" value="{{ hasPermission('old-admin-sdm') ? true : false }}">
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
