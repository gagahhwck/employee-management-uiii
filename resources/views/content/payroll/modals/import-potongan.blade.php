{{-- import modal potongan --}}
<div class="modal fade" id="paycutImportModal" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Import Paycut') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="import-paycut">
        <div class="modal-body">
        @csrf
          <div class="mb-2">
            <label class="form-label"></label>{{ lang('Import File') }}</label>
            <input class="form-control" type="file" name="" id="import" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
            <span class="invalid-feedback"></span>
          </div>
        </div>
        <div class="d-flex justify-content-center modal-footer">
          <button class="btn btn-sm btn-success" type="submit">{{ lang('Import') }}</button>
          {{-- <a class="btn btn-sm btn-secondary" href="{{ asset('files/template/template_potongan.xlsx') }}" download title="template" data-bs-toggle="tooltip">{{ lang('Download Format') }}</a> --}}
        </div>
      </form>
    </div>
  </div>
</div>
