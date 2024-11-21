<form id="form-functional-academic" method="post">
  @csrf
  <input type="hidden" name="docid" id="funcAcademicDocumentId">
  <input type="hidden" id="prevFunctionalAcHistoryId" name="functionalhistoryid">
  <input type="hidden" name="employeeidentitynumber" class="employeeIdentityNumber">
  <div class="row">
    <div class="col-md-6">
      <div class="mb-3">
        <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="functional-ac-category"></select>
      </div>
    </div>
    <div class="col-md-6">
      <div class="mb-3">
        <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
        <select class="form-select" id="functionalAcPositionId" name="positionid"></select>
      </div>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Functional Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="functionalCategoryAcademic" name="functionalcategoryid"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="functionalAcStartDate" value="{{ date('Y-m-d') }}">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <label class="form-label align-content-center">{{ lang('Evidance Upload') }}</label>
    <button class="btn btn-sm btn-success" id="evidance-functional-ac-btn" data-bs-toggle="modal" data-bs-target="#functionalAcEvidanceModal" type="button">add file</button>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success disabled" id="btn-function-ac" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
