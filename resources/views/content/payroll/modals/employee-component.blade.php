<div class="modal fade" id="employeeComponent" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="title-component"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-component">
          @csrf
          <input type="hidden" name="penggajian_id" id="payrollId">
          <input type="hidden" name="id" id="componentId">
          <div class="mb-3">
            <label for="componentName">{{ lang('Component Name') }} <span class="text-danger component-required">*</span></label>
            <input type="text" class="form-control" id="componentName" name="name" readonly>
          </div>
          <div class="mb-3">
            <label for="component-type">{{ lang('Component Type') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="tipe_gaji_id" id="component-type" required></select>
          </div>
          <div class="mb-3">
            <label for="persentaseComponent">{{ lang('Persentase') }} (%) <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="persentaseComponent" name="persentase_gaji" required>
          </div>
          <div class="mb-3">
            <label for="nominalComponent">{{ lang('Nominal') }} <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nominalComponent" name="nominal" required>
          </div>
          <div class="mb-3">
            <label for="descComponent">{{ lang('Description') }} <span class="text-danger">*</span></label>
            <textarea class="form-control" name="keterangan" id="descComponent" required></textarea>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-sm btn-component"></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
