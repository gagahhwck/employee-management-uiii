@extends('layouts/layoutMaster')

@section('title', lang('Leave'))

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/moment.min.js"></script>
@endsection

@section('page-style')
    <style>
        .pdf-body {
            background-image: url('/assets/img/loading.gif');
            background-repeat: no-repeat;
            background-position: center;
        }

        .profile-pic {
            width: 150px;
            /* adjust as needed */
            height: 150px;
            /* adjust as needed */
            border-radius: 50%;
            object-fit: cover;
            object-position: top;
        }
    </style>
@endsection

@section('page-script')
    <script>
        sort_table();
        $('document').ready(function() {
            ajax_submit("#form-absents", (response) => location.href = baseUrl + '/ketidakhadiran');
            ajax_remove('.remove', (response) => location.href = baseUrl + '/ketidakhadiran');
            $('.btn-view-pdf').click(function (event) {
                event.preventDefault();
                $("#iframe-pdf").attr('src', 'https://e-office.uiii.ac.id/pdf-js?url_pdf='+ $(this).data('url'));
                $("#btn-download").attr('href', $(this).data('url'));
                $("#modal-view-pdf").modal('show');
            });
            $(".status").click(function () {
                Swal.fire({
                    title: 'Please Wait !',
                    html: 'Processing...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                });
                $.get($(this).data('url'), function (response) {
                    Swal.close();
                    $("#modal-status").modal('show');
                    html  = '<ul class="mb-0">';
                    $.each(response.data.approvals, function (key, item) {
                        html += `<li class="mb-3">${item.user.name}<br>`;
                        html += `<span class="badge bg-footer-theme mb-1">${item.user.mapping_employee_user?.employee?.position_history?.position.detail_name.replace(/\b[a-z]/g, (letter) => letter.toUpperCase())}</span><br>`;
                        if (response.data.status != 4) {
                            if (item.status == 0) {
                                html += '<span class="badge bg-info">Pending</span>';
                            } else if (item.status == 1) {
                                html += '<span class="badge bg-success">Approved</span>';
                                html += ` <span class="badge bg-info">at ${moment(item.updated_at).format('dddd, MMMM Do YYYY, h:mm:ss a')}</span>`;
                            } else {
                                html += '<span class="badge bg-danger">Reject</span>';
                                html += ` <span class="badge bg-info">at ${moment(item.updated_at).format('dddd, MMMM Do YYYY, h:mm:ss a')}</span>`;
                            }
                            html += `<br><span class="badge bg-label-light">${item.notes ?? ''}</span>`;
                        }
                    });
                    html += '</ul>';
                    $("#modal-status-body").html(html);
                });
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
            <li class="breadcrumb-item active">
                <a href="{{ route('absents.Absences') }}">{{ lang('Leave') }}</a>
            </li>
        </ol>
    </nav>
    <div class="row justify-content-center">
        @foreach ($response->cuti as $item)
            <div class="col-xl-3 col-lg-4 col-6 mb-3">
                <div class="card card-stats mb-4 mb-xl-0">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <h6 class="card-title text-uppercase mb-2">{{ $item->name }}</h6>
                                <span class="h4 mb-0">{{ $item->count }}</span>
                            </div>
                            <div class="col-auto">
                                <div class="icon icon-shape  rounded-circle"><i class="fas fa-2x fa-user-clock"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    {{ lang('Leave') }}
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" placeholder="Search"
                            value="{{ request()->q }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="{{ route('ketidakhadiran.create') }}" class="btn btn-primary" data-bs-toggle="tooltip"
                            title="Add New Absent" style="z-index: 0;"><i class="fas fa-plus"></i></a>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th class="align-middle">
                                <a href="#" class="th-link" data-sort="user_id">{{ lang('Employee') }}</a>
                            </th>
                            <th class="align-middle">
                                <a href="#" class="th-link" data-sort="letter_number">{{ lang('Letter Number') }}</a>
                            </th>
                            <th class="align-middle text-center">
                                <a href="#" class="th-link" data-sort="present_status_id">{{ lang('Absence Status') }}</a>
                            </th>
                            <th class="align-middle text-center">
                                <a href="#" class="th-link" data-sort="date_start">{{ lang('Date') }}</a>
                            </th>
                            <th class="align-middle text-center">{{ lang('Total Day') }}</th>
                            <th class="align-middle">{{ lang('Reason') }}</th>
                            <th class="align-middle text-center">{{ lang('Status') }}</th>
                            <th class="align-middle text-center">{{ lang('Action') }}</th>
                            <th class="align-middle text-center">
                                <a href="#" class="th-link" data-sort="created_at">{{ lang('Created At') }}</a>
                            </th>
                            <th class="align-middle text-center">
                                <a href="#" class="th-link" data-sort="updated_at">{{ lang('Updated At') }}</a>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                                <td class="align-middle" style="text-wrap: nowrap">
                                    @if ($item->user)
                                        <div class="d-inline-flex">
                                            <a href="{{ $item->user->avatar ? minio_url($item->user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="avatar me-3">
                                                <img alt="Image placeholder" src="{{ $item->user->avatar ? minio_url($item->user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" class="rounded-circle" style="">
                                            </a>
                                            <div>
                                                <span class="name mb-0 text-sm">{{ $item->user->name }}</span><br>
                                                <span class="name mb-0 text-muted" style="font-size: 10pt">{{ $item->user->username }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                                <td class="align-middle">{{ $item->letter_number }}</td>
                                <td class="align-middle text-center">
                                    {{ $item->detail_present_status_id ? $item->detail_present_status->name : $item->present_status->name }}
                                </td>
                                <td class="align-middle text-center">
                                    @if (in_array($item->present_status_id, [9, 11]))
                                        {{ date('l', strtotime($item->date_start)) }} <br>
                                        {{ date('F j, Y', strtotime($item->date_start)) }} <br>
                                        ({{ date('H:i', strtotime($item->check_in)) }}{{ $item->check_out ? ' - ' . date('H:i', strtotime($item->check_out)) : '' }})
                                    @else
                                        {{ date('l', strtotime($item->date_start)) }} <br>
                                        {{ date('F j, Y', strtotime($item->date_start)) }} @if ($item->date_start != $item->date_end)
                                            <br>to<br> {{ date('l', strtotime($item->date_end)) }}
                                            <br>{{ date('F j, Y', strtotime($item->date_end)) }}
                                        @endif
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    {{ day_work($item->date_start, $item->date_end) }}
                                </td>
                                <td class="align-middle" style="text-wrap: wrap">{{ $item->reason }}</td>
                                <td class="align-middle text-center" style="text-wrap: wrap">
                                    <a href="#modal-status" class="status" data-url="{{ api_url("/absents/$item->id") }}">{!! $item->status_display !!}</a>
                                </td>
                                <td class="align-middle text-center">
                                    @if (($item->status == 0 || $item->status == 3) && $item->user_id == session('user')->username)
                                        @permission('absent-edit')
                                            <a href="{{ route('ketidakhadiran.edit', $item->id) }}" class="btn" title="Edit" data-bs-toggle="tooltip">
                                                <i class="fas fa-edit text-success"></i>
                                            </a>
                                        @endpermission
                                        @permission('absent-delete')
                                            <a href="#" data-url="{{ api_url('/absents/' . $item->id) }}" class="btn remove" title="Delete/Cancel" data-bs-toggle="tooltip">
                                                <i class="fas fa-ban text-danger"></i>
                                            </a>
                                        @endpermission
                                    @endif
                                    @if ($item->file_pdf)
                                        <a href="#modal-view-pdf" data-url="{{ minio_url($item->file_pdf) }}"
                                            class="m-2 btn btn-icon btn-sm btn-view-pdf"
                                            title="Surat {{ $item->detail_present_status_id ? $item->detail_present_status->name : $item->present_status->name }}"
                                            data-bs-toggle="tooltip">
                                            <i class="fas fa-file-alt text-info"></i>
                                        </a>
                                    @endif
                                    @if ($item->evidence)
                                        @if (pathinfo($item->evidence, PATHINFO_EXTENSION) == 'pdf')
                                            <a href="#modal-view-pdf" data-url="{{ minio_url($item->evidence) }}"
                                                class="m-2 btn btn-icon btn-sm btn-view-pdf" title="Evidence"
                                                data-bs-toggle="tooltip">
                                                <i class="fas fa-file-alt"></i>
                                            </a>
                                        @else
                                            <a href="{{ minio_url($item->evidence) }}" class="m-2 btn btn-icon btn-sm"
                                                data-fancybox title="Evidence" data-bs-toggle="tooltip">
                                                <i class="fas fa-file-alt"></i>
                                            </a>
                                        @endif
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    {{ date('l', strtotime($item->created_at)) }} <br>
                                    {{ date('F j, Y', strtotime($item->created_at)) }} <br>
                                    {{ date('H:i:s', strtotime($item->created_at)) }}
                                </td>
                                <td class="align-middle text-center">
                                    {{ date('l', strtotime($item->updated_at)) }} <br>
                                    {{ date('F j, Y', strtotime($item->updated_at)) }} <br>
                                    {{ date('H:i:s', strtotime($item->updated_at)) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">{{ lang('No data available') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            @include('_partials.pagination', ['paginator' => $response])
        </div>
    </div>

    <div class="modal fade" id="modal-status" tabindex="-1" role="dialog" aria-labelledby="statusLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Status</h5>
                    <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-status-body"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-view-pdf" tabindex="-1" role="dialog" aria-labelledby="viewPdfLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail</h5>
                    <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe id="iframe-pdf" class="w-100" height="900px;" src="" frameborder="0"></iframe>
                    <div class="text-center mt-3">
                        <a target="_blank" id="btn-download" href="" class="btn btn-success">
                            Download <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
