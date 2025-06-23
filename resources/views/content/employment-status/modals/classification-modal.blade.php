<div class="modal fade" id="classificationModal" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-classification"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formClassificationEmployee" method="post">
        @csrf
        <input type="hidden" name="employmentstatushistoryid" id="employmentStatusHistoryId">
        <input type="hidden" id="endpointStatusHistory">
        <input type="hidden" id="endpointDocumentStatusHistory">
        <input type="hidden" id="endpointEmployeeStatusDocument">
        <input type="hidden" id="methodStatusHistory">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Name') }}</label>
                <input class="form-control" type="text" id="classificationName" readonly>
                <input type="hidden" id="employeeIdentity">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Status').' '.lang('Employee') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="employmentcategoryid" id="employeeClassificationStatus"></select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Employee').' '.lang('Classification').' '.lang('Details') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="employmentstatusid" id="employeeClassificationDetails"></select>
              </div>
              <div class="mb-2">
                <label class="form-label"></label>{{ lang('Work Date') }} <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input class="form-control" type="date" id="classificationStartDate" name="start_date" data-bs-toggle="tooltip" title="{{ lang('Start Date') }}">
                  <input class="form-control d-none" type="date" id="classificationEndDate" name="end_date" data-bs-toggle="tooltip" title="{{ lang('End Date') }}">
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NRP') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="number" name="employeeidentifynumber" id="classificationNrp" readonly pattern="\d*" maxlength="14">
                <small class="feedback-nrp"></small>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label servant-nip">NIP PNS</label>
                <input class="form-control" type="number" id="classificationServantNip" name="civilservantnumber">
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('NIDN/NIDK/NITK') }}</label>
                <input class="form-control" type="number" name="instidentitynumber" id="classificationNidnK">
              </div>
            </div>
          </div>
          <div class="row d-none" id="approval-input">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Approval Status') }}</label>
                <select class="form-select" name="approvalstatus" id="classificationApprovalStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Approve') }}</option>
                  <option value="0">{{ lang('Reject') }}</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" name="active_status" id="classificationActiveStatus">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Active') }}</option>
                  <option value="0">{{ lang('Not Active') }}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="text-center mt-2">
            <a class="btn d-none" id="classificationDocument" href="" data-fancybox><i class="text-danger fa-2x fa-solid fa-file-pdf"></i></a>
          </div>
          <div class="mb-3 text-end">
            <button class="btn btn-sm btn-primary" id="btnCollapseClassification" type="button" data-bs-toggle="collapse" data-bs-target="#collapseClassification" aria-expanded="false" aria-controls="collapseClassification">
              {{ lang('Upload File Area') }}
            </button>
          </div>
          <div class="collapse" id="collapseClassification">
            <div class="p-3 mb-3 border">
              <input type="hidden" name="docid" id="classificationDocumentId">
              <div class="row" id="evidanceForm">
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Title') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="name" id="classificationEvidanceTitle" placeholder="{{ lang('Evidence TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Number') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="number" id="classificationEvidanceNumber" placeholder="{{ lang('Evidence NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Type') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="docsubtypemappingid" id="classificationEvidanceType"></select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Date') }}</label>
                    <input class="form-control" type="date" name="start_date" id="classificationEvidanceDate">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="file" name="url" id="classificationEvidanceFile">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Evidence').' '.lang('Description') }}</label>
                    <textarea class="form-control" name="desc" id="classificationEvidanceDesc"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="d-none" id="approval-info">
            <h5>{{ lang('Approval Info') }}</h5>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Date') }}</label>
                  <p id="approveDate"></p>
                </div>
                <div class="mb-2">
                  <label class="form-label">{{ lang('Notes') }}</label>
                  <p id="approveNotes"></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Approved').'/'.lang('Rejected'.' '.lang('by')) }}</label>
                  <p id="approveStatus"></p>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center">
            <button class="btn btn-sm btn-label-secondary" type="button" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
            <button class="btn btn-sm" id="btn-submit-classification" type="submit"></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
