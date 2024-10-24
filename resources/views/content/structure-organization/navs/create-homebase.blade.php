<form id="form-homebase" method="post">
  @csrf
  <input type="hidden" name="homebasestatus" id="homebaseHomebaseStatus">
  <input type="hidden" name="docid" id="homebaseDocumentId">
  <input type="hidden" class="position-history-id" name="positionhistoryid">
  <input type="hidden" name="employeeidentitynumber" class="employee-identity">
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="homebasePositionCategory"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="homebasePosition" name="positionid"></select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" id="homebaseWorkLocationName" type="text" readonly>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="homebaseStartdate">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <label class="form-label align-content-center">{{ lang('Evidance Upload') }}</label>
    <button class="btn btn-sm btn-success evidance-btn" data-bs-toggle="modal" data-bs-target="#homebaseEvidanceModal" type="button">add file</button>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Active Status') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="homebaseActiveStatus" name="activestatus">
      <option value="0">{{ lang('NO') }}</option>
      <option value="1">{{ lang('YES') }}</option>
    </select>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success btn-homebase" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
