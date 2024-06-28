<form id="form-structural" method="post">
  @csrf
  <input type="hidden" name="docid" id="strukturalDocumentId">
  <input type="hidden" class="position-history-id" name="positionhistoryid">
  <input type="hidden" name="employeeidentitynumber" class="employee-identity">
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="struktural-category"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="struktural-position" name="positionid"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" type="text" id="struktural-work-location" disabled>
  </div>
  <div class="d-inline-flex">
    <div class="mb-3 me-4">
      <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
      <input class="form-control" type="date" name="startdate" id="strukturalStartdate">
    </div>
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <label class="form-label align-content-center">{{ lang('Evidance Upload') }}</label>
    <button class="btn btn-sm btn-success evidance-struktural-btn" data-bs-toggle="modal" data-bs-target="#strukturalEvidanceModal" type="button">add file</button>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success btn-struktural" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
