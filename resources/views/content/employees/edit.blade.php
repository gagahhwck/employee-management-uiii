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
  $(document).ready(function(){
    ajax_submit('#form-employee-data', (response) => location.href = baseUrl + '/data-pegawai/{{ $data->employee_identity_number }}/edit?form-id=2');

    ajax_submit('#form-address', (response) => location.reload());
    ajax_submit('#form-contact', (response) => location.reload());
    ajax_submit('#form-edu', (response) => location.reload());

    // WIZARD CONTACT START
    $(".add-address").click(function() {
      $("#employeeidentitynumber").val($(this).data('id'));
      $("#addressType").html('');
      $("#address").html('');
      $("#city").val('');
      $("#postalcode").val('');
      $("#form-address").attr('action', $(this).data('action'));
      $("[name='_method']").val("POST");
      $("#title-address").html('Add Employee Address');
      $('#button-address').addClass('btn btn-primary');
      $('#button-address').html('Submit');
    });

    $('.edit-address').click(function() {
      $("#id").val($(this).data('id'));
      $("#employeeidentitynumber").val($(this).data('employee'));
      $("#addressType").html('<option value="'+$(this).data('address_type_id')+'" selected>'+$(this).data('address_type')+'<option>');
      $("#address").html($(this).data('address'));
      $("#city").html('<option value="'+$(this).data('city_id')+'" selected>'+$(this).data('city')+'<option>');
      $("#postalcode").val($(this).data('postal_code'));
      $("#status").val($(this).data('status'));
      $("#form-address").attr('action', $(this).data('action'));
      $("[name='_method']").val("PUT");
      $("#title-address").html('Edit Employee Address');
      $('#button-address').addClass('btn btn-warning');
      $('#button-address').html('Update')
    });

    $(".add-contact").click(function() {
      $("#employeeIdentityContact").val($(this).data('id'));
      $("#contactType").html('');
      $("#accountValue").val('');
      $("#form-contact").attr('action', $(this).data('action'));
      $("[name='_method']").val("POST");
      $("#title-contact").html('Add Employee Contacts and Social Media');
      $('#button-contact').addClass('btn btn-primary');
      $('#button-contact').html('Submit');
    });

    $('.edit-contact').click(function() {
      $("#idContact").val($(this).data('id_contact'));
      $("#employeeIdentityContact").val($(this).data('employee_contact'));
      $("#contactType").html('<option value="'+$(this).data('contact_type_id')+'" selected>'+$(this).data('contact_type')+'<option>');
      $("#accountValue").val($(this).data('account_value'));
      $("#form-contact").attr('action', $(this).data('action'));
      $("[name='_method']").val("PUT");
      $("#title-contact").html('Edit Employee Contacts and Social Media');
      $('#button-contact').addClass('btn btn-warning');
      $('#button-contact').html('Update')
    });

      // address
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
      // end address

      // contact and social media
    $('#contactType').select2(data_select2({
      placeholder: 'Select Contact',
      dropdownParent: '#contactModal',
      url: apiUrl + '/1e7ef12e1fc3b04caa971cd07cb2e0d4',
      callback: (response) => response.Data.map(function(item) {
        return {
            id: item.id,
            text: item.type,
        }
      })
    }));
      // end contact and social media

    // WIZARD CONTACT END

    $(".add-education").click(function() {
      $("#employeeIdentityEdu").val($(this).data('id'));
      $("#eduCategory").html('');
      $("#eduInstitution").val('');
      $("#countryEdu").html('');
      $("#provinceEdu").html('');
      $("#cityEdu").html('');
      $('#schoolName').val('');
      $('#institutionList').html('');
      $('#eduProgramList').html('');
      $("#finalScore").val('');
      $("#startDate").val('');
      $("#endDate").val('');
      $("#frontTitle").val('');
      $("#backTitle").val('');
      $("#gpaEdu").val('');
      $("#startDateEdu").val('');
      $("#startDateEdu").val('');
      $("#sd-smp").addClass('d-none');
      $("#sma").addClass('d-none');
      $(".sarjana").addClass('d-none');
      $('#frontTitle').val($(this).data('front-title'));
      $('#backTitle').val($(this).data('back-title'));
      $("#fullnameEdu").val($(this).data('fullname-edu'));
      $("#form-edu").attr('action', $(this).data('action'));
      $("[name='_method']").val("POST");
      $("#title-edu").html('Add Education History');
      $('#button-edu').addClass('btn btn-primary');
      $('#button-edu').html('Submit');
    });

    $(".edit-education").click(function() {
      $("#employeeIdentityEdu").val($(this).data('id'));
      Swal.fire({
          title: 'Please Wait !',
          html: 'Loading...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
              Swal.showLoading();
          },
      });
      $.get($(this).data('url_education_doc'), function(response){
        console.log(response);
      });
      $.get($(this).data('url_education'), function(response){
        console.log(response);
        Swal.close();
      });

      $("#eduCategory").html('<option value="'+$(this).data('edu_category_id')+'" selected>'+$(this).data('edu_category')+'<option>');
      $("#eduInstitution").val('');
      $("#countryEdu").html('');
      $("#provinceEdu").html('');
      $("#cityEdu").html('');
      $('#schoolName').val('');
      $('#institutionList').html('');
      $('#eduProgramList').html('');
      $("#finalScore").val('');
      $("#startDate").val('');
      $("#endDate").val('');
      $("#frontTitle").val($(this).data('front_title'));
      $("#backTitle").val($(this).data('back_title'));
      $("#gpaEdu").val($(this).data('gpa'));
      $("#startDateEdu").val('');
      $("#startDateEdu").val('');
      $("#sd-smp").removeClass('d-none');
      $("#sma").removeClass('d-none');
      $(".sarjana").removeClass('d-none');
      $("#fullnameEdu").val($(this).data('fullname-edu'));
      $("#form-edu").attr('action', $(this).data('action'));
      $("[name='_method']").val("POST");
      $("#title-edu").html('Edit Education History');
      $('#button-edu').addClass('btn btn-warning');
      $('#button-edu').html('Submit');
    });

    $(".btn-other").click(function(){
      if ($(".other-input").hasClass("d-none")) {
        $('.other-input').removeClass('d-none');
        $('.other-select').addClass('d-none');
        $('.other-select').siblings('span').addClass('d-none');
      } else {
        $('.other-input').addClass('d-none');
        $('.other-select').removeClass('d-none');
        $('.other-select').siblings('span').removeClass('d-none');
      }
    });

    $(".btn-other-study").click(function(){
      if ($(".other-input-study").hasClass("d-none")) {
        $('.other-input-study').removeClass('d-none');
        $('.other-select-study').addClass('d-none');
        $('.other-select-study').siblings('span').addClass('d-none');
      } else {
        $('.other-input-study').addClass('d-none');
        $('.other-select-study').removeClass('d-none');
        $('.other-select-study').siblings('span').removeClass('d-none');
      }
    });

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

    // school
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

    $('#eduProgramList').select2(data_select2({
      placeholder: 'Select Program',
      dropdownParent: '#educationModal',
      url: apiUrl + '/a9ca61237fc671767eb6b0626dd64ea2',
      callback: (response) => response.Data.map(function(item) {
        return {
          id: item.id,
          text: item.program_name+' - '+item.acronim,
        }
      })
    }));

    $("#eduCategory").change(function () {
    var id = $('#eduCategory').val();
    if (id == 1 || id == 2) {
      $("#sd-smp").removeClass('d-none');
      $('#sma').addClass('d-none');
      $('#highSchool').val('');
      $('#highSchool').attr('disabled',true);
      $('#HighSchoolEdu').html();
      $('#HighSchoolEdu').attr('disabled',true);
      $('.sarjana').addClass('d-none');
      $('#diplomaSchool').val('');
      $('#diplomaSchool').attr('disabled',true);
      $('#programName').val('');
      $('#programName').attr('disabled',true);
      $('#eduProgramList').html('');
      $('#eduProgramList').attr('disabled',true);
    } else if (id == 3) {
      $("#sd-smp").addClass('d-none');
      $('#eduInstitution').val('');
      $('#eduInstitution').attr('disabled',true);
      $('#sma').removeClass('d-none');
      $('.sarjana').addClass('d-none');
      $('#diplomaSchool').val('');
      $('#diplomaSchool').attr('disabled',true);
      $('#programName').val('');
      $('#programName').attr('disabled',true);
      $('#eduProgramList').html('');
      $('#eduProgramList').attr('disabled',true);
      $('#institutionList').html('');
      $('#institutionList').attr('disabled',true);
    } else if (id > 3 && id < 15) {
      $("#sd-smp").addClass('d-none');
      $('#eduInstitution').val('');
      $('#eduInstitution').attr('disabled',true);
      $('#sma').addClass('d-none');
      $('#highSchool').val('');
      $('#highSchool').attr('disabled',true);
      $('#HighSchoolEdu').html();
      $('#HighSchoolEdu').attr('disabled',true);
      $('.sarjana').removeClass('d-none');
    }
    });

    // WIZARD BANK START
    $(".add-bank").click(function() {
      $("#employeeIdentityBank").val($(this).data('id'));
      $("#title-bank").html('Add Bank Account');
      $('#btn-bank').addClass('btn btn-primary');
      $('#btn-bank').html('Submit');
    });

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

    // $("#form-bank").submit(function(event) {
    //     event.preventDefault();
    //     const formDocument = $(this);
    //     const urlDocument = apiUrl + '/852691340a60f4cf23c00d3b8a2ea007';
    //     const formDataDocument = new FormData();
    //     formDataDocument.append('detailname', $("#detailname").val() ?? "");
    //     formDataDocument.append('identitynumber', $("#identitynumber").val() ?? "");
    //     formDataDocument.append('documentcategoryid', $("#documentcategoryid").val() ?? "");
    //     formDataDocument.append('documenttypeid', $("#documenttypeid").val() ?? "");
    //     formDataDocument.append('description', $("#description").val() ?? "");
    //     formDataDocument.append('letternumber', $("#letternumber").val() ?? "");
    //     formDataDocument.append('documentdate', $("#documentdate").val() ?? "");
    //     if ($("#url")[0].files.length > 0) {
    //         formData.append('url', ($("#url")[0].files[0]));
    //     }
    //     $.ajax({
    //         url: urlDocument,
    //         type: 'POST',
    //         body: formDataDocument,
    //         beforeSend: function() {
    //             Swal.fire({
    //                 title: 'Please Wait !',
    //                 html: 'Processing ...',
    //                 allowOutsideClick: false,
    //                 allowEscapeKey: false,
    //                 didOpen: () => {
    //                     Swal.showLoading();
    //                 },
    //             });
    //         },
    //         success: function(response) {
    //             if (response.success || response.status == 'Success') {
    //                 toastr.success(response.message);

    //             } else {
    //                 toastr.error(response.message);
    //                 let focus = true;
    //                 $.each(response.errors, function(key, value) {
    //                     $.each(value, function(i, e) {
    //                         toastr.error(e);
    //                         if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
    //                             $(form).find("[name='" + i + "']").addClass('is-invalid');
    //                             $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
    //                             if ($(form).find("[name='" + i + "']").is(':radio')) {
    //                                 $(form).find("[name='" + i + "']").parent().parent().siblings('.invalid-feedback').html(e);
    //                             }
    //                             if ($(form).find("[name='" + i + "']").is(':checkbox')) {
    //                                 $(form).find("[name='" + i + "']").parent().parent().siblings('.invalid-feedback').html(e);
    //                             }
    //                             if ($(form).find("[name='" + i + "']").is('select')) {
    //                                 $(form).find("[name='" + i + "']").siblings('.select2').children('.selection').children('.select2-selection').css('border-color', '#FF5370');
    //                             }
    //                             if (focus) {
    //                                 $(form).find("[name='" + i + "']").focus();
    //                                 focus = false;
    //                             }
    //                         }
    //                     });
    //                 });
    //             }
    //         },
    //         error: function(response) {
    //             console.clear();
    //             Swal.close();
    //             let focus = true;
    //             toastr.error(response.responseJSON.message + ('data' in response.responseJSON ? ('error_desc' in response.responseJSON.data  ? '<br> ' + response.responseJSON.data.error_desc : '') : ''));
    //             $.each(response.responseJSON.errors, function(i, e) {
    //                 toastr.error(e);
    //                 if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
    //                     $(form).find("[name='" + i + "']").addClass('is-invalid');
    //                     $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
    //                     if ($(form).find("[name='" + i + "']").is(':radio')) {
    //                         $(form).find("[name='" + i + "']").parent().parent().siblings('.invalid-feedback').html(e);
    //                     }
    //                     if ($(form).find("[name='" + i + "']").is(':checkbox')) {
    //                         $(form).find("[name='" + i + "']").parent().parent().siblings('.invalid-feedback').html(e);
    //                     }
    //                     if (focus) {
    //                         $(form).find("[name='" + i + "']").focus();
    //                         focus = false;
    //                     }
    //                 }
    //             });
    //         }
    //     });
    // });
    // WIZARD BANK END

    // WIZARD FAMILY MARTIAL START

    $('.upload-family-card').click(function(){
      console.log('berhasil');
    });

    $(".add-family").click(function() {
      $("#employeeIdentityFamily").val($(this).data('id'));
      $('#familyStatus').html('');
      $('#identityCardFamily').val('');
      $('#nameFamily').val('');
      $('#birthPlaceFamily').val('');
      $('#birthDateFamily').val('');
      $('#genderFamily').html('');
      $('#livingStatus').val('');
      $("#title-family").html('Add Family Members');
      $('#btn-family').addClass('btn btn-primary');
      $('#btn-family').html('Submit');
    });

    $(".edit-family").click(function() {
      $("#employeeIdentityFamily").val($(this).data('id'));
      $('#familyStatus').html('');
      $('#identityCardFamily').val('');
      $('#nameFamily').val('');
      $('#birthPlaceFamily').val('');
      $('#birthDateFamily').val('');
      $('#genderFamily').html('');
      $('#livingStatus').val('');
      $("#title-family").html('Edit Family Members');
      $('#btn-family').addClass('btn btn-warning');
      $('#btn-family').html('Submit');
    });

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

    $('#genderFamily').select2(data_select2({
      placeholder: 'Select',
      dropdownParent : '#familyModal',
      url: apiUrl + '/4dca921574decc447fe18547a9121db7',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.id,
              text: item.nameen,
          }
      })
    }));

    // WIZARD FAMILY MARTIAL END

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

  // tagify nationality
  var inputElm = document.querySelector('#nationality'),
    whitelist = [];
    $.get(apiUrl + '/656e4f66e3d64b398e28f32c5a364466', function(response){
      $.each(response.Data, function(key,item){
        whitelist.push(item.nationality)
      });
    });

  // initialize Tagify on the above input node reference
  var tagify = new Tagify(inputElm, {
      enforceWhitelist: false,
      whitelist: inputElm.value.trim().split(/\s*,\s*/),
  })

  tagify.on('add', onAddTag)
        .on('input', onInput)

var mockAjax = (function mockAjax(){
    var timeout;
    return function(duration){
        clearTimeout(timeout); // abort last request
        return new Promise(function(resolve, reject){
            timeout = setTimeout(resolve, duration || 700, whitelist)
        })
    }
})()

// tag added callback
function onAddTag(e){
  tagify.off('add', onAddTag) // exmaple of removing a custom Tagify event
}


// on character(s) added/removed (user is typing/deleting)
function onInput(e){
    tagify.whitelist = null; // reset current whitelist
    tagify.loading(true) // show the loader animation

    // get new whitelist from a delayed mocked request (Promise)
    mockAjax()
        .then(function(result){
            tagify.settings.whitelist = result.concat(tagify.value) // add already-existing tags to the new whitelist array

            tagify
                .loading(false)
                // render the suggestions dropdown.
                .dropdown.show(e.detail.value);
        })
        .catch(err => tagify.dropdown.hide())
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
