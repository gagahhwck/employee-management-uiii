<div class="modal fade" id="educationModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-edu"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="form-edu">
          <div class="modal-body py-2">
                @csrf
                @method('post')
                <input type="hidden" name="id" id="educationHistoryId">
                <input type="hidden" id="educationProgramId">
                <input type="hidden" id="methodEdu">
                <input type="hidden" id="endpointEdu">
                <input type="hidden" name="employeeidentitynumber" id="employeeIdentityEdu">
                <input type="hidden" id="employeeName">
                <div id="approvalStatusBox" class="px-4 py-2 mb-4" style="border-radius: 10px;">
                  <span class="fw-bold">Approval Info</span>
                  <ul>
                    <li>Approved Status <span style="margin-left: 10px;">:</span> <span id="approvedStatus"></span></li>
                    <li>Date <span  style="margin-left: 90px;">:</span> <span id="approvedDate"></span></li>
                    <li>Reason <span  style="margin-left: 72px;">:</span> <span id="approvedReason"></span></li>
                  </ul>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-2">
                        <label class="form-label">{{ lang('Education Category') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="educationcategoryid" id="eduCategory"></select>
                    </div>
                    <div id="sd-smp" class="d-none">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('School Name') }}<span class="text-danger">*</span></label>
                        <input class="form-control" type="text" name="schoolname" id="eduInstitution" oninput="this.value = this.value.toUpperCase()">
                      </div>
                    </div>
                    <div id="sma" class="d-none">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Country') }}</label>
                        <select class="form-select" id="countryEdu"></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Province') }}</label>
                        <select class="form-select" id="provinceEdu"></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('City') }}</label>
                        <select class="form-select" id="cityEdu"></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('School Name') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="schoolid" id="HighSchoolEdu"></select>
                      </div>
                    </div>
                    <div class="sarjana d-none">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Istitution') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="schoolid" id="institutionList"></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Study Program') }}<span class="text-danger">*</span></label>
                        <select class="form-select" name="educationprogramid" id="eduProgramList"></select>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Final Score') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="finalscore" id="finalScore">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="date" name="startdate" id="startDate">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('End Date') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="date" name="enddate" id="endDate">
                    </div>
                  </div>
                </div>
                <div class="mb-2 d-none" id="academicDegree">
                  <label class="form-label">{{ lang('Academic Degree') }}</label>
                  <div class="input-group">
                    <input class="form-control" id="frontTitle" type="text" name="fronttitle" placeholder="{{ lang('Front Title') }}">
                    <input class="form-control" id="EmployeeName" type="text" readonly>
                    <input class="form-control" id="BackTitle" name="backtitle" type="text" placeholder="{{ lang('Back Title') }}">
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <span>{{ lang('Diploma Document') }}</span>
                    <hr class="m-0">
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="letternumber" id="diplomaDocNumber" oninput="this.value = this.value.toUpperCase()">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="date" name="documentdate" id="diplomaDocDate">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <input class="form-control" type="file" name="url" id="diplomaEvidanceDocument">
                        <a class="btn btn-info d-none" id="diplomaEvidanceUrl" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <span>{{ lang('Transcript Document') }}</span>
                    <hr class="m-0">
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="letternumber" id="transcriptDocNumber" oninput="this.value = this.value.toUpperCase()">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="date" name="documentdate" id="transcriptDocDate">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <input class="form-control" type="file" name="url" id="transcriptEvidanceDocument">
                        <a class="btn btn-info d-none" id="transcriptEvidanceUrl" data-fancybox><i class="fa-solid fa-cloud-arrow-down"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
                <p class="font-italic">Document formats are jpg, jpeg, png, pdf, docx, doc and the maximum size per document is 2MB</p>
              <div class="modal-footer">
                <button class="btn" id="button-edu" type="submit"></button>
                <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
              </div>
            </div>
          </form>
      </div>
  </div>
</div>
