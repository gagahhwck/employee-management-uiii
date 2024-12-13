<form id="form-structural" method="post">
  @csrf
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
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="strukturalStartdate">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <div>
      <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
    </div>
    <div>
      <button class="btn btn-sm btn-success" type="button" disabled>add file</button>
    </div>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success disabled" id="btn-add-struktural" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
