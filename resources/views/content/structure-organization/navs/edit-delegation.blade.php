@if ($data->delegatepositionid)
<form id="form-delegation">
  <input type="hidden" name="delegationhistoryid" id="delegationHistoryId">
  <div class="mb-3">
    <label class="form-label">{{ lang('Delegation Type') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="delegation-type">
      @if ($delegation_history->id)
        <option value="{{ $delegation_history->id }}" selected>{{ $delegation_history->positiontypename .' - '.$delegation_history->positiontypeabbreviation }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="delegation-position-category">
      @if ($delegation_history->positioncategoryid)
        <option value="{{ $delegation_history->positioncategoryid }}" selected>{{ $delegation_history->positioncategoryname }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="delegationPosition">
      @if ($delegation_history->positionid)
        <option value="{{ $delegation_history->positionid }}" selected>{{ $delegation_history->positionname }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" type="text" value="{{ $delegation_history->worklocationname }}" disabled>
  </div>
  <div class="row">
    <div class="col-md-6">
      <div class="row">
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
            <input type="date" class="form-control" value="{{ date('Y-m-d', strtotime($delegation_history->startdate)) }}">
          </div>
        </div>
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label">{{ lang('End Date') }}</label>
            <input type="date" class="form-control" value="{{ date('Y-m-d', strtotime($delegation_history->enddate)) }}">
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">&nbsp;</div>
  </div>
  <div class="mb-3">
    <div class="d-flex justify-content-between">
      <label class="form-label">{{ lang('Evidence Upload') }}</label>
      <button class="btn btn-sm btn-success evidance-delegation-btn" type="button" data-employee_idenfify="{{ $structure_history->employeeidentitycardnumber }}">{{ lang('Add file') }}</button>
    </div>
  </div>
  <div class="mb-3">
    <div class="row">
      @forelse ($delegation_doc as $item)
      <div class="col-md-4">
        <div class="card">
          <div class="card-header p-2 text-end edit-evidance-structure">
            <button class="btn btn-sm btn-warning">
              <i class="fas fa-pen"></i>
            </button>
          </div>
          <div class="card-body">
            <div class="d-flex">
              <div class="align-content-center"><i class="fa-regular fa-2xl me-2 fa-file-lines"></i></div>
              <div>
                <a href="{{ $item->docurl }}" data-fancybox>{{ $item->docname }}</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      @empty
      <span class="text-center">{{ lang('No Data Available') }}</span>
      @endforelse
    </div>
  </div>
</form>
@else
<div class="bg-label-google-plus rounded-3 p-3">
  <p>{{ lang('This employee does not delegate data yet. Please add to the add individual data menu') }}</p>
  <a href="{{ route('organizational-structure.create-employee-position') }}">{{ lang('Click here to add') }}</a>
</div>
@endif
