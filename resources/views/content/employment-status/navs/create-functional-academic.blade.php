<form id="form-homebase" method="post">
  @csrf
  <input type="hidden" name="docid" id="funcAcademicDocumentId">
  <input type="hidden" name="employeeidentitynumber" class="employeeIdentityNumber">
  <div class="mb-3">
    <label class="form-label">{{ lang('Functional Category') }} <span class="text-danger">*</span></label>
    <select class="form-select">
      <option value="">asisten ahli</option>
      <option value="">lektor</option>
      <option value="">lektor kepala</option>
      <option value="">profesor</option>
    </select>
  </div>
  <div class="row">
    <div class="col-md-6 col-lg-12">
      <div class="mb-3">
        <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
        <input class="form-control" type="date" value="{{ date('Y-m-d') }}">
      </div>
    </div>
    <div class="col-md-6 col-lg-12">
      <div class="mb-3">
        <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
        <input class="form-control" type="date">
      </div>
    </div>
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <label class="form-label align-content-center">{{ lang('Evidance Upload') }}</label>
    <button class="btn btn-sm btn-success evidance-btn" data-bs-toggle="modal" data-bs-target="#funcAcademicEvidanceModal" type="button">add file</button>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success btn-homebase" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
