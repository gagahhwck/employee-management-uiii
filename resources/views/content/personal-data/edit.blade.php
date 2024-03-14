@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Data'))

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/wizard-ex-checkout.css')}}" />
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
  }

  .radius-10 {
    border-radius: 10px;
  }

  .outer-circle {
    width: 80px; /* adjust as needed */
    height: 80px; /* adjust as needed */
    border-radius: 50%;
    background-color: #003B5C;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }

   /* Optional CSS for styling */
   .custom-file-input {
      display: none;
    }
    .custom-file-label {
      cursor: pointer;
    }
</style>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/rateyo/rateyo.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
<script src="{{asset('assets/vendor/libs/rateyo/rateyo.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/wizard-ex-checkout.js')}}"></script>
<script>
  $(document).ready(function(){
    ajax_submit('#form-personal-data', (response) => location.href = baseUrl + '/data-pribadi-pegawai/{{ $personal->employee_identity_number }}/edit?form-id=2'  );
    ajax_submit('#form-contact', (response) => location.href = baseUrl + '/data-pribadi-pegawai/{{ $personal->employee_identity_number }}/edit?form-id=3'  );
    ajax_submit('#form-education', (response) => location.href = baseUrl + '/data-pribadi-pegawai/{{ $personal->employee_identity_number }}/edit?form-id=4'  );
    ajax_submit('#form-bank-account', (response) => location.href = baseUrl + '/data-pribadi-pegawai/{{ $personal->employee_identity_number }}/edit?form-id=5'  );
    ajax_submit('#form-family', (response) => location.href = baseUrl + '/data-pribadi-pegawai');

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

    $('#ethnicGroup').select2(data_select2({
        placeholder: 'Select',
        url: apiUrl + '/6b974aa602b4717eb37af61a4091ce28',
        callback: (response) => response.Data.map(function(item) {
            return {
                id: item.id,
                text: item.detail_name,
            }
        })
    }));
  });


  var inputElm = document.querySelector('#hobbies'),
    whitelist = [];
    $.get(apiUrl + '/24b55a78e8bd6d4740986c3b474a9ae2', function(response){
      $.each(response.Data, function(key,item){
        whitelist.push(item.name)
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
      <a href="{{ route('employee-data.personal') }}">{{ lang('Employee Personal Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Edit') }}</li>
  </ol>
</nav>
<div id="wizard-checkout" class="bs-stepper wizard-icons wizard-icons-example mt-2">
  <div class="bs-stepper-header m-auto border-0">
    @include('content.personal-data.step', ['id'=>'personal-data', 'no'=>'1','logo'=>'<i class="fas fa-user fa-2xl"></i>','title'=> 'Personal Data'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.personal-data.step', ['id'=>'contact', 'no'=>'2','logo'=>'<i class="fas fa-id-card fa-2xl"></i>','title'=>'Contact'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.personal-data.step', ['id'=>'education', 'no'=>'3','logo'=>'<i class="fas fa-user-graduate fa-2xl"></i>','title'=>'Education'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.personal-data.step', ['id'=>'bank-account', 'no'=>'4','logo'=>'<i class="fas fa-bank fa-2xl"></i>','title'=>'Bank Account'])
    <div class="line">
      <i class="bx bx-chevron-right"></i>
    </div>
    @include('content.personal-data.step', ['id'=>'family', 'no'=>'5','logo'=>'<i class="fas fa-people-arrows fa-2xl"></i>','title'=>'Family'])
  </div>
  <div class="bs-stepper-content border-top" id="wizard-checkout-form">
    @include('content.personal-data.edit.personal-data')
    @include('content.personal-data.edit.contact')
    @include('content.personal-data.edit.education')
    @include('content.personal-data.edit.bank-account')
    @include('content.personal-data.edit.family')
  </div>
</div>
@endsection
