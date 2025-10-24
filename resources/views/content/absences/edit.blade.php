@extends('layouts.layoutMaster')

@section('title', lang('Absences'))

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
    <script>
        $('document').ready(function() {
            passphrase_hide_unhide('#btn-passphrase-eye');
            if ($('#present_status_id').val() == '2') {
                $(".detail_present_status").removeClass("d-none");
                $('#detail_present_status_id').select2(data_select2({
                    placeholder: 'Select Detail Present Status',
                    url: "{{ config('api.sipres') }}" + '/presents/detail-status-absent?present_status_id=' + $(
                        "#present_status_id").val(),
                    callback: (response) => response.data.map(function(item) {
                        return {
                            id: item.id,
                            text: item.name,
                        }
                    })
                }));
                $('.evidence').addClass("d-none");
            } else {
                $(".detail_present_status").addClass("d-none");
                $('.evidence').removeClass("d-none");
            }
            $("#detail_present_status_id").change(function(event) {
                if ($(this).val() == '3') {
                    $('.evidence').removeClass("d-none");
                } else {
                    $('.evidence').addClass("d-none");
                }
            });
            $("#present_status_id").change(function(event) {
                if ($(this).val() == '2') {
                    $(".detail_present_status").removeClass("d-none");
                    $('#detail_present_status_id').select2(data_select2({
                        placeholder: 'Select Detail Present Status',
                        url: "{{ config('api.sipres') }}" + '/presents/detail-status-absent?present_status_id=' + $(
                            "#present_status_id").val(),
                        callback: (response) => response.data.map(function(item) {
                            return {
                                id: item.id,
                                text: item.name,
                            }
                        })
                    }));
                    $('.evidence').addClass("d-none");
                } else {
                    $(".detail_present_status").addClass("d-none");
                    $('.evidence').removeClass("d-none");
                }
            });
            $("#form-absents").on('submit', function(event) {
                event.preventDefault();
                const form = $(this);
                const formData = new FormData();
                formData.append('id', "{{ $absent->id }}");
                formData.append('present_status_id', $("#present_status_id").val() ?? '');
                formData.append('detail_present_status_id', $("#detail_present_status_id").val() ?? '');
                formData.append('date_start', $("#date_start").val() ?? '');
                formData.append('date_end', $("#date_end").val() ?? '');
                formData.append('reason', $("#reason").val() ?? '');
                if ($("#evidence")[0].files.length > 0) {
                    formData.append('evidence', ($("#evidence")[0].files[0]));
                }
                submit_passphrase(form, formData, baseUrl + '/ketidakhadiran');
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
                <a href="{{ route('attendance.my-leave') }}">{{ lang('Absences') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <a href="#">{{ lang('Edit') }}</a>
            </li>
        </ol>
    </nav>
    <div class="card">
        <div class="card-header">
            <h5 class="m-0 pt-1">{{ lang('Absences') . ' - ' . lang('Edit') }}</h5>
        </div>
        <div class="card-body">
            <form id="form-absents" action="{{ api_url('sipres', '/absents') }}" method="post">
                @csrf
                <input type="hidden" name="id" value="{{ $absent->id }}">
                <div class="mb-3">
                    <label for="date">Date</label>
                    <div class="input-group">
                        <input type="date" name="date_start" id="date_start" class="form-control pr-3"
                            value="{{ $absent->date_start }}">
                        <span class="input-group-text rounded-0">to</span>
                        <input type="date" name="date_end" id="date_end" class="form-control pl-3"
                            value="{{ $absent->date_end }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="present_status_id">Status Present</label>
                    <select class="form-control" name="present_status_id" id="present_status_id">
                        <option value="">Select Status Present</option>
                        @foreach ($present_statuses as $item)
                            <option value="{{ $item->id }}"
                                {{ $item->id == $absent->present_status_id ? 'selected' : '' }}>{{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 d-none detail_present_status">
                  <label for="detail_present_status_id">{{ lang('Leave Detail') }} <span class="text-danger">*</span></label>
                  <select class="form-control" name="detail_present_status_id" id="detail_present_status_id">
                    @if ($absent->detail_present_status_id)
                      <option value="{{ $absent->detail_present_status_id }}" selected>{{ $absent->detail_present_status->name ?? '-' }}</option>
                    @endif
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
                        <input accept=".pdf" type="file" name="attachments[0][file]" id="evidence"
                            class="form-control">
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
                    <a href="{{ route('attendance.my-leave') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-warning">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
