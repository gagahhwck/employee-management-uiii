<form id="form-functional-employee" method="post">
  @csrf
  <input type="hidden" name="docid" id="functionalDocumentId">
  <input type="hidden" id="prevFunctionalHistoryId" name="functionalhistoryid">
  <input type="hidden" name="employeeidentitynumber" class="employeeIdentityNumber">
  <div class="row">
    <div class="col-md-4">
      <div class="mb-3">
        <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="functional-category"></select>
      </div>
    </div>
    <div class="col-md-4">
      <div class="mb-3">
        <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="functionalPositionId" name="positionid"></select>
      </div>
    </div>
    <div class="col-md-4">
      <div class="mb-3">
        <label class="form-label">{{ lang('Work Location') }}</label>
        <input class="form-control" type="text" id="functional-work-location" disabled>
      </div>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Functional Type') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="functionalType" name="functionaltypeid"></select>
  </div>
  <div id="functionalSkill" class="d-none">
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Category') }} <span class="text-danger">*</span></label>
      <select class="form-select" id="functionalCategoryEmployee" name="functionalcategoryid"></select>
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
      <select class="form-select" id="functionalPositionSkill" name="functionalid"></select>
    </div>
  </div>
  <div id="functionalTalent" class="d-none">
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
      <select class="form-select" id="functionalPositionTalent" name="functionalid"></select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="functionalStartdate" value="{{ date('Y-m-d') }}">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <label class="form-label align-content-center">{{ lang('Evidance Upload') }}</label>
    <button class="btn btn-sm btn-success" id="evidance-functional-btn" data-bs-toggle="modal" data-bs-target="#functionalEvidanceModal" type="button">add file</button>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success disabled" id="btn-add-functional" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
