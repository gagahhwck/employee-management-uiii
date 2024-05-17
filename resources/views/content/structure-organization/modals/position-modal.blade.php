<div class="modal fade" id="positionModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-position"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="add-form-position" method="post">
        @csrf
        <div class="modal-body">
          <div id="wizard-position" class="bs-stepper wizard-icons wizard-icons-example mt-2">
            <div class="bs-stepper-header m-auto border-0">
              @include('content.structure-organization.step-position', ['id' => 'position-data-modal', 'no' => '1', 'icon' => '<i class="fa-solid fa-1"></i>','title' => 'Position Data'])
              <div class="line">
                <i class="bx bx-chevron-right"></i>
              </div>
              @include('content.structure-organization.step-position', ['id' => 'job-description-modal', 'no' => '2', 'icon' => '<i class="fa-solid fa-2"></i>','title' => 'Job Description'])
            </div>

              <div id="wizard-position-form" class="bs-stepper-content border-top">
                <!-- POSITION DATA -->
                <div id="position-data-modal" class="content">
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
                    <select class="form-select" name="" id="positionCategoryId"></select>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Position Name') }} <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="" id="positionName" placeholder="{{ lang('Position Name') }}">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">{{ lang('Position Description') }}</label>
                    <textarea class="form-control" name="" id="positionDescription"></textarea>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Has Boss') }}</label>
                        <select class="form-select" id="hasBoss">
                          <option value="">{{ lang('Select') }}</option>
                          <option value="1">{{ lang('Yes') }}</option>
                          <option value="0">{{ lang('No') }}</option>
                        </select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Has Previous Position') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="" id=""></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Position on structure') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="" id=""></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Level') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="" id=""></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                        <input class="form-control" type="date">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Position Boss') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="" id=""></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Previous Position') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="" id=""></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Is Position is leadership in structure') }} <span class="text-danger">*</span></label>
                        <select class="form-select" name="" id=""></select>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">{{ lang('Formation') }} <span class="text-danger">*</span></label>
                        <input class="form-control" type="number">
                      </div>
                    </div>
                  </div>
                  <div class="text-center">
                    <button class="btn btn-sm btn-primary btn-nextt" data-page="2" type="button">{{ lang('Next') }}</button>
                  </div>
                </div>

                <!-- JOB DESCRIPTION -->
                <div id="job-description-modal" class="content">
                  <div class="text-center">
                    <button class="btn btn-sm btn-secondary btn-prevv" data-page="1" type="button">{{ lang('Back') }}</button>
                  </div>
                </div>
              </div>
            </div>
        </div>
      </form>
    </div>
  </div>
</div>
