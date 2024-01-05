@extends('layouts/layoutMaster')

@section('title', lang('Absences'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s ease-in-out;
        }

        .image:hover {
            box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.1);
        }
    </style>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $('document').ready(function(){
        ajax_submit("#form-absents", (response) => location.href = baseUrl + '/ketidakhadiran');
    });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Absents') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('absents.Absences') }}">{{ lang('Absences') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('ketidakhadiran.edit', $absent->id) }}">{{ lang('Edit') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
      <h5 class="m-0 pt-1">{{ lang('Absences') . ' - ' . lang('Edit') }}</h5>
  </div>
  <div class="card-body">
      <form id="form-absents" action="{{ api_url('/absents') }}" method="post">
          @csrf
          <input type="hidden" name="id" value="{{ $absent->id }}">
          <div class="mb-3">
              <label for="date">Date</label>
              <div class="input-group">
                  <input type="date" name="date_start" id="date_start" class="form-control pr-3" value="{{ $absent->date_start }}">
                  <span class="input-group-text rounded-0">to</span>
                  <input type="date" name="date_end" id="date_end" class="form-control pl-3" value="{{ $absent->date_end }}">
              </div>
          </div>
          <div class="mb-3">
              <label for="present_status_id">Status Present</label>
              <select class="form-control" name="present_status_id" id="present_status_id">
                  <option value="">Select Status Present</option>
                  @foreach ($present_statuses as $item)
                      <option value="{{ $item->id }}" {{ $item->id == $absent->present_status_id ? 'selected' : '' }}>{{ $item->name }}</option>
                  @endforeach
              </select>
          </div>
          <div class="mb-3">
              <label for="reason">Reason</label>
              <textarea name="reason" id="reason" class="form-control">{!! nl2br($absent->reason) !!}</textarea>
          </div>
          <div class="mb-3">
              <label for="evidence">Evidence <span class="text-danger">(* Please attach a photo of proof of activity if on a business trip etc)</span></label>
              <div class="input-group">
                  <input type="hidden" name="attachments[0][name]" value="evidence">
                  <input type="hidden" name="attachments[0][path]" value="sipres/absent/evidence">
                  <input accept=".pdf" type="file" name="attachments[0][file]" id="evidence" class="form-control">
                  @if ($absent->evidence)
                      <div class="input-group-append">
                          <a href="{{ minio_url($absent->evidence) }}" class="btn btn-success" data-fancybox>
                              <i class="fas fa-file-alt"></i>
                          </a>
                      </div>
                  @endif
              </div>
          </div>
          <div class="card-footer text-end">
            <a href="{{ route('absents.Absences') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-warning">
                Submit
            </button>
          </div>
      </form>
  </div>
</div>
@endsection
