<form id="form-structural" method="post">
  @csrf
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="struktural-category">
      @if ($structural)
        <option value="{{ $structural->position->position_category->id }}" selected>{{ $structural->position->position_category->detail_name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="struktural-position" name="positionid">
      @if ($structural)
        <option value="{{ $structural->position->id }}" selected>{{ $structural->position->detail_name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" type="text" id="struktural-work-location" value="{{ $structural->position->work_location->detail_name }}" disabled>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="strukturalStartdate" value="{{ date('Y-m-d', strtotime($structural->start_date)) }}">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <div>
      <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
    </div>
    <div>
      <button class="btn btn-sm btn-success" id="create-evidance-structure" type="button">add file</button>
    </div>
  </div>
  <div class="mb-3">
    @if ($structural_document)
      <div class="d-flex">
        @foreach ($structural_document as $item)
          <div class="card edit-evidance-structure" data-id="{{ $item->docid }}">
            <div class="card-body">
              <p>{{ $item->docnumber }}</p>
              <a href="{{ $item->docurl }}" data-fancybox>{{ $item->docsubtypename }}</a>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="text-center">
        <p>{{ lang('No data available') }}</p>
      </div>
    @endif
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success disabled" id="btn-add-struktural" type="submit">{{ lang('Save') }}</button>
    <button class="btn btn-sm btn-danger" id="btn-disabled-structural" data-position_history_id="{{ $structural->id }}" data-employee_identity="{{ $structural->employee_identity_number }}" type="button">{{ lang('Disabled Position') }}</button>
  </div>
</form>
