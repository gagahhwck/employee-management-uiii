@extends('layouts.layoutMaster')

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

    $('#idCardFile').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $('#idCardFile').val('');
        }
      }
    });

    $('#taxCardFile').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $('#taxCardFile').val('');
        }
      }
    });

    $('#BpjsKesehatanFile').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $('#BpjsKesehatanFile').val('');
        }
      }
    });

    $('#BpjsKetenagakerjaanFile').change(function(){
      if (this.files[0]) {
        let fileSize = this.files[0].size/1024;
        if (fileSize > 2048) {
          toastr.error('The attachment may not be greater than 2048 kilobytes.');
          $('#BpjsKetenagakerjaanFile').val('');
        }
      }
    });

    $('#bloodType').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/5c2545d4cc76ebfd7923d61d28f0f638',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item,
              text: item,
          }
        })
    }));

    $('#rhesusType').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/e0255455c96bdc1a691fa833cd9b9ece',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item,
              text: item,
          }
      })
    }));

    $('#nationality').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/656e4f66e3d64b398e28f32c5a364466',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.nationality,
          }
        })
    }));

    $('#gender').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/4dca921574decc447fe18547a9121db7',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.id,
            text: item.nameen,
        }
      })
    }));

    $('#religion').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/6176ad706c225e80e4731d477f318026',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.religionen,
          }
      })
    }));

    $('#identityCardNumber').blur(function(){
      $('.id-card').removeClass('d-none');
      $('#idCardNumber').val($('#identityCardNumber').val());
    });

    // START PERSONAL DATA
    $('#form-personal-data').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formPersonal = new FormData();
      formPersonal.append('identitycardnumber', $('#identityCardNumber').val()); // required create
      formPersonal.append('fullname', $('#fullName').val()); // required create
      formPersonal.append('birthplace', $('#birthPlace').val() ?? '');
      formPersonal.append('birthdate', $('#birthDate').val() ?? '');
      formPersonal.append('bloodtype', $('#bloodType').val() ?? '');
      formPersonal.append('rhesustype', $('#rhesusType').val() ?? '');
      formPersonal.append('religion', $('#religion').val()); // required create
      formPersonal.append('gender', $('#gender').val()); // required create
      if ($("#imageUpload")[0].files.length > 0) {
        formPersonal.append('photourl', ($("#imageUpload")[0].files[0]));
      }
      formPersonal.append('activestatus', $('#activeStatus').val()); // required create
      formPersonal.append('workstartdate', $('#workStartDate').val()); // required create
      formPersonal.append('height', $('#height').val() ?? '');
      formPersonal.append('weight', $('#weight').val() ?? '');
      formPersonal.append('taxidnumber', $('#taxCardNumber').val() ?? '');
      formPersonal.append('healthinsurancenumber', $('#healthInsuranceNumber').val() ?? '');
      formPersonal.append('employmentinsurancenumber', $('#employmentInsuranceNumber').val() ?? '');
      loading();
      let identityCardNumber;
      $.ajax({
        url: "{{ config('api.ema') }}" + '/96b9ee5518d176d29048e326de47cc76',
        type: 'POST',
        data: formPersonal,
        contentType: false,
        processData: false,
        success: function(res){
          identityCardNumber = res.identity_card_number;
          // if nationalty is not empty
          if ($('#nationality').val()) {
            $.each($('#nationality').val(), function(key, item){
              let formNationality = new FormData()
              formNationality.append('nationalityid', parseInt(item));
              formNationality.append('activestatus', 1);
              formNationality.append('employeeidentitynumber', identityCardNumber);
              $.ajax({
                url: "{{ config('api.ema') }}" + '/cfddad1709e4bb0b4c8d07128d99520f',
                type: 'POST',
                data: formNationality,
                async: false,
                processData: false,
                contentType: false,
                success: function(){
                  toastr.success('Employee Nationality successfully added');
                },
                error: function(){
                  toastr.error('Employee Nationality failed to add');
                }
              })
            });
          }
          // if id card is not empty
          if ($('#idCardFile').val()) {
            const formIdCard = new FormData();
            formIdCard.append('detailname', 'KTP-'+identityCardNumber+'-'+$('#fullName').val()); // required create
            formIdCard.append('identitynumber',identityCardNumber); // required create
            formIdCard.append('documentcategoryid', 1); // required create
            formIdCard.append('documenttypeid', 11); // required create
            formIdCard.append('letternumber',$('#idCardNumber').val()); // required create
            formIdCard.append('documentdate', $('#documentDateIdCard').val() ?? "");
            formIdCard.append('url', $('#idCardFile')[0].files[0]);
            formIdCard.append('description', 'KARTU TANDA PENDUDUK');
            $.ajax({
              url: "{{ config('api.ema') }}" + '/852691340a60f4cf23c00d3b8a2ea007',
              type: 'POST',
              data: formIdCard,
              async: false,
              contentType: false,
              processData: false,
              success: function(response){
                //Tambah mappingan data dokumen personal
                $.ajax({
                  url: "{{ config('api.ema') }}" + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                  type: 'POST',
                  async: false,
                  data: {
                    employeeidentitynumber: identityCardNumber,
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
          // if tax card is not empty
          if ($('#taxCardFile').val()) {
            const formTaxCard = new FormData();
            formTaxCard.append('detailname', 'NPWP-'+identityCardNumber+'-'+$('#fullName').val()); // required create
            formTaxCard.append('identitynumber',identityCardNumber); // required create
            formTaxCard.append('documentcategoryid', 1); // required create
            formTaxCard.append('documenttypeid', 13); // required create
            formTaxCard.append('letternumber',$('#taxCardNumber').val());
            formTaxCard.append('documentdate', $('#documentDateTaxCard').val() ?? "");
            formTaxCard.append('url', ($("#taxCardFile")[0].files[0]));
            formTaxCard.append('description', 'KARTU NPWP');
            $.ajax({
              url: "{{ config('api.ema') }}" + '/852691340a60f4cf23c00d3b8a2ea007',
              type: 'POST',
              data: formTaxCard,
              async: false,
              contentType: false,
              processData: false,
              success: function(response){
                //Tambah mappingan data dokumen personal
                $.ajax({
                  url: "{{ config('api.ema') }}" + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                  type: 'POST',
                  async: false,
                  data: {
                    employeeidentitynumber: identityCardNumber,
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
          // if health insurance is not empty
          if ($('#BpjsKesehatanFile').val()) {
            const formHealthInsurance = new FormData();
            formHealthInsurance.append('detailname', 'BPJS Kesehatan-'+identityCardNumber+'-'+$('#fullName').val()); // required create
            formHealthInsurance.append('identitynumber',identityCardNumber); // required create
            formHealthInsurance.append('documentcategoryid', 1); // required create
            formHealthInsurance.append('documenttypeid', 14); // required create
            formHealthInsurance.append('letternumber',$('#healthInsuranceNumber').val());
            formHealthInsurance.append('documentdate', $('#documentDateBpjs').val() ?? "");
            formHealthInsurance.append('url', ($("#BpjsKesehatanFile")[0].files[0]));
            formHealthInsurance.append('description', 'BPJS KESEHATAN');
            $.ajax({
              url: "{{ config('api.ema') }}" + '/852691340a60f4cf23c00d3b8a2ea007',
              type: 'POST',
              data: formHealthInsurance,
              async: false,
              contentType: false,
              processData: false,
              success: function(response){
                //Tambah mappingan data dokumen personal
                $.ajax({
                  url: "{{ config('api.ema') }}" + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                  type: 'POST',
                  async: false,
                  data: {
                    employeeidentitynumber: identityCardNumber,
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
          // if employment insurance is not empty
          if ($('#BpjsKetenagakerjaanFile').val()) {
            const formEmploymentInsurance = new FormData();
            formEmploymentInsurance.append('detailname', 'BPJS Ketenagakerjaan-'+identityCardNumber+'-'+$('#fullName').val()); // required create
            formEmploymentInsurance.append('identitynumber',identityCardNumber); // required create
            formEmploymentInsurance.append('documentcategoryid', 1); // required create
            formEmploymentInsurance.append('documenttypeid', 34); // required create
            formEmploymentInsurance.append('letternumber',$('#employmentInsuranceNumber').val());
            formEmploymentInsurance.append('documentdate', $('#documentDateBpjsK').val() ?? "");
            formEmploymentInsurance.append('url', ($("#BpjsKetenagakerjaanFile")[0].files[0]));
            formEmploymentInsurance.append('description', 'BPJS KETENAGAKERJAAN');
            $.ajax({
              url: "{{ config('api.ema') }}" + '/852691340a60f4cf23c00d3b8a2ea007',
              type: 'POST',
              data: formEmploymentInsurance,
              async: false,
              contentType: false,
              processData: false,
              success: function(response){
                //Tambah mappingan data dokumen personal
                $.ajax({
                  url: "{{ config('api.ema') }}" + '/bcd2f602ab8d9caa0bb79dea794f62f2',
                  type: 'POST',
                  async: false,
                  data: {
                    employeeidentitynumber: identityCardNumber,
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
          Swal.fire({
            title: 'Success',
            text: res.message,
            icon: 'success',
            confirmButtonText: 'OK'
          }).then((result) => {
            if (result.isConfirmed) {
              location.href = baseUrl + '/data-pegawai/'+identityCardNumber+'/edit'
            } else {
              location.href = baseUrl + '/data-pegawai'
            }
          });
          console.log(identityCardNumber);
        },
        error: function(err){
          Swal.close();
          toastr.error(err.responseJSON.message);
        }
      });
    });

    function validateForm() {
        let isValid = true;
        $('.required').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                return false; // Exit the loop if any field is empty
            }
        });
        $('#btnSubmit').prop('disabled', !isValid);
    }

    $('.required').on('input change', function() {
        validateForm();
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
    <form id="form-personal-data" method="post" enctype="multipart/form-data">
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
        <input type="text" class="form-control required" name="identitycardnumber" id="identityCardNumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control required" name="fullname" id="fullName" placeholder="{{ lang('fullname') }}" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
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
        <select class="form-select select2 required" name="gender" id="gender"></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Religion') }} <span class="text-danger">*</span></label>
        <select class="form-select select2 required" name="religion" id="religion"></select>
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

      <div class="id-card d-none border border-dark rounded p-2 mb-3">
        <span class="fw-bold">{{ lang('ID Card Document') }} <span class="text-danger">*</span></span>
        <hr class="m-0">
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Number') }}</label>
          <input class="form-control required" type="text" name="idcardnumber" id="idCardNumber" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Date') }}</label>
          <input class="form-control required" type="date" name="documentdate" id="documentDateIdCard">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
          <input class="form-control required" type="file" name="url" id="idCardFile" accept="image/jpeg, image/png, image/jpg">
        </div>
      </div>

      <div class="id-card d-none border border-dark rounded p-2 mb-3">
        <span class="fw-bold">{{ lang('Tax Card Document') }} <span class="text-danger">*</span></span>
        <hr class="m-0">
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Number') }}</label>
          <input class="form-control required" type="text" name="taxcardnumber" id="taxCardNumber">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Date') }}</label>
          <input class="form-control required" type="date" name="documentdate" id="documentDateTaxCard">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
          <input class="form-control required" type="file" name="url" id="taxCardFile" accept="image/jpeg, image/png, image/jpg">
        </div>
      </div>

      <div class="border border-dark rounded p-2 mb-3">
        <span class="fw-bold">{{ lang('Health Insurance (BPJS) Document') }} <span class="text-danger">*</span></span>
        <hr class="m-0">
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Number') }}</label>
          <input class="form-control required" type="text" name="healthinsurancenumber" id="healthInsuranceNumber">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Date') }}</label>
          <input class="form-control required" type="date" name="documentdate" id="documentDateBpjs">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
          <input class="form-control required" type="file" name="url" id="BpjsKesehatanFile" accept="image/jpeg, image/png, image/jpg">
        </div>
      </div>

      <div class="border border-dark rounded p-2 mb-3">
        <span class="fw-bold">{{ lang('Employment Insurance (BPJS) Document') }} <span class="text-danger">*</span></span>
        <hr class="m-0">
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Number') }}</label>
          <input class="form-control required" type="text" name="employmentinsurancenumber" id="employmentInsuranceNumber">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Document Date') }}</label>
          <input class="form-control required" type="date" name="documentdate" id="documentDateBpjsK">
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
          <input class="form-control required" type="file" name="url" id="BpjsKetenagakerjaanFile" accept="image/jpeg, image/png, image/jpg">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">{{ lang('Work Start Date') }} <span class="text-danger">*</span></label>
        <input class="form-control required" type="date" name="workstartdate" id="workStartDate">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Status Active') }}<span class="text-danger">*</span></label>
        <select class="form-select required" name="activestatus" id="activeStatus">
          <option value="">Select</option>
          <option value="1" selected>YES</option>
          <option value="0">NO</option>
        </select>
      </div>
      <div class="text-center pt-5">
        <a class="btn btn-sm btn-secondary" href="{{ route('employee-data.data-pegawai') }}">{{ lang('Close') }}</a>
        <button class="btn btn-sm btn-success" type="submit" id="btnSubmit" disabled>{{ lang('Submit') }}</button>
      </div>
    </form>
  </div>
</div>
@endsection
