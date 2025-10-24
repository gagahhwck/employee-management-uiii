@extends('layouts.layoutMaster')

@section('title', lang('Attendance Problem'))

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
<script>
  $('document').ready(function(){
      passphrase_hide_unhide('#btn-passphrase-eye');
      $("#form-absents").on('submit', function (event) {
          event.preventDefault();
          const form = $(this);
          const formData = new FormData();
          formData.append('id', "{{ $absent->id }}");
          formData.append('problem', 1);
          formData.append('date_start', $("#date_start").val() ?? "");
          formData.append('check_in', $("#check_in").val() ?? "");
          formData.append('check_out', $("#check_out").val() ?? "");
          formData.append('reason', $("#reason").val() ?? "");
          if ($("#evidence")[0].files.length > 0) {
              // formData.append('attachments[0][name]', 'evidence');
              // formData.append('attachments[0][path]', 'sipres/absent/evidence');
              // formData.append('attachments[0][file]', ($("#evidence")[0].files[0]));
              formData.append('evidence', ($("#evidence")[0].files[0]));
          }
          submit_passphrase(form, formData, baseUrl + '/laporan-aplikasi-bermasalah');
      });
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
          <a href="javascript:void(0);">{{ lang('Employee Attendance') }}</a>
      </li>
      <li class="breadcrumb-item">
          <a href="{{ route('attendance.problem') }}">{{ lang('Attendance Problem') }}</a>
      </li>
      <li class="breadcrumb-item active">
        <a href="{{ route('attendance.problem.edit', $absent->id) }}">{{ lang('Edit') }}</a>
      </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header">
      <h5 class="m-0 pt-1">{{ lang('Attendance Problem') . ' - ' . lang('Edit') }}</h5>
  </div>
  <div class="card-body">
    <form id="form-absents" action="{{ api_url('sipres', '/absents') }}" method="post">
        @csrf
        <input type="hidden" name="problem" value="1">
        <input type="hidden" name="id" value="{{ $absent->id }}">
        <div class="mb-3">
            <label for="date_start">{{ lang('Date') }} <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="date" name="date_start" id="date_start" class="form-control pr-3" value="{{ $absent->date_start }}">
            </div>
        </div>
        <div class="mb-3">
            <label for="check_in_check_out">{{ lang('Check In') }} - {{ lang('Check Out') }} <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="time" name="check_in" id="check_in" class="form-control pr-3" value="{{ date('H:i',strtotime($absent->check_in)) }}">
                <span class="input-group-text rounded-0">-</span>
                <input type="time" name="check_out" id="check_out" class="form-control pl-3" value="{{ $absent->check_out ? date('H:i',strtotime($absent->check_out)) : date('H:i',strtotime(setting()->check_out)) }}">
            </div>
        </div>
        <div class="mb-3">
            <label for="reason">{{ lang('Reason') }}</label>
            <textarea name="reason" id="reason" class="form-control">{!! nl2br($absent->reason) !!}</textarea>
        </div>
        <div class="mb-3">
            <label for="evidence">{{ lang('Evidence') }}</label>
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
        <div class="text-end">
          <a href="{{ route('attendance.problem') }}" class="btn btn-sm btn-secondary">{{ lang('Back') }}</a>
          <button type="submit" class="btn btn-sm btn-warning">
              {{ lang('Update') }}
          </button>
        </div>
    </form>
</div>
</div>
@endsection
