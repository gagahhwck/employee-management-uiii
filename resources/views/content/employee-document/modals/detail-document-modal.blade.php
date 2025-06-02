<div class="modal fade" id="detailDocumentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Document') .' '.lang('Details') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="approval-document">
        <input type="hidden" name="id" id="documentId">
        <input type="hidden" name="approvalby" id="documentApproval" value="{{ session('user')->email }}">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Employee').' '.lang('Registration').' '.lang('Number') }} (NRP)</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="employeeIdentifyNumber">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Employee Classifications Details') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="employeeClassificationDetails">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document').' '.lang('Category') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentCategory">
              </div>
              <div class="col-md-6">
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Document').' '.lang('Number') }}</label>
                  <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentNumber">
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Document').' '.lang('Date') }}</label>
                  <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentDate">
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Document').' '.lang('View') }}</label>
                  <br>
                  <a href="" class="btn btn-sm btn-primary" id="viewDocument" data-fancybox><i class="fa-solid fa-file"></i></a>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Full Name') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="employeeFullname">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Work Location') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="employeeFullname">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document').' '.lang('Type') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentType">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Document').' '.lang('Name') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentName">
              </div>
              <div class="mb-1">
                <label class="form-label fw-bold">{{ lang('Description') }}</label>
                <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentDesc">
              </div>
            </div>
          </div>
          {{-- admin --}}
          @permission('ema.admin-employee-document-approval')
          <div>
            <div class="mb-1">
              <label class="form-label">{{ lang('Approval').' '.lang('Status') }}</label>
              <select class="form-select" name="approvalstatus" id="approvalDocumentStatus">
                <option value="null">{{ lang('Choose') }}</option>
                <option value="1">{{ lang('Accepted') }}</option>
                <option value="0">{{ lang('Rejected') }}</option>
              </select>
            </div>
            <div class="mb-1">
              <label class="form-label">{{ lang('Notes') }}</label>
              <textarea class="form-control" name="approvalcomment" id="approvalDocumentComment"></textarea>
            </div>
          </div>
          @endpermission
          {{-- end admin --}}
          <div>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Status') }}</label>
                  <br>
                  <span id="documentStatusInfo"></span>
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Approved').'/'.lang('Rejected').' '.lang('by') }}</label>
                  <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentApprovalInfo">
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Date') }}</label>
                  <input type="text" readonly="" class="form-control-plaintext pt-0" id="documentDateInfo">
                </div>
                <div class="mb-1">
                  <label class="form-label fw-bold">{{ lang('Notes') }}</label>
                  <textarea class="form-control-plaintext pt-0" id="documentNotesInfo"></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
        @permission('ema.admin-employee-document-approval')
        <div class="modal-footer">
          <button class="btn btn-sm btn-primary" id="btnSubmit">{{ lang('Submit') }}</button>
        </div>
        @endpermission
      </form>
    </div>
  </div>
</div>
