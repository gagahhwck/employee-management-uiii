<form id="form-homebase" method="post">
  @csrf
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="homebasePositionCategory">
      @if ($position_category)
        <option value="{{ $position_category->id }}" selected>{{ $position_category->name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="homebasePosition" name="positionid">
      @if ($position)
        <option value="{{ $position->positionid }}" selected>{{ $position->name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" id="homebaseWorkLocationName" type="text" value="{{ $position->worklocationname }}" readonly>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="homebaseStartdate" value="{{ date('Y-m-d', strtotime($employee_position->positionstartdate)) }}">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <div>
      <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
      @if ($position_document)
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <a href="{{ $position_document->docurl }}" data-fancybox>{{ $position_document->docsubtypename }}</a>
        </div>
        <div>
          <button class="btn" id="evidence-edit-homebase" type="button"><i class="text-warning fa-solid fa-pen-to-square"></i></button>
        </div>
      </div>
      @endif
    </div>
    <div>
      <button class="btn btn-sm btn-success" type="button" disabled>add file</button>
    </div>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success" id="btn-edit-homebase" type="submit" disabled>{{ lang('Save') }}</button>
    <button class="btn btn-sm btn-danger" id="btn-disabled-homebase" type="button">{{ lang('Disabled Position') }}</button>
  </div>
</form>
