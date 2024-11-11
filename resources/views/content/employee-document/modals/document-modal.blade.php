<div class="modal fade" id="DocumentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="titleDocument"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-document" method="post">
          @csrf
          <input type="hidden" id="employeeIdentityNumber" name="identitynumber">
          <input type="hidden" id="employeePermission">
          <input type="hidden" name="approval_final_by" id="approvedBy" value="{{ session('user')->email }}">
          <div class="row">
            <div class="col-md-12" id="general">
              <div class="mb-2">
                <label class="form-label">{{ lang('Document Category') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="documentcategoryid" id="categoryDocument"></select>
                <span class="invalid-feedback"></span>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2 d-none" id="family">
                <label class="form-label">{{ lang('Family Member') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="familyid" id="familyMember"></select>
                <span class="invalid-feedback"></span>
              </div>
              <div class="mb-2 d-none" id="education">
                <label class="form-label">{{ lang('Education History') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="educationid" id="educationHistory"></select>
                <span class="invalid-feedback"></span>
              </div>
            </div>
          </div>
          <div class="mb-2" id="personal">
            <label class="form-label">{{ lang('Document Type') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="documenttypeid" id="typeDocument"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2 d-none" id="supporting">
            <label class="form-label">{{ lang('Supporting Category') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="supportingtypeid" id="supportingCategory"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
            <input class="form-control" name="letternumber" id="numberDocument" type="text" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Document name') }} <span class="text-danger">*</span></label>
            <input class="form-control" name="detailname" id="nameDocument" type="text" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
            <input class="form-control" name="documentdate" id="dateDocument" type="date">
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Description') }}</label>
            <textarea class="form-control" name="description" id="descDocument" oninput="this.value = this.value.toUpperCase()"></textarea>
            <span class="invalid-feedback"></span>
          </div>
          <div class="d-none" id="education-form">
            <h5>{{ lang('Additional Data') }}</h5>
            <hr class="thick-hr">
            <div class="mb-2">
              <label class="form-label">{{ lang('Activity Name') }}</label>
              <input class="form-control" type="text" name="program_name" id="supportingProgramName" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
              <span class="invalid-feedback"></span>
            </div>
            <div class="mb-2">
              <label class="form-label">{{ lang('Description') }}</label>
              <textarea class="form-control" name="program_description" id="supportingProgramDesc" autocomplete="off" oninput="this.value = this.value.toUpperCase()"></textarea>
              <span class="invalid-feedback"></span>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" name="start_date" id="supportingStartDate" type="date">
                  <span class="invalid-feedback"></span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" name="end_date" id="supportingEndDate" type="date">
                  <span class="invalid-feedback"></span>
                </div>
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Upload Evidance') }}</label>
            <input class="form-control" type="file" name="url" id="urlDocument">
            <span class="invalid-feedback"></span>
          </div>
          <i>Document formats are jpg, jpeg, png, pdf, docx, doc and the maximum size per document is 2MB</i>
          <div class="text-end">
            <button class="btn btn-sm btn-primary" type="submit">{{ lang('Submit') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
