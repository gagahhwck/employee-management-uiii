<div class="modal fade" id="classificationEvidanceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="title-evidClassfi"></h5>
          <button type="button" class="btn-close-evid-class btn-close"></button>
        </div>
        <form id="formEvidanceClassifiction">
          @csrf
          <input type="hidden" id="methodEvidClassification">
          <div class="modal-body">
            <input type="hidden" name="employeeidentitynumber" id="classificationEvidanceIdentity" value="{{ $personal->employee_identity_number }}">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="classificationEvidanceTitle" placeholder="{{ lang('EVIDANCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="classificationEvidanceNumber" placeholder="{{ lang('EVIDANCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="classificationEvidanceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="classificationEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="classificationEvidanceFile">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Description') }} <span class="text-danger">*</span></label>
                  <textarea class="form-control" name="desc" id="classificationEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
            <div class="text-center">
              <button class="btn btn-sm btn-evid-classfi-submit" type="submit"></button>
            </div>
          </div>
        </form>
      </div>
  </div>
</div>
