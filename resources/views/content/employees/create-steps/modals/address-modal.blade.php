<div class="modal fade" id="addressModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-address"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <div class="modal-body">
            <form id="form-address">
                @csrf
                <input type="hidden" id="methodAddress">
                <input type="hidden" id="endpointAddress">
                <input type="hidden" id="idAddress" name="id">
                <input type="hidden" name="employeeidentitynumber" id="employeeIdentityNumber">
                <div class="mb-3">
                    <label class="form-label">{{ lang('Address Type') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="addresstypeid" id="addressType"></select>
                    <span class="invalid-feedback"></span>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ lang('Postal Address') }} <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="address" id="address" oninput="this.value = this.value.toUpperCase()"></textarea>
                    <span class="invalid-feedback"></span>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ lang('Country') }} <span class="text-danger">*</span></label>
                    <select class="form-select" id="country"></select>
                    <span class="invalid-feedback"></span>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Province') }} <span class="text-danger">*</span></label>
                  <select class="form-select" id="province"></select>
                  <span class="invalid-feedback"></span>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('City') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="cityregionid" id="city"></select>
                  <span class="invalid-feedback"></span>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Postal Code') }} <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="postalcode" id="postalCode">
                  <span class="invalid-feedback"></span>
                </div>
                <div class="text-end">
                    <button class="btn" id="button-address" type="submit"></button>
                    <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
                </div>
            </form>
          </div>
      </div>
  </div>
</div>
