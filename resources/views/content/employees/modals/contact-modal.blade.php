<div class="modal fade" id="contactModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-contact"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="form-contact">
              @csrf
              <input type="hidden" id="methodContact">
              <input type="hidden" id="endpointContact">
              <input type="hidden" name="id" id="idContact">
              <input type="hidden" name="employeeidentitynumber" id="employeeIdentityContact">
              <div class="mb-3">
                  <label class="form-label">{{ lang('Contact Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="contacttypeid" id="contactType"></select>
                  <span class="invalid-feedback"></span>
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Priority') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="mainprioritystatus" id="mainPriorityStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Main') }}</option>
                  <option value="0">{{ lang('Alternative') }}</option>
                </select>
                <span class="invalid-feedback"></span>
            </div>
              <div class="mb-3 d-none" id="input-name">
                <label class="form-label">{{ lang('Account Name') }} <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="text" class="form-control" name="accountvalue" id="accountValue">
                  <button class="btn btn-info d-none" id="btn-check-email" type="button" disabled>{{ lang('Check Email') }}</button>
                </div>
                <span class="invalid-feedback"></span>
              </div>
              <div class="text-end">
                  <button class="btn" id="button-contact" type="submit" disabled></button>
                  <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
              </div>
          </form>
        </div>
      </div>
  </div>
</div>
