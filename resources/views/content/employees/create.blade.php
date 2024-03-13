@extends('layouts/layoutMaster')
@section('title', lang('Employee Data'))
@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection
@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection
@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
  }

  .custom-file-input {
    display: none;
  }
  .custom-file-label {
    cursor: pointer;
  }
</style>
@endsection
@section('page-script')
<script>
  $(document).ready(function(){
    ajax_submit('#form-personal-data', (response) => location.href = baseUrl + '/data-pegawai/'+response.identity_card_number+'/edit?form-id=2'  );
    ajax_submit('#form-contact', (response) => location.href = baseUrl + '/data-pegawai/'+response.identity_card_number+'/edit?form-id=3'  );
    ajax_submit('#form-education', (response) => location.href = baseUrl + '/data-pegawai/'+response.identity_card_number+'/edit?form-id=4'  );
    ajax_submit('#form-bank-account', (response) => location.href = baseUrl + '/data-pegawai/'+response.identity_card_number+'/edit?form-id=5'  );
    ajax_submit('#form-family', (response) => location.href = baseUrl + '/data-pegawai');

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

function previewSelectedImage(event) {
  const preview = document.getElementById('previewImage');
  const file = event.target.files[0];
  const reader = new FileReader();

  reader.onloadend = function() {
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
      <a href="{{ route('employee-data.personal') }}">{{ lang('Manage Employees') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Create') }}</li>
  </ol>
</nav>
<div class="card">
  <form action="" method="post">
  <div class="card-body">
      <div class="text-center">
        <img id="previewImage" src="{{ asset(Storage::url('noavatar.png'))}}" alt="{{ asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
        <div class="form-group">
            <label for="imageUpload" class="custom-file-label">{{ lang('Choose Image') }}</label>
            <input class="custom-file-input" type="file" id="imageUpload" name="photourl" accept="image/*" onchange="previewSelectedImage(event)">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
        <input type="number" class="form-control" name="identitycardnumber">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="fullname">
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Gender') }} <span class="text-danger">*</span></label>
        <select class="form-select select2" name="gender" id="gender"></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Religion') }} <span class="text-danger">*</span></label>
        <select class="form-select select2" name="religion" id="religion"></select>
      </div>
      {{-- <div class="mb-3">
        <label class="form-label">{{ lang('Place & Date of Birth') }}</label>
        <div class="input-group">
          <input class="form-control" type="text" name="birthplace"/>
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
      </div> --}}

    </div>
    <div class="card-footer text-center">
      <a class="btn btn-sm btn-outline-danger" href="{{ route('employee-data.data-pegawai') }}">Cancel</a>
      <button class="btn btn-sm btn-primary" type="submit">Next</button>
    </div>
  </form>
</div>
@endsection
