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
<script src="https://cdn.tiny.cloud/1/tmwu3x0cl9c677xhgssiedzv2pd43foqp1loehta75dw2lus/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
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
  $('#imageUpload').change(function(){
      if (this.files[0]) {
        var fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          $("#btnSubmit").attr('disabled', true);
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $("#imageUpload").addClass('is-invalid');
        } else {
          $("#btnSubmit").removeAttr('disabled');
          $("#imageUpload").removeClass('is-invalid');
        }
      } else {
        $("#btnSubmit").removeAttr('disabled');
        $("#imageUpload").removeClass('is-invalid');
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

  // remove d-none class when identity card number is filled
  $('#identityCardNumber').blur(function(){
    $('.id-card').removeClass('d-none');
    $('#idCardNumber').val($('#identityCardNumber').val());
  });

  // START PERSONAL DATA
  $('#form-personal-data').submit(function(event){
    event.preventDefault();
    const form = $(this);
    const formPersonal = new FormData();
    const formUser = new FormData();
    if ($("#imageUpload")[0].files.length > 0) {
      formPersonal.append('photourl', ($("#imageUpload")[0].files[0]));
    }
    formPersonal.append('identitycardnumber', $("#identityCardNumber").val() ?? "");
    formPersonal.append('fullname', $('#fullName').val() ?? "");
    formPersonal.append('birthplace', $('#birthPlace').val() ?? "");
    formPersonal.append('birthdate', $('#birthDate').val() ?? "");
    formPersonal.append('bloodtype', $('#bloodType').val() ?? "");
    formPersonal.append('rhesustype', $('#rhesusType').val() ?? "");
    formPersonal.append('gender', $('#gender').val() ?? "");
    formPersonal.append('religion', $('#religion').val() ?? "");
    formPersonal.append('height', $('#height').val() ?? "");
    formPersonal.append('weight', $('#weight').val() ?? "");
    formPersonal.append('healthinsurancenumber', $('#healthInsuranceNumber').val() ?? "");
    formPersonal.append('employmentinsurancenumber', $('#employmentInsuranceNumber').val() ?? "");
    formPersonal.append('workstartdate', $('#workStartDate').val() ?? "");
    formPersonal.append('activestatus', $('#activeStatus').val() ?? "");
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
      url: apiUrl + '/96b9ee5518d176d29048e326de47cc76',
      type: 'POST',
      data: formPersonal,
      processData: false,
      contentType: false,
      success: function(response){
        if (response.success || response.status == 'Success') {
          toastr.success(response.message);
          // START ADD NATIONALITY
          if ($('#nationality').val()) {
            $.each($('#nationality').val(), function(key, item){
              let formNationality = new FormData()
              formNationality.append('nationalityid', parseInt(item))
              formNationality.append('activestatus', 1)
              formNationality.append('employeeidentitynumber', response.identity_card_number)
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
          // START ADD ID CARD
          const formIdCard = new FormData()
          formIdCard.append('detailname', 'KTP-'+response.identity_card_number+'-'+$('#fullName').val());
          formIdCard.append('identitynumber',response.identity_card_number);
          formIdCard.append('documentcategoryid', 1);
          formIdCard.append('documenttypeid', 11);
          formIdCard.append('letternumber',$('#idCardNumber').val());
          formIdCard.append('documentdate', $('#documentDateIdCard').val() ?? "");
          if ($("#idCardFile")[0].files.length > 0) {
            formIdCard.append('url', ($("#idCardFile")[0].files[0]));
          }
          $.ajax({
            url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
            type: 'POST',
            data: formIdCard,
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
          // END ADD ID CARD

          // START ADD TAX CARD
          const formTaxCard = new FormData()
          formTaxCard.append('detailname', 'NPWP-'+response.identity_card_number+'-'+$('#fullName').val())
          formTaxCard.append('identitynumber',response.identity_card_number)
          formTaxCard.append('documentcategoryid', 1)
          formTaxCard.append('documenttypeid', 13)
          formTaxCard.append('letternumber',$('#taxCardNumber').val())
          formTaxCard.append('documentdate', $('#documentDateTaxCard').val() ?? "")
          if ($("#taxCardFile")[0].files.length > 0) {
            formTaxCard.append('url', ($("#taxCardFile")[0].files[0]));
          }
          $.ajax({
            url: apiUrl + '/852691340a60f4cf23c00d3b8a2ea007',
            type: 'POST',
            data: formTaxCard,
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
          // END ADD TAX CARD

          // START BPJS KESEHATAN
          if ($('#healthInsuranceNumber').val()) {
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
          if ($('#employmentInsuranceNumber').val()) {
            const formBpjsKetenagakerjaan = new FormData()
            formBpjsKetenagakerjaan.append('detailname', 'BPJSK-'+response.identity_card_number+'-'+$('#fullName').val())
            formBpjsKetenagakerjaan.append('identitynumber',response.identity_card_number)
            formBpjsKetenagakerjaan.append('documentcategoryid', 1)
            formBpjsKetenagakerjaan.append('documenttypeid', 34)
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
          location.href = baseUrl + '/data-pegawai/'+response.identity_card_number+'/edit?form-id=2'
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
  // END PERSONAL DATA

});

function previewFile() {
  var preview = document.getElementById('previewImage');
  var file = document.querySelector('input[type=file]').files[0];
  var reader = new FileReader();

  reader.onloadend = function () {
      preview.src = reader.result;
  }

  if (file) {
      reader.readAsDataURL(file);
  } else {
      preview.src = "{{ asset(Storage::url('noavatar.png')) }}";
  }
}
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
    <li class="breadcrumb-item active">{{ lang('Create') }}</li>
  </ol>
</nav>
<!-- Checkout Wizard -->
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.employees.create-step', ['id' => 'create-personal-data', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'Personal Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.create-step', ['id' => 'create-employee-contact', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Contact'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.create-step', ['id' => 'create-employee-education', 'no' => '3', 'icon' => '<i class="fa-solid fa-3"></i>','title' => 'Education'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.create-step', ['id' => 'create-employee-bank', 'no' => '4', 'icon' => '<i class="fa-solid fa-4"></i>','title' => 'Bank Account'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.employees.create-step', ['id' => 'create-employee-family', 'no' => '5', 'icon' => '<i class="fa-solid fa-5"></i>','title' => 'Family'])
  </div>

  <div id="wizard-checkout-form" class="bs-stepper-content border-top">
      <input type="hidden" id="employeeIdentityCardNumber" value="{{ request('identity_card_number') ?? "" }}">
      <input type="hidden" class="permission-employee" value="{{ hasPermission('old-admin-sdm') ? true : false }}">
      <!-- employee -->
      <div id="create-personal-data" class="content">
        @include('content.employees.create-steps.employee-data')
      </div>

      <!-- contact & Address -->
      <div id="create-employee-contact" class="content">
        &nbsp;
      </div>

      <!-- education -->
      <div id="create-employee-education" class="content">
        &nbsp;
      </div>

      <!-- bank -->
      <div id="create-employee-bank" class="content">
        &nbsp;
      </div>

      <!-- family & marital -->
      <div id="create-employee-family" class="content">
        &nbsp;
      </div>
  </div>
</div>
<!--/ Checkout Wizard -->

@endsection
