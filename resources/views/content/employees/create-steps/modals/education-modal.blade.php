<div class="modal fade" id="educationModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="title-edu"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="form-edu">
          <div class="modal-body">
                @csrf
                @method('post')
                <input type="hidden" name="id" id="id">
                <input type="hidden" name="employeeidentitynumber" id="employeeIdentityEdu">
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-2">
                        <label class="form-label">{{ lang('Education Category') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="educationcategoryid" id="eduCategory"></select>
                    </div>
                    <div id="sd-smp" class="d-none">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('School Name') }} <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" name="schoolname" id="eduInstitution">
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
                        <button class="btn btn-link btn-other px-0" type="button">({{ lang('Other School') }})</button>
                        <input class="form-control d-none other-input" name="schoolname" id="highSchool" type="text" placeholder="{{ lang('Other School') }}">
                        <select class="form-select other-select" name="schoolid" id="HighSchoolEdu"></select>
                      </div>
                    </div>
                    <div class="sarjana d-none">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Istitution') }} <span class="text-danger">*</span></label>
                        <button class="btn btn-link btn-other px-0" type="button">({{ lang('Other Institution') }})</button>
                        <input class="form-control d-none other-input" name="schoolname" id="diplomaSchool" type="text" placeholder="{{ lang('Other Institution') }}">
                        <select class="form-select other-select" name="school_id" id="institutionList"></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Study Program') }} <span class="text-danger">*</span></label>
                        <button class="btn btn-link btn-other-study px-0" type="button">({{ lang('Other Study Program') }})</button>
                        <input class="form-control d-none other-input-study" name="program_name" id="programName" type="text" placeholder="{{ lang('Other Study Program') }}">
                        <select class="form-select other-select-study" name="educationprogramid" id="eduProgramList"></select>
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
                <div class="sarjana row d-none">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Academic Degree') }} <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input class="form-control" type="text" id="frontTitle" placeholder="{{ lang('Front Title') }}">
                      <input class="form-control text-center" type="text" id="fullnameEdu" disabled>
                      <input class="form-control" type="text" id="backTitle" placeholder="{{ lang('Back Title') }}">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <span>{{ lang('Diploma Document') }}</span>
                    <hr class="m-0">
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="" id="">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="date" name="" id="">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="file" name="" id="">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <span>{{ lang('Transcript Document') }}</span>
                    <hr class="m-0">
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Number') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="text" name="" id="">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Document Date') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="date" name="" id="">
                    </div>
                    <div class="mb-2">
                      <label class="form-label">{{ lang('Upload Evidance') }} <span class="text-danger">*</span></label>
                      <input class="form-control" type="file" name="" id="">
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                  <button class="btn" id="button-edu" type="submit"></button>
                  <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
              </div>
            </form>
      </div>
  </div>
</div>
