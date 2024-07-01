<form id="form-personal-data" method="post">
  @csrf
  <div class="text-center">
    <img id="previewImage" src="{{ asset(Storage::url('noavatar.png')) }}" alt="{{ asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic mb-2">
    <div class="form-group">
        <label for="imageUpload" class="custom-file-label btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Maximum size 1MB">{{ lang('Choose Image') }}</label>
        <span class="text-danger">*</span>
        <input class="custom-file-input" type="file" id="imageUpload" name="photourl" accept="image/*" onchange="previewFile()">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
    <input type="number" class="form-control" name="identitycardnumber" id="identityCardNumber" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
    <input type="text" class="form-control" name="fullname" id="fullName" placeholder="{{ lang('fullname') }}" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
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
  <div class="id-card d-none">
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
      <input class="form-control" type="file" name="url" id="idCardFile" accept="image/jpeg, image/png, image/jpg">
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
      <input class="form-control" type="file" name="url" id="taxCardFile" accept="image/jpeg, image/png, image/jpg">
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
    <input class="form-control" type="date" name="documentdate" id="documentDateBpjs">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Upload Evidance') }} <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ lang('document format is jpeg, png and maximum size per document is 2MB') }}"></i></label>
    <input class="form-control" type="file" name="url" id="BpjsKesehatanFile" accept="image/jpeg, image/png, image/jpg">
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
    <input class="form-control" type="file" name="url" id="BpjsKetenagakerjaanFile" accept="image/jpeg, image/png, image/jpg">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="workstartdate" id="workStartDate">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Status Active') }}<span class="text-danger">*</span></label>
    <select class="form-select" name="activestatus" id="activeStatus">
      <option value="">Select</option>
      <option value="1">YES</option>
      <option value="0">NO</option>
    </select>
  </div>
  <div class="text-center pt-5">
    <a class="btn btn-sm btn-secondary" href="{{ route('employee-data.data-pegawai') }}">{{ lang('Close') }}</a>
    <button class="btn btn-sm btn-success" type="submit" id="btnSubmit">{{ lang('Submit') }}</button>
  </div>
</form>
