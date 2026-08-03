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
        
        <div class="mb-3">
            <label for="date_check_in">{{ lang('Date') }} - {{ lang('Check In') }}<span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="date" name="date_start" id="date_start" class="form-control pr-3" value="{{ $absent->date_start }}">
                <span class="input-group-text rounded-0">-</span>
                <input type="time" name="check_in" id="check_in" class="form-control pr-3" value="{{ date('H:i',strtotime($absent->check_in)) }}">
            </div>
        </div>
        <div class="mb-3">
            <label for="reason">{{ lang('Reason') }}</label>
            <textarea name="reason" id="reason" class="form-control">{!! nl2br($absent->reason) !!}</textarea>
        </div>
        <div class="mb-3">
            <label for="evidence">{{ lang('Evidence') }}</label>
            <div class="input-group">
                <input accept=".pdf" type="file" name="evidence" id="evidence" class="form-control">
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
    <form id="form-absents" action="{{ api_url('sipres', '/absents') }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $absent->id }}">
        <div class="mb-3">
            <label for="problemType">{{ lang('Problem Type') }}<span class="text-danger">*</span></label>
            <select name="problem" id="problemType" class="form-control" required>
                <option value="">{{ lang('Select Problem Type') }}</option>
                <option value="1">{{ lang('Check In') }}</option>
                <option value="2">{{ lang('Check Out') }}</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="date_start">{{ lang('Date') }} <span class="text-danger">*</span></label>
            <input type="date" name="date_start" id="date_start" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="mb-3 d-none" id="checkInContainer">
            <label for="check_in">{{ lang('Check In') }}<span class="text-danger">*</span></label>
            <input type="time" name="check_in" id="check_in" class="form-control" value="{{ date('H:i') }}">
        </div>
        <div class="mb-3 d-none" id="checkOutContainer">
            <label for="check_out">{{ lang('Check Out') }} <span class="text-danger">*</span></label>
            <input type="time" name="check_out" id="check_out" class="form-control" value="{{ date('H:i') }}">
        </div>
        <div class="mb-3 d-none" id="missingTypeContainer">
            <label for="missing_type"> {{ lang('Missing Type') }} <span class="text-danger">*</span></label>
            <select name="missing_type" id="missing_type" class="form-control">
                <option value="">{{ lang('Select Missing Type') }}</option>
                <option value="checkin">{{ lang('Missing Check In') }}</option>
                <option value="checkout">{{ lang('Missing Check Out') }}</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="reason">{{ lang('Reason') }}</label>
            <textarea name="reason" id="reason" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="evidence">
                {{ lang('Evidence') }}
                <span class="text-danger">*</span>
            </label>
            <input accept="image/png,image/gif,image/jpeg,image/jpg" type="file" name="evidence" id="evidence" class="form-control">
        </div>
        <div class="text-end">
            <a href="{{ route('attendance.problem') }}"
            class="btn btn-sm btn-secondary">
                {{ lang('Back') }}
            </a>
            <button type="submit" class="btn btn-primary btn-sm">
                {{ lang('Submit') }}
            </button>
        </div>
    </form>
</div>
</div>
@endsection
