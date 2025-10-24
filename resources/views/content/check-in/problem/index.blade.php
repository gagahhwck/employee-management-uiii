@extends('layouts.layoutMaster')

@section('title', lang('Attendance Problem'))

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .pdf-body {
            background-image: url('/assets/img/loading.gif');
            background-repeat: no-repeat;
            background-position: center;
        }
    </style>
@endsection

@section('page-script')
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script>
        sort_table();
        $('document').ready(function() {
            ajax_remove('.remove', response => location.reload());
            $('.btn-view-pdf').click(function(event) {
                event.preventDefault();
                $("#iframe-pdf").attr('src', $(this).data('url'));
                $("#modal-view-pdf").modal('show');
            });
            $(".status").click(function() {
                Swal.fire({
                    title: 'Please Wait !',
                    html: 'Processing...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                });
                $.get($(this).data('url'), function(response) {
                    Swal.close();
                    $("#modal-status").modal('show');
                    html = '<ul class="mb-0">';
                    $.each(response.data.approvals, function(key, item) {
                        html += `<li class="mb-3">${item.user.name}<br>`;
                        html +=
                            `<span class="badge bg-footer-theme mb-1">${item.user.mapping_employee_user?.employee?.position_history?.position.detail_name.replace(/\b[a-z]/g, (letter) => letter.toUpperCase())}</span><br>`;
                        if (response.data.status != 4) {
                            if (item.status == 0) {
                                html += '<span class="badge bg-info">Pending</span>';
                            } else if (item.status == 1) {
                                html += '<span class="badge bg-success">Approved</span>';
                                html +=
                                    ` <span class="badge bg-info">at ${moment(item.updated_at).format('dddd, MMMM Do YYYY, h:mm:ss a')}</span>`;
                            } else {
                                html += '<span class="badge bg-danger">Reject</span>';
                                html +=
                                    ` <span class="badge bg-info">at ${moment(item.updated_at).format('dddd, MMMM Do YYYY, h:mm:ss a')}</span>`;
                            }
                            html +=
                                `<br><span class="badge bg-label-light">${item.notes ?? ''}</span>`;
                        }
                    });
                    html += '</ul>';
                    $("#modal-status-body").html(html);
                });
            });

            $('#month').change(function(){
              let month_val = $(this).val();
              $('#filters-month').val(month_val.split('-')[1]);
              $('#filters-year').val(month_val.split('-')[0]);
              $('#month').val(month_val);
              $('form').submit();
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
                <a href="{{ route('attendance.problem') }}">{{ lang('Attendance Problem') }}</a>
            </li>
        </ol>
    </nav>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    {{ lang('Attendance Problem') }}
                </h5>
            </div>
            <div class="">
                <form>
                    <div class="input-group">
                      <input type="month" class="form-control" id="month">
                      <input type="hidden" name="filters[month]" id="filters-month">
                      <input type="hidden" name="filters[year]" id="filters-year">
                      <input type="text" class="form-control" name="q" placeholder="Search" value="{{ request()->q }}">
                      <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i>
                      </button>
                      <a href="{{ route('attendance.problem.create') }}" class="btn btn-primary" data-bs-toggle="tooltip"
                        title="Add New Absent" style="z-index: 0;"><i class="fas fa-plus"></i>
                      </a>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th class="align-middle"><a href="#" class="th-link" data-sort="user_id">{{ lang('Employee') }}</a></th>
                            <th class="align-middle text-center">{{ lang('Present Status') }}</th>
                            <th class="align-middle text-center">{{ lang('Date') }}</th>
                            <th class="align-middle text-center">{{ lang('Check In') }}</th>
                            <th class="align-middle text-center">{{ lang('Check Out') }}</th>
                            <th class="align-middle">{{ lang('Reason') }}</th>
                            <th class="align-middle text-center">{{ lang('Approval') }}</th>
                            <th class="align-middle text-center">{{ lang('Action') }}</th>
                            <th class="align-middle text-center"><a href="#" class="th-link"
                                    data-sort="created_at">{{ lang('Created At') }}</a></th>
                            <th class="align-middle text-center"><a href="#" class="th-link"
                                    data-sort="updated_at">{{ lang('Updated At') }}</a></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                                <td class="align-middle" style="text-wrap: nowrap">
                                    @if ($item->user)
                                        <div class="d-inline-flex">
                                            <a href="{{ $item->user->avatar ? minio_url($item->user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}"
                                                data-fancybox class="avatar me-3">
                                                <img alt="Image placeholder"
                                                    src="{{ $item->user->avatar ? minio_url($item->user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}"
                                                    class="rounded-circle" style="">
                                            </a>
                                            <div>
                                                <span class="name mb-0 text-sm">{{ $item->user->name }}</span><br>
                                                <span class="name mb-0 text-muted"
                                                    style="font-size: 10pt">{{ $item->user->username }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                                <td class="align-middle text-center">{{ $item->present_status->name }}</td>
                                <td class="align-middle text-center">{{ date('d/m/Y', strtotime($item->date_start)) }}</td>
                                <td class="align-middle text-center" style="text-wrap: wrap">
                                    {{ date('H:i', strtotime($item->check_in)) }}</td>
                                <td class="align-middle text-center" style="text-wrap: wrap">
                                    {{ $item->check_out ? date('H:i', strtotime($item->check_out)) : '' }}</td>
                                <td class="align-middle" style="text-wrap: wrap">{{ $item->reason }}</td>
                                <td class="align-middle text-center" style="text-wrap: wrap">
                                    <a href="#modal-status" class="status" data-url="{{ api_url('sipres', '/absents/' . $item->id) }}">{!! $item->status_display !!}</a>
                                </td>
                                <td class="align-middle text-center">
                                    @if (($item->status == 0 || $item->status == 3) && $item->user_id == session('user')->username)
                                        @permission('absent-edit')
                                            <a href="{{ route('attendance.problem.edit', $item->id) }}" class="btn"
                                                title="Edit" data-bs-toggle="tooltip">
                                                <i class="fas fa-edit text-success"></i>
                                            </a>
                                        @endpermission
                                        @permission('absent-delete')
                                            <a href="#" data-url="{{ api_url('sipres', '/absents/' . $item->id) }}"
                                                class="btn remove" title="Cancel" data-bs-toggle="tooltip">
                                                <i class="fas fa-ban text-danger"></i>
                                            </a>
                                        @endpermission
                                    @endif
                                    @if ($item->file_pdf)
                                        <a href="#modal-view-pdf"
                                            data-url="https://e-office.uiii.ac.id/pdf-js?url_pdf={{ minio_url($item->file_pdf) }}"
                                            class="mx-1 btn btn-icon btn-sm btn-view-pdf"
                                            title="Surat Keterangan Absensi Kehadiran" data-bs-toggle="tooltip">
                                            <i class="fas fa-file-alt text-info"></i>
                                        </a>
                                    @endif
                                    @if ($item->evidence)
                                        @if (pathinfo($item->evidence, PATHINFO_EXTENSION) == 'pdf')
                                            <a href="#modal-view-pdf"
                                                data-url="https://e-office.uiii.ac.id/pdf-js?url_pdf={{ minio_url($item->evidence) }}"
                                                class="mx-1 btn btn-icon btn-sm btn-view-pdf" title="Evidence"
                                                data-bs-toggle="tooltip">
                                                <i class="fas fa-file-alt"></i>
                                            </a>
                                        @else
                                            <a href="{{ minio_url($item->evidence) }}" class="mx-1 btn btn-icon btn-sm"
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
                                <td colspan="10" class="text-center">{{ lang('Data Not Found') }}</td>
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
                    <h5 class="modal-title">{{ lang('Status') }}</h5>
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
                    <h5 class="modal-title">{{ lang('Detail') }}</h5>
                    <button type="button" class="btn close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe id="iframe-pdf" class="w-100" height="900px;" src="" frameborder="0"></iframe>
                    <div class="text-center mt-3">
                        <a target="_blank" id="btn-download" href="" class="btn btn-success">
                            {{ lang('Download') }} <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
