<div class="step" data-target="#{{ $id }}">
  <button type="button" class="step-trigger" data-id="{{ $no }}" {{ $data->identify_number ? '' : 'disabled' }}>
    <span class="bs-stepper-icon circle">
      {!! $icon !!}
    </span>
    <span class="bs-stepper-label m-0">{{ $title }}</span>
  </button>
</div>
