<div class="modal fade" id="modalBank" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="title-bank"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="form-bank" method="post">
            @csrf
            <div class="modal-body">
              <input type="hidden" name="id" id="employee_bank_id">
              <input type="hidden" name="employeeidentitynumber" id="employeeIdentityBank">
              <input type="hidden" id="employeeNameBank">
              <input type="hidden" id="methodAccountBank">
              <input type="hidden" id="endpointAccountBank">
              <input type="hidden" id="bankDocumentId">
              <input type="hidden" id="permissionBank">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Bank Name') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="bankid" id="bankList"></select>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Owner Name') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="accountname" id="accountName" placeholder="{{ lang('Account Name') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Account Number') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="number" name="accountnumber" id="accountNumber" placeholder="{{ lang('Account Number') }}">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Is this the main account for institutional affairs') }}</label>
                    <select class="form-select" name="mainprioritystatus" id="mainPriority">
                      <option value="">Select</option>
                      <option value="1">Yes</option>
                      <option value="0">No</option>
                    </select>
                  </div>
                </div>
              </div>
              <span>{{ lang('Saving Account Document').' '.lang('Customer Data Page') }}</span>
              <hr class="m-0">
              <div class="mb-2">
                <label class="form-label">{{ lang('Document Number') }}</label>
                <input class="form-control" type="text" name="letternumber" id="DocumentNumber" placeholder="{{ lang('Document Number') }}" oninput="this.value = this.value.toUpperCase()">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Document Date') }}</label>
                <input class="form-control" type="date" name="documentdate" id="DocumentDate">
              </div>
              <div class="mb-3">
                <label class="form-label">{{ lang('Upload Evidance') }}</label>
                <div class="input-group">
                  <input class="form-control" type="file" name="url" id="DocumentFile">
                  <a class="btn btn-info d-none" id="AccountEvidanceUrl" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
                </div>
              </div>
            </div>
            <div class="modal-footer">
                <button class="btn" id="btn-bank" type="submit"></button>
                <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
            </div>
          </form>
        </div>
    </div>
</div>
