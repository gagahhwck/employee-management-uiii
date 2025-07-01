<form id="form-personal-data" method="post">
  @csrf
  <div class="text-center">
    <img id="previewImage" src="{{ $data->photo_url ? $data->photo_url : asset(Storage::url('noavatar.png')) }}" alt="{{ $data->photo_url ? $data->photo_url : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic" data-fancybox>
    <div class="form-group">
        <label for="imageUpload" class="custom-file-label">{{ lang('Choose Image') }} <span class="text-danger" data-bs-toggle="tooltip" title="Maximum size 1MB">*</span></label>
        <input class="custom-file-input" type="file" id="imageUpload" name="photourl" accept="image/*" onchange="previewFile()">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
    <input type="number" class="form-control" name="identitycardnumber" id="IdentityCardNumber" value="{{ $data->identity_card_number }}" readonly>
    <input type="hidden" name="identifynumber" id="identifyNumber" value="{{ $data->identify_number }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
    <input type="text" class="form-control" name="name" id="fullName" placeholder="{{ lang('fullname') }}" autocomplete="off" value="{{ $data->fullname }}" oninput="this.value = this.value.toUpperCase()">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Place & Date of Birth') }} <span class="text-danger">*</span></label>
    <div class="input-group">
      <input class="form-control" type="text" name="birthplace" id="birthPlace" placeholder="{{ lang('birthplace') }}" value="{{ $data->birth_place }}" oninput="this.value = this.value.toUpperCase()"/>
      <input class="form-control" type="date" name="birthdate" id="birthDate" value="{{ $data->birth_date ? date('Y-m-d', strtotime($data->birth_date)) : '' }}"/>
    </div>
  </div>
  <div class="mb-3">
    <div class="row">
      <div class="col">
        <label class="form-label">{{ lang('Blood Type') }}</label>
        <select class="form-select select2" name="bloodtype" id="bloodType">
          @if ($data->blood_type)
            <option value="{{ $data->blood_type }}" selected>{{ $data->blood_type }}</option>
          @endif
        </select>
      </div>
      <div class="col">
        <label class="form-label">{{ lang('Rhesus') }}</label>
        <select class="form-select select2" name="rhesustype" id="rhesusType">
          @if ($data->blood_rhesus_type)
            <option value="{{ $data->blood_rhesus_type }}" selected>{{ $data->blood_rhesus_type }}</option>
          @endif
        </select>
      </div>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Gender') }} <span class="text-danger">*</span></label>
    <select class="form-select select2" name="gender" id="gender">
      @if ($data->gender)
        <option value="{{ $data->gender->id }}" selected>{{ $data->gender->gender }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Religion') }} <span class="text-danger">*</span></label>
    <select class="form-select select2" name="religion" id="religion">
      @if ($data->religion)
        <option value="{{ $data->religion->id }}" selected>{{ $data->religion->religion }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <div class="row">
      <div class="col">
        <label class="form-label">{{ lang('Height') . ' (cm)' }}</label>
        <input class="form-control" type="number" name="height" id="height" value="{{ $data->height }}">
      </div>
      <div class="col">
        <label class="form-label">{{ lang('Weight'). ' (Kg)' }}</label>
        <input class="form-control" type="number" name="weight" id="weight" value="{{ $data->weight }}">
      </div>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Nationality') }}</label>
    <select name="nationalityid" id="nationality" multiple>
      @if ($data->mapping_nationality)
        @foreach ($data->mapping_nationality as $nationality)
          <option value="{{ $nationality->nationality->id }}" selected>{{ $nationality->nationality->nationality }}</option>
        @endforeach
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Hobby') }}</label>
    <select name="hobbyid" id="hobby" multiple>
      @if ($data->mapping_hobby)
        @foreach ($data->mapping_hobby as $hobby)
          <option value="{{ $hobby->hobby->id }}" selected>{{ $hobby->hobby->name }}</option>
        @endforeach
      @endif
    </select>
  </div>

  <div class="border border-dark rounded p-2 mb-3">
    <span class="fw-bold">{{ lang('ID Card Document') }}</span>
    <input type="hidden" id="identityCardId" value="{{ $data->id_card_doc->document->id ?? '' }}">
    <hr class="m-0">
    <div class="mb-3">
      <label class="form-label">{{ lang('Document Number') }}</label>
      <input class="form-control" type="text" name="idcardnumber" id="idCardNumber" value="{{ $data->id_card_doc->document->letter_number ?? '' }}" readonly>
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Document Date') }}</label>
      <input class="form-control" type="date" name="documentdate" id="documentDateIdCard" value="{{ $data->id_card_doc && $data->id_card_doc->document ? date('Y-m-d', strtotime($data->id_card_doc->document->document_date)) : '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
      <div class="input-group">
        <input class="form-control" type="file" name="url" id="idCardFile" accept="image/jpeg, image/png, image/jpg">
        <a class="btn btn-info btn-id-card {{ $data->id_card_doc && $data->id_card_doc->document ? '' : 'd-none' }}" href="{{ $data->id_card_doc->document->url ?? '' }}" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
      </div>
    </div>
  </div>

  <div class="border border-dark rounded p-2 mb-3">
    <span class="fw-bold">{{ lang('Tax Card Document') }}</span>
    <input type="hidden" id="taxCardId" value="{{ $data->tax_card_doc->document->id ?? '' }}">
    <hr class="m-0">
    <div class="mb-3">
      <label class="form-label">{{ lang('Document Number') }}</label>
      <input class="form-control" type="text" name="taxcardnumber" id="taxCardNumber" value="{{ $data->tax_card_doc->document->letter_number ?? '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Document Date') }}</label>
      <input class="form-control" type="date" name="documentdate" id="documentDateTaxCard" value="{{ $data->tax_card_doc && $data->tax_card_doc->document ? date('Y-m-d', strtotime($data->tax_card_doc->document->document_date)) : '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
      <div class="input-group">
        <input class="form-control" type="file" name="url" id="taxCardFile" accept="image/jpeg, image/png, image/jpg">
        <a class="btn btn-info btn-tax-card {{ $data->tax_card_doc && $data->tax_card_doc->document ? '' : 'd-none' }}" href="{{ $data->tax_card_doc->document->url ?? '' }}" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
      </div>
    </div>
  </div>

  <div class="border border-dark rounded p-2 mb-3">
    <span class="fw-bold">{{ lang('Health Insurance (BPJS) Document') }}</span>
    <input type="hidden" id="healthInsuranceId" value="{{ $data->insurance_card_doc->document->id ?? '' }}">
    <hr class="m-0">
    <div class="mb-3">
      <label class="form-label">{{ lang('Document Number') }}</label>
      <input class="form-control" type="text" name="healthinsurancenumber" id="healthInsuranceNumber" value="{{ $data->insurance_card_doc->document->letter_number ?? '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Document Date') }}</label>
      <input class="form-control" type="date" name="documentdate" id="docHealthInsurance" value="{{ $data->insurance_card_doc && $data->insurance_card_doc->document ? date('Y-m-d', strtotime($data->insurance_card_doc->document->document_date)) : '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
      <div class="input-group">
        <input class="form-control" type="file" name="url" id="BpjsKesehatanFile" accept="image/jpeg, image/png, image/jpg">
        <a class="btn btn-info {{ $data->insurance_card_doc && $data->insurance_card_doc->document ? '' : 'd-none' }}" href="{{ $data->insurance_card_doc->document->url ?? '' }}" id="healthInsuranceFile" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
      </div>
    </div>
  </div>

  <div class="border border-dark rounded p-2 mb-3">
    <span class="fw-bold">{{ lang('Employment Insurance (BPJS) Document') }}</span>
    <input type="hidden" id="employeeInsuranceId" value="{{ $data->employment_ins_card_doc->document->id ?? '' }}">
    <hr class="m-0">
    <div class="mb-3">
      <label class="form-label">{{ lang('Document Number') }}</label>
      <input class="form-control" type="text" name="employmentinsurancenumber" id="employmentInsuranceNumber" value="{{ $data->employment_ins_card_doc->document->letter_number ?? '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Document Date') }}</label>
      <input class="form-control" type="date" name="documentdate" id="documentDateBpjsK" value="{{ $data->employment_ins_card_doc && $data->employment_ins_card_doc->document ? date('Y-m-d', strtotime($data->employment_ins_card_doc->document->document_date)) : '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
      <div class="input-group">
        <input class="form-control" type="file" name="url" id="BpjsKetenagakerjaanFile" accept="image/jpeg, image/png, image/jpg">
        <a class="btn btn-info {{ $data->employment_ins_card_doc && $data->employment_ins_card_doc->document ? '' : 'd-none' }}" href="{{ $data->employment_ins_card_doc->document->url ?? '' }}" id="bpjsKfile" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
      </div>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">{{ lang('Work Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="workstartdate" id="workStartDate" value="{{ $data->work_start_date ? date('Y-m-d', strtotime($data->work_start_date )) : '' }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Status Active') }}<span class="text-danger">*</span></label>
    <select class="form-select" name="activestatus" id="activeStatus">
      <option value="" {{ $data->active_status == null ? 'selected' : '' }}>Select</option>
      <option value="1" {{ $data->active_status == '1' ? 'selected' : '' }}>YES</option>
      <option value="0" {{ $data->active_status == '0' ? 'selected' : '' }}>NO</option>
    </select>
  </div>
  <div class="text-center">
    <a class="btn btn-sm btn-secondary" href="{{ route('employee-data.personal') }}">{{ lang('Close') }}</a>
    <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
    <button class="btn btn-sm btn-primary btn-next" type="button" data-identity="{{ $data->identity_card_number }}" data-id="2">{{ lang('Next') }}</button>
  </div>
</form>
