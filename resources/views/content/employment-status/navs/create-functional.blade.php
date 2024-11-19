<form id="form-functional-employee" method="post">
  @csrf
  <input type="hidden" name="docid" id="functionalDocumentId">
  <input type="hidden" id="prevFunctionalHistoryId" name="functionalhistoryid">
  <input type="hidden" name="employeeidentitynumber" class="employeeIdentityNumber">
  <div class="mb-3">
    <label class="form-label">{{ lang('Functional Type') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="functionalType"></select>
  </div>
  <div id="functionalSkill" class="d-none">
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Category') }} <span class="text-danger">*</span></label>
      <select class="form-select" id="functionalCategoryEmployee"></select>
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
      <select class="form-select" id="functionalPositionSkill"></select>
    </div>
  </div>
  <div id="functionalTalent" class="d-none">
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
      <select class="form-select" id="functionalPositionTalent"></select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="functionalStartdate" value="{{ date('Y-m-d') }}">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <label class="form-label align-content-center">{{ lang('Evidance Upload') }}</label>
    <button class="btn btn-sm btn-success evidance-btn" data-bs-toggle="modal" data-bs-target="#functionalEvidanceModal" type="button">add file</button>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success btn-homebase" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
