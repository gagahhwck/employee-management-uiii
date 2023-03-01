@extends('layouts/layoutMaster')

@section('title', 'Daily Performance')

@section('vendor-style')
@endsection

@section('vendor-script')
@endsection

@section('page-style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .pdf-body {
            background-image: url('/img/loading.gif');
            background-repeat: no-repeat;
            background-position: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #444;
            line-height: 27px;
        }

        .select2-container .select2-selection--single {
            box-sizing: border-box;
            cursor: pointer;
            display: block;
            height: 38px;
            user-select: none;
            -webkit-user-select: none;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 35px;
            position: absolute;
            top: 1px;
            right: 1px;
            width: 20px;
        }
    </style>
@endsection

@section('page-script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @permission('performance-report-archive')
        <script>
            $(document).ready(function() {
                $("#formArchive").submit(function(event) {
                    event.preventDefault();
                    let url = $(this).attr('action');
                    let data = $(this).serialize();
                    $("#embed-archive").attr('src', url + '?' + data);
                    $(".pdf-body").removeClass('d-none');
                });
                $("#archiveModal").on('hidden.bs.modal', function() {
                    $("#embed-archive").attr('src', '');
                    $(".pdf-body").addClass('d-none');
                });
                $("#created_by").select2({
                    placeholder: "Pilih Employee",
                    allowClear: true,
                    width: '100%',
                    parent: $('#archiveModal'),
                    ajax: {
                        url: $("meta[name='base-url']").attr('content') + "/api/staff-list",
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data, function(item) {
                                    return {
                                        text: item.name,
                                        id: item.id
                                    }
                                })
                            };
                        },
                        cache: true
                    },
                });
            });
        </script>
    @endpermission
    <script>
        $(document).ready(function() {
            $('#pdfModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget)
                var url = button.data('url')
                var modal = $(this)
                modal.find('#embed-pdf').attr('src', url)
            });
            $(".remove").click(function(event) {
                event.preventDefault();
                let text = $(this).html();
                let btn = $(this);
                Swal.fire({
                    title: "Are you sure delete?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((confirm) => {
                    if (confirm) {
                        $.ajax({
                            url: baseUrl + '/performance-reports/' + btn.data('id'),
                            type: 'DELETE',
                            data: {
                                _token: csrfToken
                            },
                            beforeSend: function() {
                                btn.html('<i class="fas fa-spinner fa-spin"></i>');
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    btn.closest('tr').remove();
                                } else {
                                    toastr.error(response.message);
                                }
                            },
                            error: function(xhr, status, error) {
                                toastr.error(xhr.message);
                            },
                            complete: function() {
                                btn.html(text);
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                @permission('performance-report-create')
                    <a class="btn btn-primary" href="{{ route('performance-reports.create') }}">
                        <i class="fas fa-plus"></i>
                    </a>
                @endpermission
                @permission('performance-report-archive')
                    <a class="btn btn-success" href="#archiveModal" data-toggle="modal">
                        <i class="fas fa-archive"></i> Create Archive Performance Report
                    </a>
                @endpermission
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            @if (!hasRole('Staff'))
                                <th>Employee</th>
                            @endif
                            <th>Date</th>
                            <th>Activity</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Action</ths>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                                @if (!hasRole('Staff'))
                                    <td>{{ isset($item->created_by) ? $item->created_by->name : '' }}</td>
                                @endif
                                <td>{{ hari(date('N', strtotime($item->date))) }}, {{ tgl($item->date) }}</td>
                                <td>
                                    <ul class="pl-4">
                                        @foreach ($item->activities as $activity)
                                            <li>{{ $activity->activity }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{!! $item->display_status !!}</td>
                                <td>{{ tgl(date('Y-m-d', strtotime($item->created_at))) . ' - ' . date('H:i', strtotime($item->created_at)) }}
                                </td>
                                <td>{{ tgl(date('Y-m-d', strtotime($item->updated_at))) . ' - ' . date('H:i', strtotime($item->updated_at)) }}
                                </td>
                                <td>
                                    <a class="mb-1 btn btn-primary"
                                        href="{{ route('performance-reports.show', $item->id) }}"><i
                                            class="fas fa-eye"></i></a>

                                    <button type="button" class="mb-1 btn btn-info" data-toggle="modal"
                                        data-target="#pdfModal"
                                        data-url="{{ route('performance-reports.pdf', $item->id) }}">
                                        <i class="fas fa-file-pdf"></i>
                                    </button>

                                    @permission('performance-report-edit')
                                        @if ((hasRole('Staff') || $item->created_by->id == session('user')->id) && $item->status == 0)
                                            <a class="mb-1 btn btn-warning"
                                                href="{{ route('performance-reports.edit', $item->id) }}"><i
                                                    class="fas fa-pen"></i></a>
                                        @endif

                                        @role('Pimpinan')
                                            <a class="mb-1 btn btn-warning"
                                                href="{{ route('performance-reports.edit', $item->id) }}"><i
                                                    class="fas fa-pen"></i></a>
                                        @endrole
                                    @endpermission

                                    @permission('performance-report-delete')
                                        @if ($item->status == 0)
                                            <button type="button" class="mb-1 btn btn-danger remove"
                                                data-id="{{ $item->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    @endpermission
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Data Not Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
            @include('_partials.pagination', ['paginator' => $response])
        </div>
    </div>

    <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfModalLabel">Daily Performance Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="pdf-body">
                        <iframe id="embed-pdf" src="" frameborder="0" width="100%" height="450px"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="archiveModal" aria-labelledby="archiveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="archiveModalLabel">Archive Performance Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formArchive" action="{{ route('performance-reports.archive') }}" method="get">
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="created_by">Employee</label>
                                    <select class="form-control" name="created_by" id="created_by" required></select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="date_start">Date Start</label>
                                    <input type="date" class="form-control" name="date_start" id="date_start" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="date_end">Date End</label>
                                    <input type="date" class="form-control" name="date_end" id="date_end" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-block">Create Archive</button>
                            </div>
                        </div>
                    </form>
                    <div class="pdf-body d-none mt-3">
                        <iframe id="embed-archive" src="" frameborder="0" width="100%"
                            height="450px"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
