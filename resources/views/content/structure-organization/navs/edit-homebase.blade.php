@if ($data->positionid)
<form id="form-homebase" method="post">
  @csrf
  <input type="hidden" name="homebasestatus" id="homebaseHomebaseStatus" value="{{ $homebase_history->homebasestatus }}">
  <input type="hidden" name="docid" id="homebaseDocumentId">
  <input type="hidden" name="positionhistoryid" id="homebasePositionHistoryId" value="{{ $homebase_history->positionhistoryid }}">
  <input type="hidden" name="employeeidentitynumber" class="employee-identity" value="{{ $homebase_history->employeeidentitycardnumber }}">
  <div class="mb-3">
    <label class="form-label">{{ lang('Homebase') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="homebasePosition" name="positionid">
      @if ($homebase_history->positionid)
        <option value="{{ $homebase_history->positionid }}" selected>{{ $homebase_history->positionname }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" id="homebaseWorkLocationName" type="text" value="{{ $homebase_history->worklocationname }}" disabled>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="homebaseStartdate" value="{{ date('Y-m-d', strtotime($homebase_history->positionhistorystartdate)) }}">
  </div>
  <div class="mb-3">
    <div class="d-flex justify-content-between">
      <label class="form-label">{{ lang('Evidance Upload') }}</label>
      <button class="btn btn-sm btn-success evidance-homebase-btn" type="button" data-employee_idenfify="{{ $homebase_history->employeeidentitycardnumber }}">{{ lang('Add file') }}</button>
    </div>
  </div>
  <div class="mb-3">
    <div class="row">
      @forelse ($homebase_doc as $item)
      <div class="col-md-4">
        <div class="card">
          <div class="card-header p-2 text-end edit-evidance-homebase">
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
  <div class="text-center">
    {{-- <button class="btn btn-sm btn-warning btn-homebase" type="submit">{{ lang('Update') }}</button> --}}
    <button class="btn btn-sm btn-danger btn-disabled" type="button"><i class="fa-solid fa-ban"></i> {{ lang('Disabled Position') }}</button>
  </div>
</form>
<div class="modal fade" id="homebaseEvidanceModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5>{{ lang('Add Evidance') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formEvidanceHomebase">
          @csrf
          <div class="modal-body">
            <input type="hidden" name="employeeidentitynumber" id="homebaseEvidanceEmployeeIdentify">
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Title') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="name" id="homebaseEvidanceTitle" placeholder="{{ lang('EVIDANCE TITLE') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Number') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="text" name="letternumber" id="homebaseEvidanceNumber" placeholder="{{ lang('EVIDANCE NUMBER') }}" oninput="this.value = this.value.toUpperCase()">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Type') }} <span class="text-danger">*</span></label>
                  <select class="form-select" name="docsubtypemappingid" id="homebaseEvidanceType"></select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Date') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="date" name="start_date" id="homebaseEvidanceDate" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance') }} <span class="text-danger">*</span></label>
                  <input class="form-control" type="file" name="url" id="homebaseEvidanceFile">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ lang('Evidance Description') }} <span class="text-danger">*</span></label>
                  <textarea class="form-control" name="desc" id="homebaseEvidanceDesc"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-warning" type="submit">{{ lang('Submit') }}</button>
            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">{{ lang('Close') }}</button>
          </div>
        </form>
      </div>
  </div>
</div>
@else
<div class="bg-label-google-plus rounded-3 p-3">
  <p>{{ lang('This employee does not delegate data yet. Please add to the add individual data menu') }}</p>
  <a href="{{ route('organizational-structure.create-employee-position') }}">{{ lang('Click here to add') }}</a>
</div>
@endif

