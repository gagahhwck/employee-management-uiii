@extends('layouts/layoutMaster')

@section('title', 'Create Employee')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css') }}"/>
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
@endsection

@section('page-style')
<style>
  .custom-file-input {
    display: none;
  }
  .custom-file-label {
    cursor: pointer;
  }
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }
</style>
@endsection

@section('page-script')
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
            Swal.fire({
              title: "Do you want add additional employee data?",
              icon: "info",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Yes"
            }).then((result) => {
              if (result.isConfirmed) {
                location.href = baseUrl + '/data-pegawai/' + response.identity_card_number + '/edit?form-id=2';
              } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire({
                  title: "Data has been saved successfully",
                  icon: "success"
                });
                location.href = baseUrl + '/data-pegawai'
              }
            });
          }
        },
        error: function(res) {
          Swal.close();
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
      <a href="{{ route('employee-data.data-pegawai') }}">{{ lang('Manage Employees') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Create').' '.lang('Employee') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <form id="form-personal-data" method="post">
      @csrf
      <div class="text-center">
        <img id="previewImage" src="{{ asset(Storage::url('noavatar.png')) }}" alt="{{ asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic mb-2">
        <div class="form-group">
            <label for="imageUpload" class="custom-file-label btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Maximum size 1MB">{{ lang('Choose Image') }}</label>
            <input class="custom-file-input" type="file" id="imageUpload" name="photourl" accept="image/*" onchange="previewFile()">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
        <input type="number" class="form-control" name="identitycardnumber" id="identityCardNumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="fullname" id="fullName" placeholder="{{ lang('fullname') }}" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Place & Date of Birth') }}</label>
        <div class="input-group">
          <input class="form-control" type="text" name="birthplace" id="birthPlace" placeholder="{{ lang('birthplace') }}" oninput="this.value = this.value.toUpperCase()"/>
          <input class="form-control" type="date" name="birthdate" id="birthDate"/>
        </div>
      </div>
      <div class="mb-3">
        <div class="row">
          <div class="col">
            <label class="form-label">{{ lang('Blood Type') }}</label>
            <select class="form-select select2" name="bloodtype" id="bloodType"></select>
          </div>
          <div class="col">
            <label class="form-label">{{ lang('Rhesus') }}</label>
            <select class="form-select select2" name="rhesustype" id="rhesusType"></select>
          </div>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Gender') }} <span class="text-danger">*</span></label>
        <select class="form-select select2" name="gender" id="gender"></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Religion') }} <span class="text-danger">*</span></label>
        <select class="form-select select2" name="religion" id="religion"></select>
      </div>
      <div class="mb-3">
        <div class="row">
          <div class="col">
            <label class="form-label">{{ lang('Height') . ' (cm)' }}</label>
            <input class="form-control" type="number" name="height" id="height">
          </div>
          <div class="col">
            <label class="form-label">{{ lang('Weight'). ' (Kg)' }}</label>
            <input class="form-control" type="number" name="weight" id="weight">
          </div>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Nationality') }}</label>
        <select name="nationalityid" id="nationality" multiple></select>
      </div>
      <div class="id-card d-none">
        <span class="fw-bold">{{ lang('ID Card Document') }}</span>
        <hr class="m-0">
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Number') }}</label>
          <input class="form-control" type="text" name="idcardnumber" id="idCardNumber" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Date') }}</label>
          <input class="form-control" type="date" name="documentdate" id="documentDateIdCard">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
          <input class="form-control" type="file" name="url" id="idCardFile" accept="image/jpeg, image/png, image/jpg">
        </div>
        <span class="fw-bold">{{ lang('Tax Card Document') }}</span>
        <hr class="m-0">
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Number') }}</label>
          <input class="form-control" type="text" name="taxcardnumber" id="taxCardNumber">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Date') }}</label>
          <input class="form-control" type="date" name="documentdate" id="documentDateTaxCard">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
          <input class="form-control" type="file" name="url" id="taxCardFile" accept="image/jpeg, image/png, image/jpg">
        </div>
      </div>
      <span class="fw-bold">{{ lang('Health Insurance (BPJS) Document') }}</span>
      <hr class="m-0">
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Number') }}</label>
        <input class="form-control" type="text" name="healthinsurancenumber" id="healthInsuranceNumber">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Date') }}</label>
        <input class="form-control" type="date" name="documentdate" id="documentDateBpjs">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
        <input class="form-control" type="file" name="url" id="BpjsKesehatanFile" accept="image/jpeg, image/png, image/jpg">
      </div>
      <span class="fw-bold">{{ lang('Employment Insurance (BPJS) Document') }}</span>
      <hr class="m-0">
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Number') }}</label>
        <input class="form-control" type="text" name="employmentinsurancenumber" id="employmentInsuranceNumber">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Document Date') }}</label>
        <input class="form-control" type="date" name="documentdate" id="documentDateBpjsK">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
        <input class="form-control" type="file" name="url" id="BpjsKetenagakerjaanFile" accept="image/jpeg, image/png, image/jpg">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Work Start Date') }} <span class="text-danger">*</span></label>
        <input class="form-control" type="date" name="workstartdate" id="workStartDate">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Status Active') }}<span class="text-danger">*</span></label>
        <select class="form-select" name="activestatus" id="activeStatus">
          <option value="">Select</option>
          <option value="1">YES</option>
          <option value="0">NO</option>
        </select>
      </div>
      <div class="text-center pt-5">
        <a class="btn btn-sm btn-secondary" href="{{ route('employee-data.data-pegawai') }}">{{ lang('Close') }}</a>
        <button class="btn btn-sm btn-success" type="submit" id="btnSubmit">{{ lang('Submit') }}</button>
      </div>
    </form>
  </div>
</div>
@endsection
