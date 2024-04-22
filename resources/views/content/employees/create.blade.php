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
    ajax_submit('#create-form-personal-data', (response) => location.href = baseUrl + '/data-pegawai/'+response.identity_card_number+'/edit?form-id=2');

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
      <!-- employee -->
      <div id="create-personal-data" class="content">
        <form id="create-form-personal-data" action="{{ api_url('96b9ee5518d176d29048e326de47cc76') }}" method="post">
          @csrf
          <div class="text-center">
            <img id="previewImage" src="{{ asset(Storage::url('noavatar.png')) }}" alt="{{ asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
            <div class="form-group">
                <label for="imageUpload" class="custom-file-label">{{ lang('Choose Image') }} <span class="text-danger" data-bs-toggle="tooltip" title="Maximum size 1MB">*</span></label>
                <input class="custom-file-input" type="file" id="imageUpload" name="photourl" accept="image/*" onchange="previewFile()">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="identitycardnumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="fullname" placeholder="{{ lang('fullname') }}" autocomplete="off">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Place & Date of Birth') }}</label>
            <div class="input-group">
              <input class="form-control" type="text" name="birthplace" placeholder="{{ lang('birthplace') }}"/>
              <input class="form-control" type="date" name="birthdate"/>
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
                <input class="form-control" type="number" name="height">
              </div>
              <div class="col">
                <label class="form-label">{{ lang('Weight'). ' (Kg)' }}</label>
                <input class="form-control" type="number" name="weight">
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Nationality') }}</label>
            <input type="text" name="nationality" class="form-control" id="nationality">
          </div>
          <span class="fw-bold">{{ lang('Health Insurance (BPJS) Document') }}</span>
          <hr class="m-0">
          <input type="hidden" name="detailname" value="BPJS Document">
          <input type="hidden" name="documentcategoryid" value="1">
          <input type="hidden" name="documenttypeid" value="14">
          <div class="mb-3">
            <label class="form-label">{{ lang('Document Number') }}</label>
            <input class="form-control" type="number" name="letternumber">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Document Date') }}</label>
            <input class="form-control" type="date" name="documentdate">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
            <input class="form-control" type="file" name="url" accept="image/jpeg, image/png, image/jpg">
          </div>
          <span class="fw-bold">{{ lang('Employment Insurance (BPJS) Document') }}</span>
          <hr class="m-0">
          <input type="hidden" name="detailname" value="BPJS Document">
          <input type="hidden" name="documentcategoryid" value="1">
          <input type="hidden" name="documenttypeid" value="14">
          <div class="mb-3">
            <label class="form-label">{{ lang('Document Number') }}</label>
            <input class="form-control" type="number" name="letternumber">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Document Date') }}</label>
            <input class="form-control" type="date" name="documentdate">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
            <input class="form-control" type="file" name="url" accept="image/jpeg, image/png, image/jpg">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Work Start Date') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="date" name="workstartdate">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Status Active') }}<span class="text-danger">*</span></label>
            <select class="form-select" name="activestatus">
              <option value="">Select</option>
              <option value="1">YES</option>
              <option value="0">NO</option>
            </select>
          </div>
          <div class="text-center pt-5">
            <a class="btn btn-sm btn-secondary" href="{{ route('employee-data.data-pegawai') }}">{{ lang('Close') }}</a>
            <button class="btn btn-sm btn-primary" type="submit">{{ lang('Next') }} <i class="fas fa-save"></i></button>
          </div>
        </form>
      </div>

      <!-- contact & Address -->
      <div id="create-employee-contact" class="content">

      </div>

      <!-- education -->
      <div id="create-employee-education" class="content">

      </div>

      <!-- bank -->
      <div id="create-employee-bank" class="content">

      </div>

      <div id="create-employee-family" class="content">

      </div>
  </div>
</div>
<!--/ Checkout Wizard -->

@endsection
