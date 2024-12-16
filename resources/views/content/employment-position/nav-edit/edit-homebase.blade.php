<form id="form-homebase" method="post">
  @csrf
  <div class="mb-3">
    <label class="form-label">{{ lang('Position Category') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="homebasePositionCategory">
      @if ($position_category)
        <option value="{{ $position_category->id }}" selected>{{ $position_category->detail_name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Position') }} <span class="text-danger">*</span></label>
    <select class="form-select" id="homebasePosition" name="positionid">
      @if ($position)
        <option value="{{ $position->position_id }}" selected>{{ $position->position->detail_name }}</option>
      @endif
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Work Location') }}</label>
    <input class="form-control" id="homebaseWorkLocationName" type="text" value="{{ $position->position->work_location->detail_name }}" readonly>
  </div>
  <div class="mb-3">
    <label class="form-label">{{ lang('Start Date') }} <span class="text-danger">*</span></label>
    <input class="form-control" type="date" name="startdate" id="homebaseStartdate" value="{{ date('Y-m-d', strtotime($position->start_date)) }}">
  </div>
  <div class="mb-3 d-flex justify-content-between">
    <div>
      <label class="form-label align-content-center">{{ lang('Evidence Upload') }}</label>
    </div>
    <div>
      <button class="btn btn-sm btn-success" id="evidance-homebase-btn" data-bs-toggle="modal" data-bs-target="#homebaseEvidanceModal" type="button" {{ $employment_status->employment_status_documents ? 'disabled' : '' }}>{{ lang('Add').' '.lang('File') }}</button>
    </div>
  </div>
  <div class="mb-3">
    @if ($employment_status->employment_status_documents)
    <div>
      <table class="table">
        @forelse ($employment_status->employment_status_documents as $document)
        <tr>
          <td>{{ $document->humanresource_document->name }}</td>
          <td><a href="{{ $document->humanresource_document->url }}" data-fancybox><i class="fa-solid fa-file"></i></a></td>
        </tr>
        @empty
        <tr>
          <td class="text-center">{{ lang('No Evidence') }}</td>
        </tr>
        @endforelse
      </table>
    </div>
    @else
      <div class="text-center">
        {{ lang('No Evidence') }}
      </div>
    @endif
  </div>
  <div class="text-center">
    <button class="btn btn-sm btn-success" type="submit">{{ lang('Save') }}</button>
    <button class="btn btn-sm btn-danger" id="btn-disabled-homebase" data-position_history_id="{{ $position->id }}" data-employee_identity="{{ $position->employee_identity_number }}" type="button">{{ lang('Disabled Position') }}</button>
  </div>
</form>
