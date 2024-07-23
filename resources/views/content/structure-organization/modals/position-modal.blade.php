<div class="modal fade" id="positionModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-position"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-position" method="post">
        @csrf
        <div class="modal-body py-0">
          <input type="hidden" id="methodPosition">
          <input type="hidden" id="endpointPosition">
          <input type="hidden" id="positionActiveStatus" name="positionactivestatus" value="1">
          <input type="hidden" id="hasBossId">
          <input type="hidden" id="hasPrevId">
          <input type="hidden" id="position-id" name="positionid">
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
          <div class="mb-2">
            <label class="form-label">{{ lang('Position Boss') }}</label>
            <select class="form-select" name="parentid" id="positionBossId"></select>
          </div>
          <div class="mb-2">
            <label class="form-label">{{ lang('Previous Position') }}</label>
            <select class="form-select" name="positionprevid" id="previousPositionId"></select>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Formation') }}</label>
                <input class="form-control" type="number" placeholder="{{ lang('Formation') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Level') }}</label>
                <input class="form-control" type="number" name="tier" id="tierPosition" placeholder="{{ lang('Level') }}">
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="startdate" id="startDatePosition">
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-2">
                <label class="form-label">{{ lang('Is Position is leadership in structure') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="positionmainstatus" id="isLeader">
                  <option value="">{{ lang('Select') }}</option>
                  <option value="1">{{ lang('Yes') }}</option>
                  <option value="0">{{ lang('No') }}</option>
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label">{{ lang('Position on structure') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="worklocationid" id="positionSructureId"></select>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center py-3">
          <button type="submit" class="btn btn-primary btn-sm">Finish</button>
        </div>
      </form>
    </div>
  </div>
</div>
