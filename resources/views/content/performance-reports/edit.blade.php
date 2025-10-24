@extends('layouts.layoutMaster')

@section('title', 'Daily Performance - Edit')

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
        $(document).ready(function() {
            let passphrase = true;
            $(document).on("click", "#btn-passphrase-eye", function(event) {
                event.preventDefault();
                passphrase = !passphrase;
                if (passphrase) {
                    $("#passphrase").attr('type', 'password');
                    $("#btn-passphrase-eye").html('<i class="fas fa-eye"></i>');
                } else {
                    $("#passphrase").attr('type', 'text');
                    $("#btn-passphrase-eye").html('<i class="fas fa-eye-slash"></i>');
                }
            });
            $(".submitAll").on('click', function(event) {
                event.preventDefault();
                const form = $(this);
                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure you want to ' + $(form).html() + ' this?',
                    html: `
                        <div class="mb-3">
                            <label for="passphrase">Passphrase</label>
                            <div class="input-group">
                                <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="Enter Passphrase">
                                    <a href="#" class="input-group-text" id="btn-passphrase-eye"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="notes">Notes</label>
                            <textarea class="form-control" id="notes" placeholder="Enter Notes"></textarea>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        const formData = new FormData();
                        formData.append('passphrase', $("#passphrase").val() ?? "");
                        formData.append('notes', $("#notes").val() ?? "");

                        return fetch($(form).data('url'), {
                                method: 'POST',
                                headers: {
                                    Authorization: 'Bearer ' + authorization,
                                    'key': apiKey,
                                },
                                body: formData
                            })
                            .then(response => response.json())
                            .then(response => {
                                if (!response.success) {
                                    throw new Error(response.message);
                                }
                                return response;
                            })
                            .catch(error => {
                                Swal.showValidationMessage(
                                    `${error.message}`
                                );
                            });
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: result.value.success ? 'success' : 'error',
                            title: result.value.success ? 'Success' : 'Failed',
                            text: result.value.message
                        });
                        location.href = baseUrl + '/performance-reports'
                    }
                });
            });
            $(".approveAll").on('click', function(event) {
                event.preventDefault();
                const form = $(this);
                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure you want to approve all this?',
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        return fetch($(form).data('url'), {
                                method: 'POST',
                                headers: {
                                    Authorization: 'Bearer ' + authorization,
                                    'key': apiKey,
                                },
                            })
                            .then(response => response.json())
                            .then(response => {
                                if (!response.success) {
                                    throw new Error(response.message);
                                }
                                return response;
                            })
                            .catch(error => {
                                Swal.showValidationMessage(
                                    `${error.message}`
                                );
                            });
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: result.value.success ? 'success' : 'error',
                            title: result.value.success ? 'Success' : 'Failed',
                            text: result.value.message
                        });
                        location.reload();
                    }
                });
            });
            $(".add-activity").click(function() {
                $("#activityModalLabel").html("Add Activity");
                $("#activityModal form")[0].reset();
                $("#attachment-preview").attr('href', '');
                $("#attachment-preview").addClass('d-none');
                $("#activityModal .invalid-feedback").html("");
                $("#activityModal .form-control").removeClass("is-invalid");
            });

            $(".edit-activity").click(function() {
                $("#activityModalLabel").html("Ubah Activity");
                $("#activityModal").modal("show");
                $("#id").val($(this).data("id"));
                $("#activity").val($(this).data("activity"));
                $("#volume").val($(this).data("volume"));
                $("#description").val($(this).data("description"));
                if ($(this).data('attachment')) {
                    $("#attachment-preview").attr('href', $(this).data("attachment"));
                    $("#attachment-preview").removeClass('d-none');
                } else {
                    $("#attachment-preview").attr('href', '');
                    $("#attachment-preview").addClass('d-none');
                }

                $("#activityModal .invalid-feedback").html("");
                $("#activityModal .form-control").removeClass("is-invalid");
            });

            $('#attachment').change(function(){
                if (this.files[0]) {
                  var fileSize = this.files[0].size/1024;
                  if (fileSize > 2048) {
                    $("#btn-save-activity").attr('disabled', true);
                    toastr.error('The attachment may not be greater than 2048 kilobytes.');
                    $("#attachment").addClass('is-invalid');
                    $("#invalid-attachment").html('The attachment may not be greater than 2048 kilobytes.');
                  } else {
                    $("#btn-save-activity").removeAttr('disabled');
                    $("#attachment").removeClass('is-invalid');
                    $("#invalid-attachment").html('');
                  }
                } else {
                  $("#btn-save-activity").removeAttr('disabled');
                  $("#attachment").removeClass('is-invalid');
                  $("#invalid-attachment").html('');
                }
            });

            $(".declined").click(function() {
                $("#activityModalLabel").html("Decline");
                $("#activityModal form")[0].reset();
                $("#activityModal .invalid-feedback").html("");
                $("#activityModal .form-control").removeClass("is-invalid");
            });

            ajax_submit('#form-performance-report', response => location.reload());
            ajax_submit('#form-activity', response => location.reload());
            ajax_submit('.approve', response => location.reload());
            ajax_remove('.remove-activity', response => location.reload());
            ajax_remove('.remove-attachment', response => location.reload());

            $(".reject").click(function() {
                const url = $(this).data('url');
                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    html: `<label class="mb-1">Reason Reject Activity <span class="text-danger">*</span></label><textarea class="form-control" name="reason_reject" id="reason_reject" placeholder="Enter Reason Reject Activity "></textarea>`,
                    inputAttributes: {
                        autocapitalize: 'off'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Reject',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        return fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'key': apiKey,
                                'Authorization': 'Bearer ' + authorization
                            },
                            body: JSON.stringify({
                                reason_reject: $("#reason_reject").val(),
                            })
                        }).then(response => {
                            if (!response.ok) {
                                throw new Error(response.json())
                            }
                            return response.json()
                        }).catch(error => {
                            Swal.showValidationMessage(
                                `Request failed`
                            )
                        })
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        toastr.success('Reject Activity Successful');
                        location.reload();
                    }
                })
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
              <a href="javascript:void(0);">{{ lang('Daily Performance') }}</a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('performance-reports.index') }}">{{ lang('Personal Daily Performance') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <a href="{{ route('performance-reports.edit', $performance_report->id) }}">{{ lang('Create Activity') }} </a>
            </li>
        </ol>
    </nav>
    <div class="alert alert-info">{{ lang('Attention please! for all files the maximum total file size is') }} 15000 KB (15 MB)</div>
    <form id="form-performance-report" class="mb-2"
        action="{{ api_url('lkh', 'performance-reports/' . $performance_report->id) }}" method="post"
        enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-baseline">
                <div class="">
                    <h5>
                        {{ lang('Personal Daily Performance') }} - {{ lang('Edit') }}
                    </h5>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="date">{{ lang('Date') }}</label>
                    <input @if ($performance_report->create_by->id != session('user')->id) readonly @endif type="date" class="form-control"
                        id="date" name="date" value="{{ $performance_report->date }}">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a class="btn btn-outline-dark" href="{{ route('performance-reports.index') }}">Back</a>
                {{-- <a class="btn btn-outline-primary" target="_blank" href="{{ minio_url('LKH UIII/performance-reports/Laporan Kinerja - ' . $performance_report->create_by->username . ' - ' . $performance_report->create_by->name . ' - ' . $performance_report->date . '.pdf') }}"><i class="fas fa-file-pdf"></i></a> --}}
                <button type="submit" class="btn btn-primary">{{ lang('Save') }}</button>
            </div>
        </div>
    </form>
    <div class="card mb-2">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    {{ lang('Personal Activity') }}
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @permission('activity-create')
                                <a href="#activityModal" data-bs-toggle="modal" class="btn btn-primary add-activity"><i
                                        class="fas fa-plus"></i></a>
                            @endpermission
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable">
            <div class="table-responsive">
                <table class="table table-sm table-striped table-hover border-top">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ lang('Activity') }}</th>
                            <th class="text-center">{{ lang('Attachment') }}</th>
                            <th>{{ lang('Volume') }}</th>
                            <th>{{ lang('Description') }}</th>
                            <th class="text-center">{{ lang('Status') }}</th>
                            <th class="text-center">{{ lang('File Size') }}</th>
                            <th class="text-center">{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_file_size = 0;
                        @endphp
                        @forelse ($performance_report->activities as $activity)
                            @php
                                if ($activity->file_size) {
                                    $total_file_size += $activity->file_size;
                                }
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $activity->activity }}</td>
                                <td class="text-center">
                                    @if ($activity->attachment)
                                        <div class="text-center">
                                            <a href="{{ minio_url($activity->attachment) }}" data-fancybox="attachment"
                                                title="View output" class="btn btn-outline-icon"><i
                                                    class="text-primary fas fa-circle-info"></i>
                                            </a>
                                            @if (session('user')->username == $performance_report->created_by && $performance_report->status != 2)
                                                <a href="#" class="mb-1 btn btn-icon remove-attachment"
                                                    title="Delete Attachment"
                                                    data-url="{{ api_url('lkh', 'activities/' . $activity->id . '/attachment') }}">
                                                    <i class="text-danger fas fa-trash"></i>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $activity->volume }}</td>
                                <td>{{ $activity->description }}</td>
                                <td class="text-center">{!! $activity->status == null
                                    ? '<span class="badge bg-secondary">Draft</span>'
                                    : ($activity->status == 0
                                        ? '<span class="badge bg-danger">Rejected</span><br><span class="">' . $activity->reason_reject . '</span>'
                                        : '<span class="badge bg-success">Approved</span>') !!}</td>
                                <td class="text-end">
                                    {{ $activity->file_size ? ceil($activity->file_size / 1024) . ' KB' : '' }}</td>
                                <td class="text-center">
                                  @if ($performance_report->create_by->email == session('user')->email && $performance_report->status != 2)
                                      @permission('activity-edit')
                                        <a href="#activityModal" class="btn btn-icon edit-activity mb-2"
                                          title="Edit Activity" data-bs-toggle="tooltip" data-id="{{ $activity->id }}"
                                          data-activity="{{ $activity->activity }}"
                                          data-volume="{{ $activity->volume }}"
                                          data-attachment="{{ $activity->attachment != null ? minio_url($activity->attachment) : '' }}"
                                          data-description="{{ $activity->description }}"><i
                                            class="text-warning fas fa-pen"></i>
                                        </a>
                                      @endpermission
                                      @permission('activity-delete')
                                        <a href="#" class="mb-2 btn btn-icon remove-activity" title="Delete"
                                          data-bs-toggle="tooltip"
                                          data-url="{{ api_url('lkh', 'activities/' . $activity->id) }}">
                                          <i class="text-danger fas fa-trash"></i>
                                        </a>
                                      @endpermission
                                    @endif
                                    @if ($performance_report->approve_by->email == session('user')->email)
                                        <form class="approve d-inline"
                                            action="{{ api_url('lkh', 'activities/' . $activity->id . '/approve') }}"
                                            method="post">
                                            <button type="submit" class="mb-2 btn btn-icon " title="Approved"
                                                data-bs-toggle="tooltip">
                                                <i class="text-success fas fa-check"></i>
                                            </button>
                                        </form>
                                        <a href="#"
                                            data-url="{{ api_url('lkh', '/activities/' . $activity->id . '/reject') }}"
                                            class="mx-1 mb-2 btn btn-icon btn-sm reject" title="Reject"
                                            data-bs-toggle="tooltip">
                                            <i class="text-danger fas fa-x"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">{{ lang('Data Not Found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-end"><b>{{ lang('Total File Size') }} :<b></td>
                            <td class="text-end"><b>{{ ceil($total_file_size / 1024) . ' KB' }}</b></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @if (count($performance_report->activities) > 0)
            <div class="card-footer text-end">
                @if ($performance_report->create_by->email == session('user')->email)
                    <button class="btn btn-success submitAll" {{ $performance_report->status != 2 ? '' : 'disabled' }}
                        data-url="{{ api_url('lkh', 'performance-reports/' . $performance_report->id . '/submit') }}"
                        type="button">{{ lang('Submit') }}</button>
                @endif
                @if ($performance_report->approve_by->email == session('user')->email)
                    @php
                        $allApproved = true;
                        foreach ($performance_report->activities as $item) {
                            if ($item->status != 1) {
                                $allApproved = false;
                                break;
                            }
                        }
                    @endphp
                    <button class="btn btn-success submitAll" {{ $allApproved ? '' : 'disabled' }}
                        data-url="{{ api_url('lkh', 'performance-reports/' . $performance_report->id . '/approve') }}"
                        type="button">{{ lang('Approve') }}</button>
                    @if (!$allApproved)
                        <button class="btn btn-primary approveAll"
                            data-url="{{ api_url('lkh', 'performance-reports/' . $performance_report->id . '/approve-all-activity') }}"
                            type="button">{{ lang('Check All Activity') }}</button>
                    @endif
                @endif
            </div>
        @endif
    </div>

    <div class="modal fade" id="activityModal" tabindex="-1" aria-labelledby="activityModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-activity" action="{{ api_url('lkh', 'activities') }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="activityModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="performance_report_id" value="{{ $performance_report->id }}">
                        <input type="hidden" id="id" name="id">
                        <div class="mb-3">
                            <label for="activity">{{ lang('Activity') }} <span class="text-danger">*</span></label>
                            <input type="text" name="activity" id="activity" class="form-control"
                                placeholder="Entry Activity" autocomplete="off">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="volume">{{ lang('Volume') }}</label>
                            <input type="text" name="volume" id="volume" class="form-control"
                                placeholder="Entry Volume" autocomplete="off">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="attachment">{{ lang('Attachment') }}</label>
                            <div class="input-group">
                                <input accept=".pdf,.jpg,.jpeg,.png" type="file" name="attachment" id="attachment"
                                    class="form-control">
                                <a href="#" id="attachment-preview" class="d-none btn btn-label-primary"
                                    data-fancybox><i class="fas fa-circle-info"></i></a>
                            </div>
                            <span class="text-danger" id="invalid-attachment"></span>
                        </div>
                        <div class="mb-3">
                            <label for="description">{{ lang('Description') }}</label>
                            <textarea name="description" id="description" class="form-control" placeholder="Entry Description"
                                autocomplete="off"></textarea>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="btn-save-activity">{{ lang('Save') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ lang('Close') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
