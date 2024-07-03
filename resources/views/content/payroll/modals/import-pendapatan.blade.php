{{-- import modal pendapatan --}}
<div class="modal fade" id="pendapatanImportModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-import"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-import-pendapatan">
        @csrf
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Position') }}</label>
            <select class="form-select" name="posisi_id" id="position_import_id"></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Import File') }}</label>
            <input class="form-control" type="file" name="" id="import">
            <span class="invalid-feedback"></span>
          </div>
          <div class="input-group justify-content-center">
            <button class="btn btn-sm btn-import" type="submit"></button>
            <button class="btn btn-sm btn-secondary" type="button" download>{{ lang('Download Format') }}</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-body">
          <div class="modal-body">
              <div class="text-center mb-2">
                  <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                  <h3>Importing URL Application</h3>
              </div>
              <div class="progress">
                  <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
          </div>
      </div>
  </div>
</div>
