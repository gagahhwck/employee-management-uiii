@extends('layouts/layoutMaster')
@section('title', lang('Edit Personal Data'))

@section('page-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/wizard-ex-checkout.css') }}" />
    <style>
        .profile-pic {
            width: 150px;
            /* adjust as needed */
            height: 150px;
            /* adjust as needed */
            border-radius: 50%;
            object-fit: cover;
            object-position: top;
            cursor: pointer;
            transition: 0.3s;
        }

        .profile-pic:hover {
            opacity: 0.7;
        }

        .radius-10 {
            border-radius: 10px;
        }

        .outer-circle {
            width: 80px;
            /* adjust as needed */
            height: 80px;
            /* adjust as needed */
            border-radius: 50%;
            background-color: #003B5C;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
@endsection

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/wizard-ex-checkout.js') }}"></script>
    <script>
        $(document).ready(function() {
            ajax_submit('#form-personal-data', (response) => location.href = baseUrl + '/reset-session?redirect=/data-pribadi-pegawai');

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

            $(".profile-pic").click(function () {
              $("#photo_url").click();
            });

            $('#photo_url').change(function(event) {
                var reader = new FileReader();
                reader.onload = function() {
                    var output = document.querySelector('.profile-pic');
                    output.src = reader.result;
                };
                reader.readAsDataURL(event.target.files[0]);
            });

        });


        var inputElm = document.querySelector('#hobbies'),
            whitelist = [];
        $.get(apiUrl + '/24b55a78e8bd6d4740986c3b474a9ae2', function(response) {
            $.each(response.Data, function(key, item) {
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

        var mockAjax = (function mockAjax() {
            var timeout;
            return function(duration) {
                clearTimeout(timeout); // abort last request
                return new Promise(function(resolve, reject) {
                    timeout = setTimeout(resolve, duration || 700, whitelist)
                })
            }
        })()

        // tag added callback
        function onAddTag(e) {
            tagify.off('add', onAddTag) // exmaple of removing a custom Tagify event
        }


        // on character(s) added/removed (user is typing/deleting)
        function onInput(e) {
            tagify.whitelist = null; // reset current whitelist
            tagify.loading(true) // show the loader animation

            // get new whitelist from a delayed mocked request (Promise)
            mockAjax()
                .then(function(result) {
                    tagify.settings.whitelist = result.concat(tagify
                        .value) // add already-existing tags to the new whitelist array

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
            <li class="breadcrumb-item active">{{ lang('Edit Personal Data') }}</li>
        </ol>
    </nav>
    <div class="card">
        <div class="card-body">
            <div id="personal-data" class="content">
                <form id="form-personal-data" action="{{ api_url('edada5bb23f313fff2ef6e908ccf8061') }}" method="post">
                    @csrf
                    @method('put')
                    <div class="text-center">
                        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png')) }}"
                            alt="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png')) }}"
                            class="img-fluid profile-pic">
                        <input class="d-none" type="file" id="photo_url" name="photourl" accept="image/*">
                    </div>
                    <input type="hidden" name="identifynumber" value="{{ $personal->identify_number }}">
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Identity Card or Passport') }} <span
                                class="text-danger">*</span></label>
                        <input type="number" class="form-control" value="{{ $personal->employee_identity_number }}"
                            name="identitycardnumber" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ $personal->fullname }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Place & Date of Birth') }} <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <input class="form-control" type="text" name="birthplace"
                                value="{{ $personal->birthplace }}" />
                            <input class="form-control" type="date" name="birthdate"
                                value="{{ date('Y-m-d', strtotime($personal->birthdate)) }}" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="row">
                            <div class="col">
                                <label class="form-label">{{ lang('Blood Type') }} <span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" name="bloodtype" id="bloodType">
                                    @if ($personal->blood_type)
                                        <option value="{{ $personal->blood_type }}" selected>{{ $personal->blood_type }}
                                        </option>
                                    @endif
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label">{{ lang('Rhesus') }} <span class="text-danger">*</span></label>
                                <select class="form-select select2" name="rhesustype" id="rhesusType">
                                    @if ($personal->blood_rhesus_type)
                                        <option value="{{ $personal->blood_rhesus_type }}" selected>
                                            {{ $personal->blood_rhesus_type }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Gender') }} <span class="text-danger">*</span></label>
                        <select class="form-select select2" name="gender" id="gender">
                            @if ($personal->genderid)
                                <option value="{{ $personal->genderid }}" selected>{{ $personal->gender }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Religion') }} <span class="text-danger">*</span></label>
                        <select class="form-select select2" name="religion" id="religion">
                            @if ($personal->religion)
                                <option value="{{ $personal->id }}" selected>{{ $personal->religion }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="row">
                            <div class="col">
                                <label class="form-label">{{ lang('Height') . ' (cm)' }}</label>
                                <input class="form-control" type="number" name="height" value="{{ $personal->height }}">
                            </div>
                            <div class="col">
                                <label class="form-label">{{ lang('Weight') . ' (Kg)' }}</label>
                                <input class="form-control" type="number" name="weight"
                                    value="{{ $personal->weight }}">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Nationality') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="" id="nationality" multiple>
                            @foreach ($nationality as $item)
                                <option value="{{ $item->nationality_id }}" selected>{{ $item->nationality_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Ethnic') }}</label>
                        <select class="form-select" name="" id="ethnicGroup" multiple>
                            @foreach ($ethics as $item)
                                <option value="{{ $item->ethnic_group_id }}" selected>{{ $item->ethnic_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Hobby') }}</label>
                        <input type="text" name="hobbies" class="form-control" id="hobbies">
                    </div>
                    {{-- KTP --}}
                    {{-- <span>{{ lang('ID Card Document') }} <span class="text-danger">*</span></span>
        <hr class="mt-0">
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Number') }}</label>
              <input type="number" class="form-control" name="taxidnumber" value="{{ $id_card->letter_number }}" readonly>
            </div>
          </div>
          <div class="col">
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Date') }}</label>
              <input type="date" class="form-control" value="{{ date('Y-m-d', strtotime($id_card->document_date)) }}">
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="far fa-question-circle" data-bs-toggle="tooltip" title="{{ lang('Document formats are jpg, jpeg, png, pdf and the maximum size per document is 2MB') }}"></i></label>
          <div class="input-group">
            <input type="file" class="form-control">
            <a class="btn btn-outline-secondary" href="{{ $id_card->url }}" data-bs-toggle="tooltip" title="previous upload" data-fancybox><i class="fas fa-file"></i></a>
          </div>
        </div> --}}
                    {{-- NPWP --}}
                    {{-- <span>{{ lang('Taxpayer ID Document') }} <span class="text-danger">*</span></span>
        <hr class="mt-0">
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Number') }}</label>
              <input type="number" class="form-control" value="{{ $tax_card->letter_number }}">
            </div>
          </div>
          <div class="col">
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Date') }}</label>
              <input type="date" class="form-control" value="{{ date('Y-m-d', strtotime($tax_card->document_date)) }}">
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="far fa-question-circle" data-bs-toggle="tooltip" title="{{ lang('Document formats are jpg, jpeg, png, pdf and the maximum size per document is 2MB') }}"></i></label>
          <div class="input-group">
            <input type="file" class="form-control">
            <a class="btn btn-outline-secondary" href="{{ $id_card->url }}" data-bs-toggle="tooltip" title="{{ lang('previous upload') }}" data-fancybox><i class="fas fa-file"></i></a>
          </div>
        </div> --}}
                    {{-- BPJS Kesehatan --}}
                    {{-- <span>{{ lang('Document BPJS Health') }} <span class="text-danger">*</span></span>
        <hr class="mt-0">
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Number') }}</label>
              <input type="number" class="form-control" name="healthinsurancenumber" value="{{ $health_card->letter_number }}" readonly>
            </div>
          </div>
          <div class="col">
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Date') }}</label>
              <input type="date" class="form-control" value="{{ date('Y-m-d', strtotime($health_card->document_date)) }}">
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="far fa-question-circle" data-bs-toggle="tooltip" title="{{ lang('Document formats are jpg, jpeg, png, pdf and the maximum size per document is 2MB') }}"></i></label>
          <div class="input-group">
            <input type="file" class="form-control">
            <a class="btn btn-outline-secondary" href="{{ $health_card->url }}" data-bs-toggle="tooltip" title="previous upload" data-fancybox><i class="fas fa-file"></i></a>
          </div>
        </div> --}}
                    {{-- bpjs ketenagakerjaan --}}
                    {{-- <span>{{ lang('Document BPJS Insurance') }} <span class="text-danger">*</span></span>
        <hr class="mt-0">
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Number') }}</label>
              <input type="number" class="form-control" name="employmentinsurancenumber" value="{{ $health_emp_card->letter_number }}" readonly>
            </div>
          </div>
          <div class="col">
            <div class="mb-3">
              <label class="form-label">{{ lang('Document Date') }}</label>
              <input type="date" class="form-control" value="{{ date('Y-m-d', strtotime($health_emp_card->document_date)) }}">
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">{{ lang('Upload Evidance') }} <i class="far fa-question-circle" data-bs-toggle="tooltip" title="{{ lang('Document formats are jpg, jpeg, png, pdf and the maximum size per document is 2MB') }}"></i></label>
          <div class="input-group">
            <input type="file" class="form-control">
            <a class="btn btn-outline-secondary" href="{{ $health_emp_card->url }}" data-bs-toggle="tooltip" title="previous upload" data-fancybox><i class="fas fa-file"></i></a>
          </div>
        </div> --}}
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Work Start Date') }}</label>
                        <input class="form-control" type="date" name="workstartdate"
                            value="{{ date('Y-m-d', strtotime($personal->work_start_date)) }}" readonly />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ lang('Status Active') }}</label>
                        <select class="form-select" name="active_status" disabled>
                            <option value="" {{ $personal->active_status == null ? 'selected' : '' }}>Select
                            </option>
                            <option value="1" {{ $personal->active_status == 1 ? 'selected' : '' }}>YES</option>
                            <option value="0" {{ $personal->active_status == 0 ? 'selected' : '' }}>NO</option>
                        </select>
                    </div>
                    <div class="text-center">
                        <a class="btn btn-danger" href="{{ route('employee-data.personal') }}">{{ lang('Back') }}</a>
                        <button class="btn btn-warning" type="submit">{{ lang('Submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
