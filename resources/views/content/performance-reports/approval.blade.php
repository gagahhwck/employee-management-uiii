@extends('layouts.layoutMaster')

@section('title', 'Approval Daily Performance')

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
        #bulk-action-bar {
            position: fixed;
            bottom: -80px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1050;
            background: #fff;
            border: 1px solid #d0d3d9;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.15);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: bottom 0.3s ease;
            white-space: nowrap;
        }
        #bulk-action-bar.show {
            bottom: 32px;
        }
    </style>
@endsection

@section('page-script')
    <script>
        function showLoading() {
           $('#loadingOverlay').fadeIn(200);
        }

        function hideLoading() {
            $('#loadingOverlay').fadeOut(200);
        }

        $(document).ready(function(){
            let dt_performance_approval;
            let selectedIds = new Set();
            let selectAll = false;

            dt_performance_approval = $('#approval-performance-table').DataTable({
                processing: false,
                serverSide: true,
                ajax: function(data, callback, settings) {
                    showLoading();
                    let month = $('#month-select').val();
                    let year = $('#year-select').val();
                    let columnNames = [null, 'created_by', 'date', null, 'status', 'created_at', 'updated_at', null];
                    let sortCol = (data.order && data.order.length && columnNames[data.order[0].column])
                        ? columnNames[data.order[0].column]
                        : 'created_at';
                    let sortDir = data.order && data.order.length ? data.order[0].dir : 'desc';

                    $.ajax({
                        url: "{{ config('api.lkh') }}" + '/performance-reports/approval',
                        data: {
                            q: data.search.value,
                            month: month || undefined,
                            year: year || undefined,
                            page: Math.ceil(data.start / data.length) + 1,
                            per_page: data.length,
                            include: 'create_by.mapping_employee_user.employee.employment_status_history,create_by.mapping_employee_user.employee.position_history.position,activities',
                            attributes: 'status_display',
                            sort: sortCol,
                            order: sortDir,
                        },
                        success: function(response) {
                            hideLoading();
                            callback({
                                draw: data.draw,
                                recordsTotal: response.total,
                                recordsFiltered: response.total,
                                data: response.data
                            });
                            
                        },
                        error: function(response) {
                            hideLoading();
                            callback({ draw: data.draw, recordsTotal: 0, recordsFiltered: 0, data: [] });
                        }
                    });
                },
                columns: [
                    { 
                        data: 'id', name: 'id', orderable: false, searchable: false, className: 'text-center', render: function(data, type, row) {
                            let checked = selectedIds.has(String(data)) ? 'checked' : '';
                            return `<input type="checkbox" class="select-row" value="${data}" ${checked}>`;
                        }
                    },
                    {
                        data: null,
                        name: 'create_by',
                        orderable: true,
                        render: function(data, type, row) {
                            let $user_img = row.create_by?.mapping_employee_user?.employee?.photo_url ?? null,
                                $name     = row.create_by?.mapping_employee_user?.employee?.fullname ?? null,
                                $nip      = row.create_by?.mapping_employee_user?.employee?.employment_status_history?.employee_identify_number ?? '',
                                $post     = row.create_by?.mapping_employee_user?.employee?.position_history?.position?.detail_name ?? '-';

                            let $output;
                            if ($user_img) {
                            $output = '<img src="' + $user_img + '" alt="Avatar" class="rounded-circle">';
                            } else {
                            let states = ['success','danger','warning','info','dark','primary','secondary'];
                            let $state = states[Math.floor(Math.random() * states.length)];
                            let initials = ($name.match(/\b\w/g) || []).join('').toUpperCase().slice(0,2);
                            $output = '<span class="avatar-initial rounded-circle bg-label-' + $state + '">' + initials + '</span>';
                            }

                            return (
                            '<div class="d-flex justify-content-start align-items-center user-name">' +
                                '<div class="avatar-wrapper">' +
                                '<div class="avatar me-2">' + $output + '</div>' +
                                '</div>' +
                                '<div class="d-flex flex-column">' +
                                '<span class="emp_name text-truncate">' + $name + '</span>' +
                                '<small class="emp_post text-truncate text-muted">' + $nip + '</small>' +
                                '<small class="emp_post text-truncate text-muted">' + $post.toLowerCase().replace(/\b\w/g, l => l.toUpperCase()) + '</small>' +
                                '</div>' +
                            '</div>'
                            );
                        }
                    },
                    {
                        data: 'date',
                        name: 'date',
                        render: function(data) {
                            return dateToIndonesianFormat(data);
                        }
                    },
                    {
                        data: 'activities',
                        name: 'activities',
                        className: 'text-center',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            let count = Array.isArray(data) ? data.length : 0;
                            let badgeClass = count == 0 ? 'bg-danger' : 'bg-info';
                            return `<span class="badge ${badgeClass} rounded-circle">${count}</span>`;
                        }
                    },
                    {
                        data: 'status',
                        name: 'status',
                        className: 'text-center',
                        render: function(data, type, row) {
                            let statusDisplay = row.status_display || '';
                            return statusDisplay ?? '<span class="text-muted">-</span>';
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        className: 'text-center',
                        render: function(data) {
                            return dateToIndonesianFormat(data);
                        }
                    },
                    {
                        data: 'updated_at',
                        name: 'updated_at',
                        className: 'text-center',
                        render: function(data) {
                            return dateToIndonesianFormat(data);
                        }
                    },
                    {
                        data: null,
                        name: 'action',
                        className: 'text-center',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `${row.status != "0" ? '<a class="btn" title="Display PDF" data-bs-toggle="tooltip" data-fancybox="pdf" href="' + minioUrl +'/'+ row.file_pdf + '"><i class="text-danger fas fa-file-pdf"></i></a>' : ''}` +
                            `<button class="px-1 btn edit-performance" title="Edit" data-bs-toggle="tooltip" data-id="${row.id}"><i class="text-primary fas fa-edit"></i></button>`;
                        }
                    }
                ],
                order: [[2, 'desc']],
                searching: true,
                pageLength: 10,
            });

            // Saat DataTable redraw (ganti halaman, sort, search), restore state checkbox
            dt_performance_approval.on('draw', function() {
                let allCheckedOnPage = true;
                $('#approval-performance-table tbody input.select-row').each(function() {
                    let id = String($(this).val());
                    if (selectedIds.has(id)) {
                        $(this).prop('checked', true);
                    } else {
                        allCheckedOnPage = false;
                    }
                });
                // Update tampilan check_all sesuai halaman saat ini
                let total = $('#approval-performance-table tbody input.select-row').length;
                $('#check_all').prop('checked', total > 0 && allCheckedOnPage);
            });

            // check_all hanya mempengaruhi halaman saat ini, tapi ID-nya disimpan ke Set
            $('#check_all').on('click', function() {
                let isChecked = this.checked;
                $('#approval-performance-table tbody input.select-row').each(function() {
                    $(this).prop('checked', isChecked);
                    let id = String($(this).val());
                    if (isChecked) {
                        selectedIds.add(id);
                    } else {
                        selectedIds.delete(id);
                    }
                });
            });

            // Tangkap perubahan checkbox per baris
            $('#approval-performance-table').on('change', 'input.select-row', function() {
                let id = String($(this).val());
                if (this.checked) {
                    selectedIds.add(id);
                } else {
                    selectedIds.delete(id);
                    $('#check_all').prop('checked', false);
                }
                updateBulkBar();
            });

            // Sync bulk bar setelah check_all
            $('#check_all').on('change', function() {
                updateBulkBar();
            });

            function updateBulkBar() {
                let count = selectedIds.size;
                if (count > 0) {
                    $('#bulk-selected-count').text(count);
                    $('#bulk-action-bar').addClass('show');
                } else {
                    $('#bulk-action-bar').removeClass('show');
                }
            }

            $('#bulk-clear').on('click', function() {
                selectedIds.clear();
                $('#check_all').prop('checked', false);
                $('#approval-performance-table tbody input.select-row').prop('checked', false);
                updateBulkBar();
            });

            $('#bulk-approve').on('click', function() {
                let ids = Array.from(selectedIds);
                Swal.fire({
                    title: `{{ lang('Approve') }} ` + ids.length + ` {{ lang('item(s)') }}`,
                    html: `
                        <div class="text-start mb-3">
                            <label class="form-label fw-semibold">{{ lang('Passphrase') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" id="swal-passphrase" class="form-control" placeholder="{{ lang('Enter your passphrase') }}">
                                <button type="button" class="btn btn-outline-secondary" id="swal-passphrase-toggle" tabindex="-1">
                                    <i class="fas fa-eye" id="swal-passphrase-icon"></i>
                                </button>
                            </div>
                            <div id="swal-passphrase-error" class="text-danger small mt-1" style="display:none;">{{ lang('Passphrase is required') }}</div>
                        </div>
                        <div class="text-start">
                            <label class="form-label fw-semibold">{{ lang('Notes') }}</label>
                            <textarea id="swal-notes" class="form-control" rows="3" placeholder="{{ lang('Optional notes...') }}"></textarea>
                        </div>
                    `,
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: `<i class="fas fa-check me-1"></i> {{ lang('Approve') }}`,
                    cancelButtonText: `{{ lang('Cancel') }}`,
                    confirmButtonColor: '#71dd37',
                    focusConfirm: false,
                    preConfirm: function() {
                        let passphrase = $('#swal-passphrase').val().trim();
                        if (!passphrase) {
                            $('#swal-passphrase-error').show();
                            $('#swal-passphrase').addClass('is-invalid').focus();
                            return false;
                        }
                        return {
                            passphrase: passphrase,
                            notes: $('#swal-notes').val().trim() || null,
                        };
                    },
                    didOpen: function() {
                        $('#swal-passphrase').on('input', function() {
                            if ($(this).val().trim()) {
                                $(this).removeClass('is-invalid');
                                $('#swal-passphrase-error').hide();
                            }
                        });
                        $('#swal-passphrase-toggle').on('click', function() {
                            let $input = $('#swal-passphrase');
                            let $icon  = $('#swal-passphrase-icon');
                            if ($input.attr('type') === 'password') {
                                $input.attr('type', 'text');
                                $icon.removeClass('fa-eye').addClass('fa-eye-slash');
                            } else {
                                $input.attr('type', 'password');
                                $icon.removeClass('fa-eye-slash').addClass('fa-eye');
                            }
                        });
                    }
                }).then(function(result) {
                    if (result.isConfirmed) {
                        showLoading();
                        $.ajax({
                            url: "{{ config('api.lkh') }}" + '/performance-reports/approve',
                            method: 'POST',
                            contentType: 'application/json',
                            data: JSON.stringify({
                                ids: ids,
                                passphrase: result.value.passphrase,
                                notes: result.value.notes,
                            }),
                            success: function(response) {
                                hideLoading();
                                selectedIds.clear();
                                updateBulkBar();
                                dt_performance_approval.ajax.reload();
                                Swal.fire({ icon: 'success', title: '{{ lang('Approved') }}!', timer: 1500, showConfirmButton: false });
                            },
                            error: function(response) {
                                hideLoading();
                                Swal.fire({ icon: 'error', title: '{{ lang('Failed') }}', text: response.responseJSON?.message ?? '{{ lang('Something went wrong') }}' });
                            }
                        });
                    }
                });
            });

            // Event listener untuk perubahan pada select month
            $('#month-select').on('change', function() {
                dt_performance_approval.ajax.reload();
            });

            // Event listener untuk perubahan pada select year
            $('#year-select').on('change', function() {
                dt_performance_approval.ajax.reload();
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
        <li class="breadcrumb-item active">
            <a href="javascript:void(0);">{{ lang('Approval Daily Performance') }}</a>
        </li>
    </ol>
</nav>
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div>
            <h5>
                {{ lang('Approval Daily Performance') }}
            </h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <select name="month" id="month-select" class="form-select">
                @foreach(monthSelect('list') as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            <select name="year" id="year-select" class="form-select">
                @foreach (yearSelect('list') as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="card-datatable table-responsive">
        <table class="table table-bordered" id="approval-performance-table">
            <thead class="table-maritime">
                <tr>
                    <th><input type="checkbox" name="ids" id="check_all"></th>
                    <th>{{ lang('Employee') }}</th>
                    <th>{{ lang('Date') }}</th>
                    <th>{{ lang('Activity') }}</th>
                    <th>{{ lang('Status') }}</th>
                    <th>{{ lang('Created At') }}</th>
                    <th>{{ lang('Updated At') }}</th>
                    <th>{{ lang('Actions') }}</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="pdfModal" aria-labelledby="pdfModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pdfModalLabel">{{ lang('Approval Daily Performance Report') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="pdf-body">
                    <iframe id="embed-pdf" src="" frameborder="0" width="100%" height="450px"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Action Bar -->
<div id="bulk-action-bar">
    <span class="text-muted">
        <strong id="bulk-selected-count">0</strong> {{ lang('item(s) selected') }}
    </span>
    <button id="bulk-approve" class="btn btn-success btn-sm">
        <i class="fas fa-check me-1"></i> {{ lang('Approve Selected') }}
    </button>
    <button id="bulk-clear" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-times me-1"></i> {{ lang('Clear') }}
    </button>
</div>

<!-- Loading overlay -->
<div id="loadingOverlay"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.8); z-index:9999; text-align:center;">
  <div style="position:relative; top:40%;">
    <img src="{{ asset('logo/Loading-UIII.gif') }}" alt="{{ lang('Loading UIII') }}" width="200">
  </div>
</div>
@endsection
