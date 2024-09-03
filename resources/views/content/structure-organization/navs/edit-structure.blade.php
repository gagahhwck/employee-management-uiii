@if ($data->stucturalpositionid)
<form>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="strukturPositionCategory">
      @if ($data->stucturalpositionid)
        <option value="{{ $data->stucturalpositionid }}" selected>{{ $data->stucturalpositionname }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="strukturPosition">
      @if ($data->structuralworklocationid)
        <option value="{{ $data->structuralworklocationid }}" selected>{{ $data->structuralworklocationname }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" id="homebaseWorkLocationName" type="text" value="{{ $data->structuralworklocationname }}" disabled>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="homebaseStartdate" value="{{ date('Y-m-d', strtotime($data->structuralpositionstartdate)) }}">
  </div>
  <div class="mb-3">
    <div class="d-flex justify-content-between">
      <label class="form-label">{{ lang('Evidance Upload') }}</label>
      <button class="btn btn-sm btn-success evidance-struktural-btn" type="button" data-employee_idenfify="{{ $structure_history->employeeidentitycardnumber }}">{{ lang('Add file') }}</button>
    </div>
  </div>
  <div class="mb-3">
    <div class="row">
      @forelse ($structure_doc as $item)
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
                <a href="{{ $item->docurl }}" data-fancybox>{{ $item->docsubtypename }}</a>
                <small>{{ $item->docdesc }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>
      @empty
      <span>{{ lang('No Data Available') }}</span>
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
