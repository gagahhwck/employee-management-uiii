@extends('layouts/layoutMaster')

@section('title', 'Manage Employees')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}"/>
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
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

    $(".add-education").click(function() {
      $("#employeeIdentityEdu").val($(this).data('id'));
      $("#eduType").html('');
      $("#gpaEdu").val('');
      $("#startDateEdu").val('');
      $("#startDateEdu").val('');
      $("#fullnameEdu").val($(this).data('fullname-edu'));
      $("#form-edu").attr('action', $(this).data('action'));
      $("[name='_method']").val("POST");
      $("#title-edu").html('Add Education History');
      $('#button-edu').addClass('btn btn-primary');
      $('#button-edu').html('Submit');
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

    $("#eduCategory").change(function () {
      // console.log($('#eduCategory').val());
      // if (item.id == 1 || item.id == 2) {
      //   $('.sd-smp').removeClass('d-none');
      // }
      // if (item.id == 3) {
      //   $('.sd-smp').addClass('d-none');
      //   $('.sma').removeClass('d-none');
      // }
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
    <li class="breadcrumb-item active">{{ lang('Edit') }}</li>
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
        employee bank
      </div>

      <div id="employee-family" class="content">
        famlily
      </div>
  </div>
</div>
<!--/ Checkout Wizard -->

@endsection
