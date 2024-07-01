<div class="modal fade" id="martialModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-martial"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="form-martial-data">
          <div class="modal-body">
            @csrf
            <input type="hidden" name="employeeidentitynumber" id="employeeIdentityMarital">
            <input type="hidden" id="methodMarital">
            <input type="hidden" id="endpointMarital">
            <input type="hidden" name="id" id="employeeMaritalId">
            <div class="mb-3">
                <label class="form-label">{{ lang('Marital Status') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="maritalstatus" id="marriageStatusId"></select>
                <span class="invalid-feedback"></span>
            </div>
            <div id="spounse-name" class="mb-3 d-none">
              <label class="form-label">{{ lang('Spounse Name') }} <span class="text-danger">*</span></label>
              <select class="form-select" name="familyid" id="spounceNameMaritals"></select>
              <span class="invalid-feedback"></span>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Date') }}</label>
              <input class="form-control" type="date" name="maritalstatustime" id="maritalStatusTime">
              <span class="invalid-feedback"></span>
            </div>
            <div id="active-status" class="mb-3 d-none">
              <label class="form-label">{{ lang('Active Status') }}</label>
              <select class="form-control" name="activestatus" id="activeStatusMarital">
                <option value="1">{{ lang('YES') }}</option>
                <option value="0">{{ lang('NO') }}</option>
              </select>
              <span class="invalid-feedback"></span>
            </div>
            {{-- <span>{{ lang('Marriage Document') }}</span>
            <hr class="m-0">
            <div class="mb-2">
              <label class="form-label">{{ lang('Document Number') }}</label>
              <input class="form-control" type="text" name="letternumber" id="documentMarriageNumber" placeholder="{{ lang('Document Number') }}" oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Document Date') }}</label>
              <input class="form-control" type="date" name="documentdate" id="documentMarriageDate">
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Upload Evidance') }}</label>
              <div class="input-group">
                <input class="form-control" type="file" name="url" id="documentMarriageFile">
                <a class="btn btn-info d-none" id="marriageEvidanceUrl" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
              </div>
            </div>--}}
          </div>
          <div class="modal-footer">
            <button class="btn" id="button-martial" type="submit"></button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>
