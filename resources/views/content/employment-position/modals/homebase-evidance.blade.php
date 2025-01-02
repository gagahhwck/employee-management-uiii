<div class="modal fade" id="homebaseEvidanceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-homebase">{{ lang('Add Homebase') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formEvidanceHomebase">
          @csrf
          <div class="modal-body">
            <input type="hidden" class="employee-nrp" name="employeeidentitynumber" id="homebaseEvidanceEmployeeIdentify">
            <input type="hidden" id="homebaseEvidanceId" name="id">
            <input type="hidden" id="homebaseEvidancePositionHistoryId" name="positionhistoryid">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="homebaseEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="homebaseEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="homebaseEvidanceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="homebaseEvidanceDate">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input class="form-control" type="file" name="url" id="homebaseEvidanceFile">
                    <a class="btn btn-primary d-none" href="" id="homebaseEvidence" data-fancybox><i class="fa-solid fa-file"></i></a>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Description') }}</label>
                  <textarea class="form-control" name="desc" id="homebaseEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-sm btn-primary" id="submit-homebase" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>
