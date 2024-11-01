<div class="modal fade" id="functionalModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-functional"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formFunctionalEmployee" method="post">
        @csrf
        <div class="modal-body">
          <input type="text" id="endpointFunctional" placeholder="endpoint">
          <input type="text" id="endpointFunctionalDocument" placeholder="endpoint Document">
          <input type="text" id="endpointFunctionalMapping" placeholder="endpoint mapping">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="functionalName" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="employeeidentifynumber" id="functionalNrp" readonly>
                <input type="hidden" name="employeeidentitynumber" id="functionalIdentity">
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Functional Position') }}</label>
            <select class="form-select" name="employmentrankid" id="functionalPosition"></select>
          </div>
          <div class="mb-2 d-flex justify-content-between">
            <label class="form-label">{{ lang('Evidance Upload') }}</label>
            <a class="evidance-functional d-none" href="" data-fancybox><i class="text-info fa-solid fa-cloud-arrow-down"></i></a>
              <button class="btn btn-success btn-sm add-evid-inpass-btn" data-bs-toggle="modal" data-bs-target="#functionalEvidanceModal" type="button">add file</button>
          </div>
          <div class="row">
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('Start Date') }}</label>
              <input class="form-control" type="date" name="startdate" id="functionalStartDate">
            </div>
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('End Date') }}</label>
              <input class="form-control" type="date" name="enddate" id="functionalEndDate" readonly>
            </div>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
            <button class="btn btn-sm" id="btn-submit-functional" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
