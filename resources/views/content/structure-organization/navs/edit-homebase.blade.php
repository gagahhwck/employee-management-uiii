<form id="form-homebase" method="post">
  @csrf
  <input type="hidden" name="homebasestatus" id="homebaseHomebaseStatus" value="{{ $position->homebasestatus }}">
  <input type="hidden" name="docid" id="homebaseDocumentId">
  <input type="hidden" name="positionhistoryid" id="homebasePositionHistoryId" value="{{ $position->positionhistoryid }}">
  <input type="hidden" name="employeeidentitynumber" class="employee-identity" value="{{ $position->employeeidentitynumber }}">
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
    <input class="form-control" id="homebaseWorkLocationName" type="text" disabled>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="homebaseStartdate" value="{{ date('Y-m-d', strtotime($position->positionstartdate)) }}">
  </div>
  <div class="mb-3">
    <div class="d-flex justify-content-between">
      <label class="form-label">{{ lang('Evidance Upload') }}</label>
      <button class="btn btn-sm btn-success evidance-btn" data-bs-toggle="modal" data-bs-target="#homebaseEvidanceModal" type="button">{{ lang('Add file') }}</button>
    </div>
  </div>
  <div class="mb-3">
    <div class="row">
      @forelse ($position_doc as $item)
      <div class="col-md-4">
        <div class="card">
          <div class="card-header p-2 text-end edit-evidance-homebase">
            <button class="btn btn-sm btn-warning">
              <i class="fas fa-pen"></i>
            </button>
          </div>
          <div class="card-body">
            <div class="d-flex">
              <div class="align-content-center"><i class="fa-regular fa-2xl me-2 fa-file-lines"></i></div>
              <div>
                <a class="" href="#">{{ $item->docsubtypename }}</a>
                <small>{{ $item->docdesc }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>
      @empty
      <span>{{ lang('No Data Available') }}</span>
      @endforelse
    </div>
  </div>
  <div class="input-group justify-content-center">
    <button class="btn btn-sm btn-warning btn-homebase" type="submit">{{ lang('Update') }}</button>
    <button class="btn btn-sm btn-danger btn-disabled" type="button"><i class="fa-solid fa-ban"></i> {{ lang('Disabled Position') }}</button>
  </div>
</form>
