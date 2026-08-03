@extends('layouts.layoutMaster')

@section('title', lang('Attendance Problem'))
@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
    {{-- <script>
        $('document').ready(function() {
        });
    </script> --}}
    <script>
        $(document).ready(function () {
            const $problemType = $('#problemType');
            const $missingType = $('#missing_type');

            function resetTimeFields() {
                $('#checkInContainer, #checkOutContainer, #missingTypeContainer')
                    .addClass('d-none');

                $('#check_in, #check_out, #missing_type')
                    .prop('required', false)
                    .prop('disabled', true);
            }

            function showCheckIn() {
                $('#checkInContainer').removeClass('d-none');

                $('#check_in')
                    .prop('required', true)
                    .prop('disabled', false);
            }

            function showCheckOut() {
                $('#checkOutContainer').removeClass('d-none');

                $('#check_out')
                    .prop('required', true)
                    .prop('disabled', false);
            }

            $problemType.on('change', function () {
                const problem = $(this).val();

                resetTimeFields();
                $missingType.val('');

                // Check In
                if (problem === '1') {
                    showCheckIn();
                }

                // Check Out
                if (problem === '2') {
                    showCheckOut();
                }
            });

            $missingType.on('change', function () {
                const missingType = $(this).val();

                $('#checkInContainer, #checkOutContainer').addClass('d-none');

                $('#check_in, #check_out')
                    .prop('required', false)
                    .prop('disabled', true);

                if (missingType === 'checkin') {
                    showCheckIn();
                }

                if (missingType === 'checkout') {
                    showCheckOut();
                }
            });

            resetTimeFields();

            passphrase_hide_unhide('#btn-passphrase-eye');
            $("#form-absents").on('submit', function(event) {
                event.preventDefault();
                const form = $(this);
                const formData = new FormData();
                formData.append('problem', $("#problemType").val());
                formData.append('passphrase', $("#passphrase").val());
                formData.append('notes', $("#notes").val() ?? "");
                formData.append('date_start', $("#date_start").val() ?? "");
                formData.append('check_in', $("#check_in").val() ?? "");
                formData.append('check_out', $("#check_out").val() ?? "");
                formData.append('reason', $("#reason").val() ?? "");
                if ($("#evidence")[0].files.length > 0) {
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
    <div class="card">
        <div class="card-header">
            <h5 class="m-0 pt-1">{{ lang('Attendance Problem') . ' - ' . lang('Create') }}</h5>
        </div>
        <div class="card-body">
            <form id="form-absents" action="{{ api_url('sipres', '/absents') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="problemType">
                        {{ lang('Problem Type') }}
                        <span class="text-danger">*</span>
                    </label>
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
