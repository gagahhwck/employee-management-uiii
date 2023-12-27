@extends('layouts/layoutMaster')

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
            $(".add-activity").click(function() {
                $("#activityModalLabel").html("Add Activity");
                $("#activityModal form")[0].reset();
                $("#activityModal .invalid-feedback").html("");
                $("#activityModal .form-control").removeClass("is-invalid");
            });

            $(".edit-activity").click(function() {
                $("#activityModalLabel").html("Ubah Activity");
                $("#id").val($(this).data("id"));
                $("#activity").val($(this).data("activity"));
                $("#volume").val($(this).data("volume"));
                $("#description").val($(this).data("description"));
                $("#activityModal .invalid-feedback").html("");
                $("#activityModal .form-control").removeClass("is-invalid");
            });

            ajax_submit('#activityModal form', function(response) {
                if (response.success) {
                    $("#activityModal").modal("hide");
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                }
            });

            if ($("#revision").val() == "") {
                $('.revision').hide();
                $('.passphrase').show();
            } else {
                $('.revision').show();
                $('.passphrase').hide();
            }
            $('input[type=radio][name=acc]').change(function() {
                if (this.value == 2) {
                    $("#revision").val(1);
                    $('.revision').show();
                    $('.passphrase').hide();
                } else {
                    $("#revision").val("");
                    $('.revision').hide();
                    $('.passphrase').show();
                }
            });

            ajax_submit('#form-performance-report', function(response) {});
        });
    </script>
@endsection

@section('content')
    <form id="form-performance-report" class="mb-2"
        action="{{ route('performance-reports.update', $performance_report->id) }}" method="post"
        enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-baseline">
                <div class="">
                    <h5>
                        Daily Performance - Edit
                    </h5>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="date">Date</label>
                    <input @if ($performance_report->created_by->id != session('user')->id) readonly @endif type="date" class="form-control"
                        id="date" name="date" value="{{ $performance_report->date }}">
                    <div class="invalid-feedback"></div>
                </div>
                @role('Pimpinan')
                    <div class="mb-3">
                        <label for="status">Approval Status</label>
                        <div class="mt-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="acc" id="acc1" value="2" {{ $performance_report->status == 2 ? 'checked' : '' }} />
                                <label class="form-check-label" for="acc1">Reject</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="acc" id="acc2" value="1" {{ $performance_report->status == 1 ? 'checked' : '' }} />
                                <label class="form-check-label" for="acc2">Approve</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 revision">
                        <input type="hidden" id="revision" name="revision" value="{{ $performance_report->revision }}">
                        <label for="revision_description">Revision</label>
                        <textarea type="text" class="form-control" id="revision_description" name="revision_description"
                            placeholder="Entry Revision">{{ $performance_report->revision_description }}</textarea>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3 passphrase">
                        <label for="passphrase">Passphrase</label>
                        <input type="password" class="form-control" name="passphrase" id="passphrase" placeholder="************"/>
                        <span class="invalid-feedback"></span>
                    </div>
                @endrole
            </div>
            <div class="card-footer text-end">
                <a class="btn btn-outline-dark" href="{{ route('performance-reports.index') }}">Back</a>
                <a class="btn btn-outline-primary" target="_blank" href="{{ url('storage/performance-reports/Laporan Kinerja - ' . $performance_report->created_by->username . ' - ' . $performance_report->created_by->name . ' - ' . $performance_report->date . '.pdf') }}"><i class="fas fa-file-pdf"></i></a>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
    <div class="card mb-2">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    Activity Daily Performance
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
                                @role('Staff')
                                    <a href="#activityModal" data-bs-toggle="modal" class="btn btn-primary add-activity"><i class="fas fa-plus"></i></a>
                                @endrole
                            @endpermission
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <div class="table-responsive">
                <table class="table table-striped table-hover border-top">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Activity</th>
                            <th>Output</th>
                            <th>Volume</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($performance_report->activities as $activity)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $activity->activity }}</td>
                                <td>
                                    @if ($activity->attachment)
                                        <div class="text center">
                                            <embed src="{{ minio_url($activity->attachment) }}" type="application/pdf" width="100%" height="200px"></embed>
                                            @role('Staff')
                                                <form action="{{ route('activities.destroy_attachment', $activity->id) }}"
                                                    method="post" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-icon" title="Delete output"
                                                        onclick="return confirm('Are you sure want to delete this attachment?')"><i
                                                            class="text-danger fas fa-trash"></i> </button>
                                                </form>
                                            @endrole

                                            <a href="{{ minio_url($activity->attachment) }}" data-fancybox="attachment" title="View output"
                                                class="btn btn-outline-icon"><i class="text-primary fas fa-eye"></i>
                                                </a>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $activity->volume }}</td>
                                <td>{{ $activity->description }}</td>
                                <td>
                                    @role('Staff')
                                    <a href="#activityModal" class="btn btn-icon edit-activity mb-2" title="Edit Activity"
                                        data-bs-toggle="modal" data-id="{{ $activity->id }}"
                                        data-activity="{{ $activity->activity }}" data-volume="{{ $activity->volume }}"
                                        data-description="{{ $activity->description }}"><i class="text-warning fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('activities.destroy', $activity->id) }}" method="post" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-icon mb-2" title="Delete Activity" onclick="return confirm('Are you sure?')"><i class="text-danger fas fa-trash"></i></button>
                                    </form>
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Data Not Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="activityModal" tabindex="-1" aria-labelledby="activityModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('activities.store') }}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="activityModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="performance_report_id" value="{{ $performance_report->id }}">
                        <input type="hidden" id="id" name="id">
                        <div class="mb-3">
                            <label for="activity">Activity</label>
                            <input type="text" name="activity" id="activity" class="form-control"
                                placeholder="Entry Activity">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="volume">Volume</label>
                            <input type="text" name="volume" id="volume" class="form-control"
                                placeholder="Entry Volume">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="attachment">Attachment</label>
                            <input type="file" accept=".pdf" name="attachment" id="attachment" class="form-control"
                                placeholder="Entry Attachment">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control" placeholder="Entry Description"></textarea>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
