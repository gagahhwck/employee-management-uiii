<div class="modal fade" id="homebaseDisabledModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Disabled').' '.lang('Position').' '.lang('Form') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="form-homebase-disabled" method="post">
          @csrf
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" value="{{ date('Y-m-d') }}" name="enddate" id="homebaseEndDate">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="" id="homebaseEvidanceNumber" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidence Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="" id="homebaseEvidanceType"></select>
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
                    <a class="btn btn-secondary d-none" href="" id="homebaseEvidenceDoc" data-fancybox><i class="fa-solid fa-file"></i></a>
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
            <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-sm btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>
