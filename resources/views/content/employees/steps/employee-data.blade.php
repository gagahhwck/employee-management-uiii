<form id="update-form-personal-data" method="post">
  @csrf
  <input type="hidden" id="personalUpdateMethod" value="PUT">
  <div class="text-center">
    <img id="previewImage" src="{{ $data->photo_url ? $data->photo_url : asset(Storage::url('noavatar.png')) }}" alt="{{ $data->photo_url ? $data->photo_url : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
    <div class="form-group">
        <label for="imageUpload" class="custom-file-label">{{ lang('Choose Image') }} <span class="text-danger" data-bs-toggle="tooltip" title="Maximum size 1MB">*</span></label>
        <input class="custom-file-input" type="file" id="imageUpload" name="photourl" accept="image/*" onchange="previewFile()">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
    <input type="number" class="form-control" name="identifynumber" id="identifyNumber" value="{{ $data->identifynumber }}">
    <input type="hidden" name="identitycardnumber" id="identityCardNumber" value="{{ $data->employee_identity_number }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
    <input type="text" class="form-control" name="name" id="fullName" placeholder="{{ lang('fullname') }}" autocomplete="off" value="{{ $data->name }}" oninput="this.value = this.value.toUpperCase()">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Place & Date of Birth') }} <span class="text-danger">*</span></label>
    <div class="input-group">
      <input class="form-control" type="text" name="birthplace" id="birthPlace" placeholder="{{ lang('birthplace') }}" value="{{ $data->birthplace }}" oninput="this.value = this.value.toUpperCase()"/>
      <input class="form-control" type="date" name="birthdate" id="birthDate" value="{{ date('Y-m-d', strtotime($data->birthdate)) }}"/>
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
      @if ($data->genderid)
        <option value="{{ $data->genderid }}" selected>{{ $data->gender }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Religion') }} <span class="text-danger">*</span></label>
    <select class="form-select select2" name="religion" id="religion">
      @if ($data->id)
        <option value="{{ $data->id }}" selected>{{ $data->religion }}</option>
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
    <select name="nationalityid" id="nationality" multiple></select>
  </div>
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
    <div class="input-group">
      <input class="form-control" type="file" name="url" id="idCardFile" accept="image/jpeg, image/png, image/jpg">
      <a class="btn btn-info btn-id-card d-none" href="" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
    </div>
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
    <div class="input-group">
      <input class="form-control" type="file" name="url" id="taxCardFile" accept="image/jpeg, image/png, image/jpg">
      <a class="btn btn-info btn-tax-card d-none" href="" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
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
    <input class="form-control" type="date" name="documentdate" id="docHealthInsurance">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
    <div class="input-group">
      <input class="form-control" type="file" name="url" id="BpjsKesehatanFile" accept="image/jpeg, image/png, image/jpg">
      <a class="btn btn-info d-none" id="healthInsuranceFile" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
    </div>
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
    <div class="input-group">
      <input class="form-control" type="file" name="url" id="BpjsKetenagakerjaanFile" accept="image/jpeg, image/png, image/jpg">
      <a class="btn btn-info d-none" id="bpjsKfile" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="workstartdate" id="workStartDate" value="{{ date('Y-m-d', strtotime($data->work_start_date )) }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Status Active') }}<span class="text-danger">*</span></label>
    <select class="form-select" name="activestatus" id="activeStatus">
      <option value="" {{ $data->active_status == null ? 'selected' : '' }}>Select</option>
      <option value="1" {{ $data->active_status == '1' ? 'selected' : '' }}>YES</option>
      <option value="0" {{ $data->active_status == '0' ? 'selected' : '' }}>NO</option>
    </select>
  </div>
  <div class="justify-content-center input-group pt-5">
    <a class="btn btn-sm btn-secondary" href="{{ route('employee-data.data-pegawai') }}">{{ lang('Close') }}</a>
    <button class="btn btn-sm btn-primary" type="submit" id="btnSubmit">{{ lang('Submit') }}</button>
    <a class="btn btn-sm btn-success" type="button" href="{{ route('data-pegawai.edit', $data->employee_identity_number).'?form-id=2' }}">{{ lang('Next') }}</a>
  </div>
</form>
