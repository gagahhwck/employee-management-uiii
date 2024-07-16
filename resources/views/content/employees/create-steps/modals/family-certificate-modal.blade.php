<div class="modal fade" id="familyCardModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5>{{ lang('Upload Family Certificate') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-family-card">
        @csrf
        <div class="modal-body">
          <input type="hidden" id="employeeNameFamily">
          <input type="hidden" id="identity-card-number">
          <div class="mb-2">
            <label class="form-label">{{ lang('Document Number') }}</label>
            <input class="form-control" type="text" name="letternumber" id="DocNumFamilyCard" placeholder="{{ lang('Document Number') }}" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Document Date') }}</label>
            <input class="form-control" type="date" name="documentdate" id="DocDateFamilyCard">
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Upload Evidance') }}</label>
            <input class="form-control" type="file" name="url" id="DocUrlFamilyCard">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="submit">{{ lang('Submit') }}</button>
          <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
