<div class="modal fade" id="inpassingModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-inpassing"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formInpassingEmployee" method="post">
        @csrf
        <input type="hidden" name="employmentrankfunctionhistoryid" id="employmentRankFunctionHistoryId">
        <input type="hidden" id="endpointInpassingHistory">
        <input type="hidden" id="endpointDocumentInpassingHistory">
        <input type="hidden" id="endpointEmployeeInpassingDocument">
        <input type="hidden" id="methodInpassingHistory">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="inpassingName" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="employeeidentifynumber" id="inpassingNrp" readonly>
                <input type="hidden" name="employeeidentitynumber" id="inpassingIdentity">
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Rank') }}</label>
            <select class="form-select" name="employmentrankid" id="inpassingRank"></select>
          </div>
          <div class="text-center mt-2">
            <a class="btn d-none" id="inpassingDocument" href="" data-fancybox><i class="text-danger fa-2x fa-solid fa-file-pdf"></i></a>
          </div>
          <div class="mb-2 d-flex justify-content-between">
            <label class="form-label">{{ lang('Evidence Upload') }}</label>
            <a class="btn" href="" id="inpassingDocument" data-fancybox></a>
            <button class="btn btn-success btn-sm" id="btnCollapseInpassing" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInpassing" aria-expanded="false" aria-controls="collapseInpassing">add file</button>
          </div>
          <div class="collapse" id="collapseInpassing">
            <div class="p-3 mb-3 border">
              <input type="hidden" name="docid" id="inpassingDocumentId">
              <div class="row" id="evidanceForm">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Title') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="name" id="inpassingEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Number') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="number" id="inpassingEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Type') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="docsubtypemappingid" id="inpassingEvidanceType"></select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Date') }}</label>
                    <input class="form-control" type="date" name="start_date" id="inpassingEvidanceDate">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="file" name="url" id="inpassingEvidanceFile">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Description') }}</label>
                    <textarea class="form-control" name="desc" id="inpassingEvidanceDesc"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('Start Date') }}</label>
              <input class="form-control" type="date" name="startdate" id="inpassingStartDate">
            </div>
            <div class="mb-2 col-md-6">
              <label class="form-label">{{ lang('End Date') }}</label>
              <input class="form-control" type="date" name="enddate" id="inpassingEndDate" readonly>
            </div>
          </div>
          <div class="row d-none" id="approval-inpassing-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" name="approvalstatus" id="inpassingApprovalStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" name="active_status" id="inpassingActiveStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="d-none" id="approval-inpassing-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveInpassingDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveInpassingNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveInpassingStatus"></p>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
            <button class="btn btn-sm" id="btn-submit-inpassing" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
