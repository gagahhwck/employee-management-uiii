@extends('layouts/layoutMaster')

@section('title', lang('Absences'))
@section('vendor-style')
@endsection

@section('vendor-script')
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
      <a href="{{ route('ketidakhadiran.create') }}">{{ lang('Create') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
      <h5 class="m-0 pt-1">{{ lang('Absences') }} - {{ lang('Create') }}</h5>
  </div>
  <div class="card-body">
      <form id="form-absents" action="{{ api_url('/absents') }}" method="post">
          @csrf
          <div class="mb-3">
              <label for="date">Date <span class="text-danger">*</span></label>
              <div class="input-group">
                  <input type="date" name="date_start" id="date_start" class="form-control pr-3" value="{{ date('Y-m-d') }}">
                  <span class="input-group-text rounded-0">to</span>
                  <input type="date" name="date_end" id="date_end" class="form-control pl-3" value="{{ date('Y-m-d') }}">
              </div>
          </div>
          <div class="mb-3">
              <label for="present_status_id">Status Present <span class="text-danger">*</span></label>
              <select class="form-control" name="present_status_id" id="present_status_id">
                  <option value="">Select Status Present</option>
                  @foreach ($present_statuses as $item)
                      <option value="{{ $item->id }}">{{ $item->name }}</option>
                  @endforeach
              </select>
          </div>
          <div class="mb-3">
              <label for="reason">Reason</label>
              <textarea name="reason" id="reason" class="form-control"></textarea>
          </div>
          <div class="mb-3">
              <label for="evidence">Evidence <span class="text-danger">(* Please attach a photo of proof of activity if on a business trip etc)</span></label>
              <input type="hidden" name="attachments[0][name]" value="evidence">
              <input type="hidden" name="attachments[0][path]" value="sipres/absent/evidence">
              <input accept=".pdf" type="file" name="attachments[0][file]" id="evidence" class="form-control">
          </div>
          <div class="card-footer text-end">
              <a href="{{ route('absents.Absences') }}" class="btn btn-secondary">Back</a>
              <button type="submit" class="btn btn-primary btn-block float-right">
                Submit
            </button>
          </div>
      </form>
  </div>
</div>
@endsection
