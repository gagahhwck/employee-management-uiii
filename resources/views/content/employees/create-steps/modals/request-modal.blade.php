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
          <textarea class="form-control" name="" id="" cols="30" rows="10"></textarea>
          <div class="mb-3">
            <label class="form-label">{{ lang('Account Name') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="accountvalue" id="accountValue">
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
