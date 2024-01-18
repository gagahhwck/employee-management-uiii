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
      ajax_submit("#form-absents", (response) => location.href = baseUrl + '/laporan-aplikasi-bermasalah');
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
      <a href="{{ route('absents.problem') }}">{{ lang('Apps Problem Report') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('absents.problem.create') }}">{{ lang('Create') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
      <h5 class="m-0 pt-1">{{ lang('Apps Problem Report') .' - '. lang('Create') }}</h5>
  </div>
  <div class="card-body">
      <form id="form-absents" action="{{ api_url('/absents') }}" method="post">
          @csrf
          <input type="hidden" name="problem" value="1">
          <div class="mb-3">
              <label for="date_start">Date <span class="text-danger">*</span></label>
              <div class="input-group">
                  <input type="date" name="date_start" id="date_start" class="form-control pr-3" value="{{ date('Y-m-d') }}">
              </div>
          </div>
          <div class="mb-3">
              <label for="check_in_check_out">Check In - Check Out  <span class="text-danger">*</span></label>
              <div class="input-group">
                  <input type="time" name="check_in" id="check_in" class="form-control pr-3">
                  <span class="input-group-text rounded-0">-</span>
                  <input type="time" name="check_out" id="check_out" class="form-control pl-3">
              </div>
          </div>
          <div class="mb-3">
              <label for="reason">Reason</label>
              <textarea name="reason" id="reason" class="form-control"></textarea>
          </div>
          <div class="mb-3">
              <label for="evidence">Evidence</label>
              <input type="hidden" name="attachments[0][name]" value="evidence">
              <input type="hidden" name="attachments[0][path]" value="sipres/absent/evidence">
              <input accept=".pdf" type="file" name="attachments[0][file]" id="evidence" class="form-control">
          </div>
          <div class="text-end">
            <a href="{{ route('absents.problem') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">
                Submit
            </button>
          </div>
      </form>
  </div>
</div>
@endsection
