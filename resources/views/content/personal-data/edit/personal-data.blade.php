<div id="personal-data" class="content">
  <form id="form-personal-data" action="{{ api_url('/edada5bb23f313fff2ef6e908ccf8061') }}" method="post">
    @method('put')
    @csrf
    <div class="text-center">
      <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      <div class="form-group">
        <label for="imageUpload" class="custom-file-label">{{ lang('Choose Image') }}</label>
        <input class="custom-file-input" type="file" id="imageUpload" name="attachments[0][file]" accept="image/*">
        <input type="hidden" name="attachments[0][name]" value="photo_url">
        <input type="hidden" name="attachments[0][path]" value="/ema/photos">
      </div>
    </div>
    <input type="hidden" name="identifynumber" value="{{ $personal->identify_number }}">
    <div class="mb-3">
      <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
      <input type="number" class="form-control" value="{{ $personal->employee_identity_number }}" name="identitycardnumber" readonly>
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
      <input type="text" class="form-control" name="name" value="{{ $personal->name }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Place & Date of Birth') }} <span class="text-danger">*</span></label>
      <div class="input-group">
        <input class="form-control" type="text" name="birthplace" value="{{ $personal->birthplace }}"/>
        <input class="form-control" type="date" name="birthdate" value="{{ date('Y-m-d', strtotime($personal->birthdate)) }}"/>
      </div>
    </div>
    <div class="mb-3">
      <div class="row">
        <div class="col">
          <label class="form-label">{{ lang('Blood Type') }} <span class="text-danger">*</span></label>
          <select class="form-select select2" name="bloodtype" id="bloodType">
            @if ($personal->blood_type)
              <option value="{{ $personal->blood_type }}" selected>{{ $personal->blood_type }}</option>
            @endif
          </select>
        </div>
        <div class="col">
          <label class="form-label">{{ lang('Rhesus') }} <span class="text-danger">*</span></label>
          <select class="form-select select2" name="rhesustype" id="rhesusType">
            @if ($personal->blood_rhesus_type)
              <option value="{{ $personal->blood_rhesus_type }}" selected>{{ $personal->blood_rhesus_type }}</option>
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
          <label class="form-label">{{ lang('Weight'). ' (Kg)' }}</label>
          <input class="form-control" type="number" name="weight" value="{{ $personal->weight }}">
        </div>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Nationality') }} <span class="text-danger">*</span></label>
      <select class="form-select" name="" id="nationality" multiple>
        @foreach ($nationality as $item)
          <option value="{{ $item->nationality_id }}" selected>{{ $item->nationality_name }}</option>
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
    <span>{{ lang('ID Card Document') }} <span class="text-danger">*</span></span>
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
    </div>
    {{-- NPWP --}}
    <span>{{ lang('Taxpayer ID Document') }} <span class="text-danger">*</span></span>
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
    </div>
    <span>{{ lang('Document BPJS Health') }} <span class="text-danger">*</span></span>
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
    </div>
    {{-- bpjs ketenagakerjaan --}}
    <span>{{ lang('Document BPJS Insurance') }} <span class="text-danger">*</span></span>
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
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Work Start Date') }}</label>
      <input class="form-control" type="date" name="workstartdate" value="{{ date('Y-m-d', strtotime($personal->work_start_date)) }}" readonly/>
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Status Active') }}</label>
      <select class="form-select" name="active_status" disabled>
        <option value="" {{ $personal->active_status == null ? 'selected' : '' }}>Select</option>
        <option value="1" {{ $personal->active_status == 1 ? 'selected' : '' }}>YES</option>
        <option value="0" {{ $personal->active_status == 0 ? 'selected' : '' }}>NO</option>
      </select>
    </div>
    <div class="text-center">
      <a class="btn btn-danger" href="{{ route('employee-data.personal') }}">{{ lang('Back') }}</a>
      <button class="btn btn-success" type="submit" disabled>{{ lang('Next') }}</button>
    </div>
  </form>
</div>
