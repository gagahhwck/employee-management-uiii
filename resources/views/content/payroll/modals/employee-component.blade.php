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
          <input type="hidden" name="id" id="componentId">
          <div class="mb-3">
            <label for="componentName">{{ lang('Component Name') }}</label>
            <input type="text" class="form-control" id="componentName" name="name" readonly>
          </div>
          <div class="mb-3">
            <label for="component-type">{{ lang('Component Type') }}</label>
            <select class="form-select" name="tipe_gaji_id" id="component-type"></select>
          </div>
          <div class="mb-3">
            <label for="persentaseComponent">{{ lang('Persentase') }} (%)</label>
            <input type="number" class="form-control" id="persentaseComponent" name="persentase_gaji">
          </div>
          <div class="mb-3 d-none">
            <label for="payrollId">{{ lang('Payroll') }}</label>
            <select class="form-select" name="penggajian_id" id="payrollId"></select>
          </div>
          <div class="mb-3">
            <label for="nominalComponent">{{ lang('Nominal') }}</label>
            <input type="text" class="form-control" id="nominalComponent" name="nominal">
          </div>
          <div class="mb-3">
            <label for="descComponent">{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="descComponent"></textarea>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-sm btn-component"></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
