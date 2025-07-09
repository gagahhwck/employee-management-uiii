<div class="modal fade" id="delegationDisabledModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Disabled').' '.lang('Delegation') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formDisabledDelegation">
          @csrf
          <input type="hidden" name="delegationhistoryid" id="delegationPositionHistoryId">
          <input type="hidden" name="employeeidentitynumber" id="delegationEmployeeIdentityNumber">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="enddate" id="delegationEndDate">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="delegationDisabledType"></select>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }}</label>
                  <input class="form-control" type="text" name="number" id="delegationEvidanceNumber" placeholder="{{ lang('EVIDENCE').' '.lang('NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="delegationEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="delegationEvidanceDisabled">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="delegationTitle" placeholder="{{ lang('TITLE') }}">
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Evidence Description') }}</label>
              <textarea class="form-control" name="desc" id="delegationEvidanceDesc" placeholder="{{ lang('DESCRIPTION') }}"></textarea>
            </div>
          </div>
          <div class="modal-footer justify-content-around">
            <button class="btn btn-primary btn-sm" type="submit">{{ lang('Submit') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>
