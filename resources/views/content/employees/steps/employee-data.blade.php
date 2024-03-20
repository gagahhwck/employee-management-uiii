<form id="form-employee-data" action="{{ api_url('/edada5bb23f313fff2ef6e908ccf8061') }}" method="post">
  @csrf
  @method('put')
  <div class="text-center">
    <img id="previewImage" src="{{ $data->photo_url ? $data->photo_url : asset(Storage::url('noavatar.png')) }}" alt="{{ asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
    <div class="form-group">
        <label for="imageUpload" class="custom-file-label">{{ lang('Choose Image') }}</label>
        <input class="custom-file-input" type="file" id="imageUpload" name="photourl" accept="image/*" onchange="previewFile()">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Identity Card or Passport') }} <span class="text-danger">*</span></label>
    <input type="number" class="form-control" name="identitycardnumber" value="{{ $data->employee_identity_number }}" placeholder="{{ lang('identity card number') }}" autofocus autocomplete="off">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Full Name') }} <span class="text-danger">*</span></label>
    <input type="text" class="form-control" name="name" placeholder="{{ lang('fullname') }}" value="{{ $data->fullname }}" autocomplete="off">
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
    <label class="form-label">{{ lang('Place & Date of Birth') }}</label>
    <div class="input-group">
      <input class="form-control" type="text" name="birthplace" placeholder="{{ lang('birthplace') }}" value="{{ $data->birthplace }}"/>
      <input class="form-control" type="date" name="birthdate" value="{{ date('d-m-Y', strtotime($data->birthdate)) }}"/>
    </div>
  </div>
  <div class="mb-3">
    <div class="row">
      <div class="col">
        <label class="form-label">{{ lang('Blood Type') }}</label>
        <select class="form-select select2" name="bloodtype" id="bloodType">
          @if ($data->blood_type)
            <option value="" selected>{{ $data->blood_type }}</option>
          @endif
        </select>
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
        <input class="form-control" type="number" name="height" value="{{ $data->height }}">
      </div>
      <div class="col">
        <label class="form-label">{{ lang('Weight'). ' (Kg)' }}</label>
        <input class="form-control" type="number" name="weight" value="{{ $data->weight }}">
      </div>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Nationality') }}</label>
    <input type="text" name="nationality" class="form-control" id="nationality">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Start Date') }}</label>
    <input class="form-control" type="date" name="workstartdate" value="{{ $data->work_start_date }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Status Active') }}</label>
    <select class="form-select" name="activestatus">
      <option value="" {{ $data->active_status == null ? 'selected' : '' }}>Select</option>
      <option value="1" {{ $data->active_status == 1 ? 'selected' : '' }}>YES</option>
      <option value="0" {{ $data->active_status == 0 ? 'selected' : '' }}>NO</option>
    </select>
  </div>
  <div class="text-center">
    <a class="btn btn-sm btn-outline-danger" href="{{ route('employee-data.data-pegawai') }}">Cancel</a>
    <button class="btn btn-sm btn-success" type="submit">next</button>
  </div>
</form>
