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
    <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
    <button class="btn btn-sm btn-success" id="evidance-homebase-btn" data-bs-toggle="modal" data-bs-target="#homebaseEvidanceModal" type="button">add file</button>
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success disabled" id="btn-add-homebase" type="submit">{{ lang('Save') }}</button>
  </div>
</form>
