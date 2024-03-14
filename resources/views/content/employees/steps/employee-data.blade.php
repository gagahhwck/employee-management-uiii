<form id="form-employee-data" action="{{ api_url('96b9ee5518d176d29048e326de47cc76') }}" method="post">
  @csrf
  <div class="text-center">
    <img id="previewImage" src="{{ asset(Storage::url('noavatar.png')) }}" alt="{{ asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
    <div class="form-group">
        <label for="imageUpload" class="custom-file-label">{{ lang('Choose Image') }}</label>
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
    <label class="form-label">{{ lang('Gender') }} <span class="text-danger">*</span></label>
    <select class="form-select select2" name="gender" id="gender"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Religion') }} <span class="text-danger">*</span></label>
    <select class="form-select select2" name="religion" id="religion"></select>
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
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Start Date') }}</label>
    <input class="form-control" type="date" name="workstartdate">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Status Active') }}</label>
    <select class="form-select" name="activestatus">
      <option value="">Select</option>
      <option value="1">YES</option>
      <option value="0">NO</option>
    </select>
  </div>
  <div class="text-center">
    <a class="btn btn-sm btn-outline-danger" href="{{ route('employee-data.data-pegawai') }}">Cancel</a>
    <button class="btn btn-sm btn-success" type="submit">next</button>
  </div>
</form>
