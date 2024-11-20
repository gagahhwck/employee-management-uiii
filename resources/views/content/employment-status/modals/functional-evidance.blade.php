<div class="modal fade" id="functionalEvidanceModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-functional"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formFunctionalEmployee" method="post">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="employmentfunctionhistoryid" id="employmentFunctionHistoryId">
          <input type="hidden" id="endpointFunctional" placeholder="endpoint">
          <input type="hidden" id="endpointFunctionalDocument" placeholder="endpoint Document">
          <input type="hidden" id="endpointFunctionalMapping" placeholder="endpoint mapping">
          <input type="hidden" id="methodFunction" placeholder="method function">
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
            <select class="form-select" name="employmentfunctionid" id="functionalPosition"></select>
          </div>
          <div class="mb-2 d-flex justify-content-between">
            <label class="form-label">{{ lang('Evidance Upload') }}</label>
            <a class="d-none" id="functionalDocument" href="" data-fancybox><i class="text-info fa-solid fa-cloud-arrow-down"></i></a>
            <button class="btn btn-success btn-sm" id="btnCollapseFunctional" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFunctional" aria-expanded="false" aria-controls="collapseFunctional">add file</button>
          </div>
          <div class="collapse" id="collapseFunctional">
            <div class="p-3 mb-3 border">
              <input type="hidden" name="docid" id="functionalDocumentId">
              <div class="row" id="evidanceForm">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidance').' '.lang('Title') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="name" id="functionalEvidanceTitle" placeholder="{{ lang('EVIDANCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidance').' '.lang('Number') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="number" id="functionalEvidanceNumber" placeholder="{{ lang('EVIDANCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidance').' '.lang('Type') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="docsubtypemappingid" id="functionalEvidanceType"></select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidance').' '.lang('Date') }}</label>
                    <input class="form-control" type="date" name="start_date" id="functionalEvidanceDate">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="file" name="url" id="functionalEvidanceFile">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidance').' '.lang('Description') }}</label>
                    <textarea class="form-control" name="desc" id="functionalEvidanceDesc"></textarea>
                  </div>
                </div>
              </div>
            </div>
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
          <div class="row d-none" id="approval-functional-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" name="approvalstatus" id="functionalApprovalStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" name="active_status" id="functionalActiveStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="d-none" id="approval-functional-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveFunctionalDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveFunctionalNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveFunctionalStatus"></p>
                </div>
              </div>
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
