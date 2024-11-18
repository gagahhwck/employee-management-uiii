<form id="form-homebase" method="post">
  @csrf
  <input type="hidden" name="docid" id="homebaseDocumentId">
  <input type="hidden" id="prevPositionHistoryId" name="positionhistoryid">
  <input type="hidden" name="employeeidentitynumber" class="employeeIdentityNumber">
  <div class="mb-3">
    <label class="form-label">{{ lang('Functional Type') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="functionalType">
      <option value="">Select</option>
      <option value="1">jabatan fungsional keahlian</option>
      <option value="2">jabatan fungsional keterampilan</option>
    </select>
  </div>
  <div id="functionalSkill" class="d-none">
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Category') }} <span class="text-danger">*</span></label>
      <select class="form-select">
        <option value="">ahli pertama</option>
        <option value="">ahli muda</option>
        <option value="">ahli madya</option>
        <option value="">ahli utama</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
      <select class="form-select">
        <option value="">Auditor</option>
        <option value="">Arsiparis</option>
        <option value="">Pranata Keuangan</option>
        <option value="">SDM Aparatur</option>
      </select>
    </div>
  </div>
  <div id="functionalTalent" class="d-none">
    <div class="mb-3">
      <label class="form-label">{{ lang('Functional Position') }} <span class="text-danger">*</span></label>
      <select class="form-select">
        <option value="">Terampil</option>
        <option value="">Mahir</option>
        <option value="">Penyelia</option>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="homebaseStartdate" value="{{ date('Y-m-d') }}">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <label class="form-label align-content-center">{{ lang('Evidance Upload') }}</label>
    <button class="btn btn-sm btn-success evidance-btn" data-bs-toggle="modal" data-bs-target="#homebaseEvidanceModal" type="button">add file</button>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success btn-homebase" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
