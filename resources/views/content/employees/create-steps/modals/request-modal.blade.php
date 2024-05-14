<div class="modal fade" id="requestModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Email Request') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-request">
      @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Project Name') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="project_name" id="projectName" readonly>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Project Category') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control" value="Create Email UIII" readonly>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Date & Time') }} <span class="text-danger">*</span></label>
            <div class="input-group">
              <input class="form-control" type="date" name="date" id="dateRequest" value="{{ date('Y-m-d') }}" readonly>
              <input class="form-control" type="time" name="time" id="timeRequest" value="{{ date('H:i') }}" readonly>
            </div>
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="submit">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
