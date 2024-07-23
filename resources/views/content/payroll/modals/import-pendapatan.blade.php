{{-- import modal pendapatan --}}
<div class="modal fade" id="pendapatanImportModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-import"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-import-pendapatan">
        <div class="modal-body">
        @csrf
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Position') }}</label>
            <select class="form-select" name="posisi_id[]" id="position_import_id" multiple></select>
            <span class="invalid-feedback"></span>
          </div>
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Import File') }}</label>
            <input class="form-control" type="file" name="" id="import">
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="d-flex justify-content-center modal-footer">
          <button class="btn btn-sm btn-import" type="submit"></button>
          <a class="btn btn-sm btn-secondary" href="{{ asset('files/template/template_pendapatan.xlsx') }}" download title="template" data-bs-toggle="tooltip">{{ lang('Download Format') }}</a>
        </div>
      </form>
    </div>
  </div>
</div>
