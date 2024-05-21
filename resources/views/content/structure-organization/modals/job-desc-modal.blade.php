<div class="modal fade" id="jobDescriptionModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-desc"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-job-desc" method="post">
          @csrf
          <input type="hidden" name="positionid" id="positionIdJobDesc">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Position Name') }}</label>
                <input class="form-control" type="text" id="position-name" readonly>
              </div>
            </div>
            <div class="col-md-6 align-content-center text-end">
              <button
              type="button" id="jobdesc-modal" class="btn btn-sm btn-primary"
              data-bs-toggle="modal"
              data-bs-target="#jobModal">
              <i class="fas fa-plus"></i> {{ lang('Add Data Job Description') }}
              </button>
            </div>
          </div>
        </form>
        <div class="table-responsive">
          <table class="table table-hover table-striped">
            <thead class="table-dark">
              <tr>
                <th>{{ lang('Position Description') }}</th>
                <th>{{ lang('Type') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            <tbody id="table-jobdesc">
              <tr>
                <td colspan="4" class="text-center">{{ lang('No Data') }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="jobModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-job-desc"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-desc-job" method="post">
        @csrf
        <input type="hidden" name="positionid" id="position-id">
        <input type="hidden" id="endpointJobDesc">
        <input type="hidden" id="methodJobDesc">
        <div class="modal-body mb-3">
          <div class="row">
            <div class="col-md-4">
              <div class="mb-2">
                <label class="form-label">{{ lang('Position Description') }}</label>
                <textarea class="form-control" name="desc" id="positionDescriptionJobDesc" oninput="this.value = this.value.toUpperCase()"></textarea>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-2">
                <label class="form-label">{{ lang('Type') }}</label>
                <select class="form-select" name="category" id="typeJobDesc"></select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-2">
                <label class="form-label">{{ lang('Active Status') }}</label>
                <select class="form-select" id="activeStatusJobDesc">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Yes') }}</option>
                  <option value="0">{{ lang('No') }}</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center mb-3">
          <button type="button" class="btn btn-sm btn-secondary" id="close-desc-job">{{ lang('Close') }}</button>
          <button type="submit" class="btn btn-sm btn-primary">{{ lang('Save') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>



