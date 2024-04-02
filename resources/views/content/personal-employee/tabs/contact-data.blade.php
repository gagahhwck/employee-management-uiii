<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-baseline">
      <div>
          <h5>
              {{ lang('Address') }}
          </h5>
      </div>
      <div>
        <form>
          <div class="input-group">
              <input type="text" class="form-control" name="q" placeholder="Search"
                  value="{{ request()->q }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-primary add-address" type="button" data-action="{{ api_url('d67caa8b9c91f3c21b33455cc8418137') }}" data-id="{{ $personal->employee_identity_number }}" data-bs-toggle="offcanvas" data-bs-target="#canvasAddress"><i class="fas fa-plus"></i>{{ lang('Add') }}</button>
          </div>
        </form>
      </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
      <table class="table">
          <thead class="table-dark">
              <tr>
                  <th>{{ lang('Address Type') }}</th>
                  <th>{{ lang('Postal Adress') }}</th>
                  <th>{{ lang('City') }}</th>
                  <th>{{ lang('Postal Code') }}</th>
                  <th>{{ lang('Active Status') }}</th>
              </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @foreach ($addresses as $item)
            <tr>
              <td>{{ $item->address_type_name }}</td>
              <td>{{ $item->address }}</td>
              <td>{{ $item->city_region_name }}</td>
              <td>{{ $item->postal_code }}</td>
              <td class="text-center">{!! $item->active_status == '1' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
            </tr>
            @endforeach
          </tbody>
      </table>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Employee Contacts and Social Media') }}
        </h5>
    </div>
    <div>
      <form>
        <div class="input-group">
            <input type="text" class="form-control" name="q" placeholder="Search"
                value="{{ request()->q }}">
              <button class="btn btn-outline-secondary" type="submit">
                  <i class="fas fa-search"></i>
              </button>
              <button class="btn btn-primary add-contact" type="button" data-action="{{ api_url('d67caa8b9c91f3c21b33455cc8418137') }}" data-id="{{ $personal->employee_identity_number }}" data-bs-toggle="offcanvas" data-bs-target="#canvasContactSocial"><i class="fas fa-plus"></i>{{ lang('Add') }}</button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <div class="table-responsive">
      <table class="table">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Contact Type') }}</th>
                <th>{{ lang('Priority') }}</th>
                <th>{{ lang('Description') }}</th>
                <th>{{ lang('Active Status') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @foreach ($contacts as $data)
          <tr>
            <td>{{ $data->contacttype }}</td>
            <td>{{ $data->priority }}</td>
            <td>{{ $data->account_value }}</td>
            <td class="text-center">{!! $data->active_status == 'Y' ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Address --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="canvasAddress" aria-labelledby="canvasAddressLabel">
  <div class="offcanvas-header">
    <h5 id="canvasAddressLabel" class="offcanvas-title"></h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0">
    <form id="form-address">
      @csrf
      @method('post')
      <input type="hidden" id="id" name="employeeidentitynumber">
      <div class="mb-3">
        <label class="form-label">{{ lang('Address Type') }} <span class="text-danger">*</span></label>
        <select class="form-select" name="addresstypeid" id="addressType" required></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Postal Address') }} <span class="text-danger">*</span></label>
        <textarea class="form-control" name="address" id="" cols="30" rows="5" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Country') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="country" required></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Province') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="province" required></select>
      </div>
      <div class="mb-3">
      <label class="form-label">{{ lang('City') }} <span class="text-danger">*</span></label>
      <select class="form-select" name="cityregionid" id="city" required></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Postal Code') }}</label>
        <input type="number" class="form-control" name="postalcode" >
      </div>
      <button type="submit" class="btn btn-primary mb-2 d-grid w-100">Submit</button>
    </form>
  </div>
</div>

{{-- Contact and social Media --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="canvasContactSocial" aria-labelledby="canvasContactSocialLabel">
  <div class="offcanvas-header">
    <h5 id="canvasContactSocialLabel" class="offcanvas-title"></h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0">
    <form id="form-contact">
      @csrf
      @method('post')
      <input type="hidden" id="id" name="employeeidentitynumber">
      <div class="mb-3">
        <label class="form-label">{{ lang('Contact Type') }} <span class="text-danger">*</span></label>
        <select class="form-select" name="contacttypeid" id="contactType" required></select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Contact Number') }} <span class="text-danger">*</span></label>
        <input type="number" class="form-control" name="accountvalue" >
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Account Name') }} <span class="text-danger">*</span></label>
        <input type="number" class="form-control" name="accountname" >
      </div>
      <button type="submit" class="btn btn-primary mb-2 d-grid w-100">Submit</button>
    </form>
  </div>
</div>

