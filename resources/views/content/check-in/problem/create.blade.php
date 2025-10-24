@extends('layouts.layoutMaster')

@section('title', lang('Attendance Problem'))
@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
    <script>
        $('document').ready(function() {
            passphrase_hide_unhide('#btn-passphrase-eye');
            $("#form-absents").on('submit', function(event) {
                event.preventDefault();
                const form = $(this);
                const formData = new FormData();
                formData.append('problem', 1);
                formData.append('passphrase', $("#passphrase").val() ?? "");
                formData.append('notes', $("#notes").val() ?? "");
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
                submit_passphrase(form, formData, baseUrl + '/laporan-aplikasi-bermasalah')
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
          <li class="breadcrumb-item active" aria-current="page">{{ lang('Create') }}</li>
      </ol>
    </nav>
    <div class="mb-3 bg-warning rounded-3 p-3 text-white">
      <h5 class="m-0">*{{ lang('Attention') }}!</h5>
      <ul>
        <li>{{ lang('Make sure you report this Attendance Problem when you want to check out, and attach proof of the error in the morning.') }}</li>
        <li>{{ lang('This Attendance Problem report requires approval by leader') }}</li>
      </ul>
    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="m-0 pt-1">{{ lang('Attendance Problem') . ' - ' . lang('Create') }}</h5>
        </div>
        <div class="card-body">
            <form id="form-absents" action="{{ api_url('sipres', '/absents') }}" method="post">
                @csrf
                <input type="hidden" name="problem" value="1">
                <div class="mb-3">
                    <label for="date_start">{{ lang('Date') }} <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="date" name="date_start" id="date_start" class="form-control pr-3"
                            value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="check_in_check_out">{{ lang('Check In') }} - {{ lang('Check Out') }} <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="time" name="check_in" id="check_in" class="form-control pr-3">
                        <span class="input-group-text rounded-0">-</span>
                        <input type="time" name="check_out" id="check_out" class="form-control pl-3">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="reason">{{ lang('Reason') }}</label>
                    <textarea name="reason" id="reason" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label for="evidence">{{ lang('Evidence') }} <span class="text-danger">*</span></label>
                    <input type="hidden" name="attachments[0][name]" value="evidence">
                    <input type="hidden" name="attachments[0][path]" value="sipres/absent/evidence">
                    <input accept="image/png, image/gif, image/jpeg, image/jpg" type="file" name="attachments[0][file]" id="evidence" class="form-control">
                </div>
                <div class="text-end">
                    <a href="{{ route('attendance.problem') }}" class="btn btn-sm btn-secondary">{{ lang('Back') }}</a>
                    <button type="submit" class="btn btn-primary btn-sm">
                        {{ lang('Submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
