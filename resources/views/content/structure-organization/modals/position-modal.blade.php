<div class="modal fade" id="positionModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-position"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-position" method="post">
        @csrf
        <div class="modal-body">
          <input type="text" id="methodPosition" value="post">
          <input type="text" id="endpointPosition" value="/0daede0f4656cf5f309cbd16d32e620b">
          <div class="mb-2">
            <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="category" id="positionCategoryId"></select>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Position Name') }} <span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="name" id="positionName" placeholder="{{ lang('Position Name') }}" oninput="this.value = this.value.toUpperCase()">
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Position Description') }}</label>
            <textarea class="form-control" name="desc" id="positionDescription" oninput="this.value = this.value.toUpperCase()"></textarea>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Has Boss') }}</label>
                <select class="form-select" id="hasBoss">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Yes') }}</option>
                  <option value="0">{{ lang('No') }}</option>
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Has Previus Position') }}</label>
                <select class="form-select" id="hasPrevious">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Yes') }}</option>
                  <option value="0">{{ lang('No') }}</option>
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Position on structure') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="worklocationid" id="positionSructureId"></select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Level') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="number" name="tier" id="tierPosition" placeholder="{{ lang('Level') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="startdate" id="startDatePosition">
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Position Boss') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="parentid" id="positionBossId" disabled></select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Previous Position') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="positionprevid" id="previousPositionId" disabled></select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Is Position is leadership in structure') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="positionmainstatus" id="isLeader">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Yes') }}</option>
                  <option value="0">{{ lang('No') }}</option>
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Formation') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="number" placeholder="{{ lang('Formation') }}">
              </div>
            </div>
          </div>
        </div>
        <div class="text-center py-3">
          <button type="submit" class="btn btn-primary btn-sm">Next</button>
        </div>
      </form>
    </div>
  </div>
</div>
