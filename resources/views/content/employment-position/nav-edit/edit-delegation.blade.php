<form id="form-delegation" method="post">
  @csrf
  <input type="hidden" name="docid" id="delegationDocumentId">
  <input type="hidden" id="prevDelegationHistoryId" name="delegationhistoryid">
  <input type="hidden" name="employeeidentitynumber" class="employeeIdentityNumber">
  <div class="mb-3">
    <label class="form-label">{{ lang('Delegation Type') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="delegation-type" name="positiontypeid">
      @if ($delegation)
        <option value="{{ $delegation->position_type->id }}" selected>{{ $delegation->position_type->detail_name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="delegation-category">
      @if ($delegation)
        <option value="{{ $delegation->position->position_category->id }}" selected>{{ $delegation->position->position_category->detail_name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="delegation-position" name="positionid">
      @if ($delegation)
        <option value="{{ $delegation->position->id }}" selected>{{ $delegation->position->detail_name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" type="text" id="delegation-work-location" value="{{ $delegation->position->work_location->detail_name }}" disabled>
  </div>
  <div class="d-inline-flex">
    <div class="mb-3 me-4">
      <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
      <input class="form-control" type="date" name="startdate" id="delegationStartdate" value="{{ $delegation->start_date ? date('Y-m-d', strtotime($delegation->start_date)) : '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">{{ lang('End Date') }}</label>
      <input class="form-control" type="date" name="enddate" id="delegationEnddate" value="{{ $delegation->end_date ? date('Y-m-d', strtotime($delegation->end_date)) : '' }}">
    </div>
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
    <button class="btn btn-sm btn-success" id="create-evidance-delegation" type="button">add file</button>
  </div>
  @if ($delegation_document)
      <div class="d-flex">
        @foreach ($delegation_document as $item)
          <div class="card edit-evidance-delegation" data-id="{{ $item->docid }}">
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
  <div class="text-center">
    <button class="btn btn-sm btn-success" id="btn-add-delegation" type="submit">{{ lang('Save') }}</button>
    <button class="btn btn-sm btn-danger" id="btn-disabled-delegation" data-delegation_history_id="{{ $delegation->id }}" data-employee_identity="{{ $delegation->employee_identity_number }}" type="button">{{ lang('Disabled Delegation') }}</button>
  </div>
</form>
