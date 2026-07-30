<div class="card mb-3">
  <div class="card-body">
    <div class="row align-items-center gx-2">
      <div class="col-auto text-center">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png')) }}"
          alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}"
          class="profile-pic">
      </div>
      <div class="col">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p class="mb-0">{{ $personal->employment_status_history?->employee_identify_number ?? '-' }}</p>
        <p class="mb-0">
          {{ $personal->position_history?->position?->work_location?->detail_name
            ?? $personal->position_structural_history?->position?->work_location?->detail_name
            ?? '-' }}
        </p>
        @if ($personal->employment_status_history?->employment_status?->employment_type_id == "1")
          <p class="mb-0 fw-bold">
            {{ $personal->position_structural_history
              ? '*' . ($personal->position_structural_history?->position?->detail_name ?? lang('No Structural Position'))
              : lang('No Structural Position') }}
          </p>
        @else
          <p class="mb-0 fw-bold">
            {{ $personal->position_history?->position?->detail_name
              ?? $personal->position_structural_history?->position?->detail_name
              ?? lang('No Position') }}
          </p>
        @endif
        <p class="mb-0">
          {{ $personal->employment_status_history?->employment_status?->detail_name ?? '-' }}
        </p>
      </div>
    </div>
  </div>
</div>