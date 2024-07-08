<div class="modal fade" id="nonEmployment" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="title-employment"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-employment">
          @csrf
          <div class="mb-3">
            <label for="componentName">{{ lang('Component Name') }}</label>
            <input type="text" class="form-control" id="componentName" name="name" readonly>
          </div>
          <div class="mb-3">
            <label for="component-type">{{ lang('Component Type') }}</label>
            <select class="form-select" name="tipe_gaji_id" id="component-type"></select>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-sm btn-component"></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
