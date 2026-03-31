@extends('layouts.layoutMaster')

@section('title', 'Daily Performance')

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
    <script>
        function showLoading() {
           $('#loadingOverlay').fadeIn(200);
        }

        function hideLoading() {
            $('#loadingOverlay').fadeOut(200);
        }
        $(document).ready(function(){
            let dt_performance_reports;
            let currentPerformanceId = null;
            let inlineRowCounter = 0;
            dt_performance_reports = $('#performance-reports-table').DataTable({
                processing: false,
                serverSide: true,
                ajax: function(data, callback, settings) {
                    showLoading();

                    // Map DataTables column index → column name for sort
                    let columnNames = ['created_by', 'date', 'activities', 'status', 'created_at', 'updated_at', 'action'];
                    let sortCol = data.order && data.order.length ? columnNames[data.order[0].column] : 'created_at';
                    let sortDir = data.order && data.order.length ? data.order[0].dir : 'desc';
                    // Only allow sortable columns
                    if (['created_by', 'activities', 'action'].includes(sortCol)) {
                        sortCol = 'created_at';
                        sortDir = 'desc';
                    }

                    $.ajax({
                        url: "{{ config('api.lkh') . '/performance-reports' }}",
                        type: "GET",
                        data: {
                            q: $('input[name="q"]').val(),
                            include: 'create_by.mapping_employee_user.employee.employment_status_history,create_by.mapping_employee_user.employee.position_history.position,activities',
                            attributes: 'status_display',
                            page: Math.floor(data.start / data.length) + 1,
                            per_page: data.length,
                            sort: sortCol,
                            order: sortDir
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
                        error: function(xhr) {
                            hideLoading();
                            callback({ draw: data.draw, recordsTotal: 0, recordsFiltered: 0, data: [] });
                        }
                    });
                },
                columns: [
                    {
                        data: null,
                        name: 'create_by',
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
                            return `${row.status == "2" ? '<a class="mb-1 btn pe-1" title="Display PDF" data-bs-toggle="tooltip" data-fancybox="pdf" href="' + row.file_pdf + '"><i class="text-info fas fa-file-pdf"></i></a>' : ''}` +
                            `<button class="mb-1 btn show-performance" title="Show" data-bs-toggle="tooltip" data-id="` + row.id + `"><i class="text-info fas fa-info-circle"></i></button>` +
                            `${row.status == "0" ? '<button class="mb-1 btn edit-performance" title="Edit" data-bs-toggle="tooltip" data-id="' + row.id + '"><i class="text-primary fas fa-edit"></i></button>' : ''}` +
                            `${row.status == "0" ? '<a href="#" class="mb-1 btn remove" title="Delete" data-bs-toggle="tooltip" data-url=' + '{{ config('api.lkh') }}/performance-reports/' + row.id + '><i class="text-danger fas fa-trash"></i></a>' : ''}`;
                        }
                    }
                ],
                order: [[1, 'desc']],
                searching: false,
                pageLength: 10,
                drawCallback: function() {
                    $('[data-bs-toggle="tooltip"]').tooltip();
                    $('[data-fancybox]').fancybox();
                    $('.remove').on('click', function(e) {
                        e.preventDefault();
                        let url = $(this).data('url');
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, delete it!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: url,
                                    type: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function(response) {
                                        toastr.success(response.message || 'Performance report deleted successfully');
                                        dt_performance_reports.ajax.reload();
                                    },
                                    error: function(xhr) {
                                        toastr.error(xhr.responseJSON?.message ?? 'Something went wrong.');
                                    }
                                });
                            }
                        });
                    });
                }
            });

            $('#add-performance').click(function(){
                $('#performanceModal .modal-title').text('Add Performance Report');
                $('.action-buttons').removeClass('d-none'); // tampilkan tombol edit/hapus di mode tambah
                $('#performanceModal').modal('show');
            });

            $(document).on('click', '.submit-performance', function() {
                const reportId = $(this).data('id');
                Swal.fire({
                    title: 'Submit Performance Report?',
                    text: "Once submitted, you won't be able to edit it!",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, submit it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Enter Passphrase to Confirm',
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

                                return fetch(`{{ config('api.lkh') }}` + '/performance-reports/' + reportId + '/submit', {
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
                    }
                });
            });

            $(document).on('click', '.edit-performance', function() {
                const reportId = $(this).data('id');
                // Reset state sebelum load data baru
                currentPerformanceId = null;
                inlineRowCounter = 0;
                $('#activityTableBody').empty();
                $('#activityLists').addClass('d-none');
                $('#performanceReportDate').val('').prop('readonly', false);
                $('.action-buttons').removeClass('d-none'); // tampilkan tombol edit/hapus di mode edit
                $.ajax({
                    url: `{{ config('api.lkh') }}` + '/performance-reports/' + reportId,
                    type: 'GET',
                    success: function(response) {
                        if (response.success === true) {
                            const report = response.data;
                            currentPerformanceId = report.id;
                            $('#performanceReportDate').val(report.date).prop('readonly', true);
                            $('#activityLists').removeClass('d-none');

                            if (Array.isArray(report.activities)) {
                                inlineRowCounter = 0;
                                report.activities.forEach(activity => {
                                    inlineRowCounter++;
                                    const rowId = 'inlineRow' + inlineRowCounter;
                                    $('#activityTableBody').prepend(`
                                        <tr id="${rowId}" data-saved="true" data-activity-id="${activity.id}">
                                            <td class="text-center align-middle inline-row-num">${inlineRowCounter}</td>
                                            <td><input type="text" class="form-control form-control-sm activity-input" value="${activity.activity}" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm volume-input" value="${activity.volume ?? ''}" readonly></td>
                                            <td>
                                                ${activity.attachment_url ? `<a href="${activity.attachment_url}" class="btn btn-sm btn-outline-secondary" data-fancybox>View</a>` : '<span class="text-muted">No file</span>'}
                                            </td>
                                            <td class="text-center align-middle file-size-cell" data-file-size="${activity.file_size ?? 0}">
                                                ${activity.file_size ? (parseInt(activity.file_size)/1024).toFixed(2) + ' KB' : '-'}
                                            </td>
                                            <td><textarea class="form-control form-control-sm description-input" rows="2" readonly>${activity.description ?? ''}</textarea></td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-sm btn-primary btn-edit-inline me-1" data-rowid="${rowId}" data-activity-id="${activity.id}" title="Edit"><i class="fas fa-edit"></i></button>
                                                <button type="button" class="btn btn-sm btn-danger btn-delete-inline" data-rowid="${rowId}" data-activity-id="${activity.id}" title="Delete"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    `);
                                });
                            }
                            updateTotalFileSize();
                            $('#performanceModal .modal-title').text('Edit Performance Report');
                            $('#performanceModal').modal('show');
                            updateSubmitButton();
                        }
                    }
                });
            });

            $(document).on('click', '.show-performance', function() {
                const reportId = $(this).data('id');
                // Reset state sebelum load data baru
                currentPerformanceId = null;
                inlineRowCounter = 0;
                $('#activityTableBody').empty();
                $('#activityLists').addClass('d-none');
                $('#performanceReportDate').val('').prop('readonly', false);
                $('.action-buttons').addClass('d-none'); // sembunyikan tombol edit/hapus di mode show
                $.ajax({
                    url: `{{ config('api.lkh') }}` + '/performance-reports/' + reportId,
                    type: 'GET',
                    success: function(response) {
                        if (response.success === true) {
                            const report = response.data;
                            currentPerformanceId = report.id;
                            $('#performanceReportDate').val(report.date).prop('readonly', true);
                            $('#activityLists').removeClass('d-none');

                            if (Array.isArray(report.activities)) {
                                inlineRowCounter = 0;
                                report.activities.forEach(activity => {
                                    inlineRowCounter++;
                                    const rowId = 'inlineRow' + inlineRowCounter;
                                    $('#activityTableBody').prepend(`
                                        <tr id="${rowId}" data-saved="true" data-activity-id="${activity.id}">
                                            <td class="text-center align-middle inline-row-num">${inlineRowCounter}</td>
                                            <td><input type="text" class="form-control form-control-sm activity-input" value="${activity.activity}" readonly></td>
                                            <td><input type="text" class="form-control form-control-sm volume-input" value="${activity.volume ?? ''}" readonly></td>
                                            <td>
                                                ${activity.attachment_url ? `<a href="${activity.attachment_url}" class="btn btn-sm btn-outline-secondary" data-fancybox>View</a>` : '<span class="text-muted">No file</span>'}
                                            </td>
                                            <td class="text-center align-middle file-size-cell" data-file-size="${activity.file_size ?? 0}">
                                                ${activity.file_size ? (parseInt(activity.file_size)/1024).toFixed(2) + ' KB' : '-'}
                                            </td>
                                            <td><textarea class="form-control form-control-sm description-input" rows="2" readonly>${activity.description ?? ''}</textarea></td>
                                        </tr>
                                    `);
                                });
                            }
                            $('#performanceModal .modal-title').text('Show Performance Report');
                            $('#performanceModal').modal('show');
                        }
                    }
                });
            });


            $('#performanceReportDate').change(function() {
                $.ajax({
                    url: "{{ config('api.lkh') . '/performance-reports' }}",
                    type: 'POST',
                    data: {
                        date: $(this).val()
                    },
                    success: function(response){
                        console.log(response);
                        if (response.success === true) {
                            toastr.success(response.message);
                            currentPerformanceId = response.data.id;
                            $('#performanceReportDate').val(response.data.date).prop('readonly', true);
                            $('#activityLists').removeClass('d-none');
                        } else {
                            toastr.error(response.message || 'Failed to create performance report');
                        }
                    },
                    error: function(res){
                        toastr.error(res.responseJSON?.message ?? 'Failed to create performance report');
                    }
                })
            });

            $('#btnAddInlineActivityRow').on('click', function() {
                inlineRowCounter++;
                const rowId = 'inlineRow' + inlineRowCounter;
                $('#activityTableBody').prepend(`
                    <tr id="${rowId}" data-saved="false" data-activity-id="">
                        <td class="text-center align-middle inline-row-num">${$('#activityTableBody tr').length + 1}</td>
                        <td><input type="text" class="form-control form-control-sm activity-input" placeholder="{{ lang('Activity') }}" required></td>
                        <td><input type="text" class="form-control form-control-sm volume-input" placeholder="{{ lang('Volume') }}"></td>
                        <td><input type="file" class="form-control form-control-sm attachment-input" accept=".pdf,.jpg,.jpeg,.png"></td>
                        <td class="text-center align-middle file-size-cell" data-file-size="0"><span class="file-size-display text-muted">-</span></td>
                        <td><textarea class="form-control form-control-sm description-input" placeholder="{{ lang('Description') }}" rows="2"></textarea></td>
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-sm btn-success btn-save-inline me-1" data-rowid="${rowId}" title="Save"><i class="fas fa-save"></i></button>
                            <button type="button" class="btn btn-sm btn-danger btn-delete-inline" data-rowid="${rowId}" title="Delete"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                `);
            });

            function renumberInlineRows() {
                $('#activityTableBody tr').each(function(i) {
                    $(this).find('.inline-row-num').text(i + 1);
                });
            }

            function updateTotalFileSize() {
                let total = 0;
                $('#activityTableBody tr').each(function() {
                    total += parseInt($(this).find('.file-size-cell').attr('data-file-size') ?? 0) || 0;
                });
                $('#totalFileSize').text((total / 1024).toFixed(2) + ' KB');
            }

            function updateSubmitButton() {
                let hasSaved = $('#activityTableBody tr[data-saved="true"]').length > 0;
                if (hasSaved && currentPerformanceId) {
                    $('.btn-submit').removeClass('d-none');
                } else {
                    $('.btn-submit').addClass('d-none');
                }
            }

            $(document).on('change', '.attachment-input', function() {
                const $row = $(this).closest('tr');
                const file = this.files[0];
                if (file) {
                    $row.find('.file-size-display').text((file.size / 1024).toFixed(2) + ' KB');
                    $row.find('.file-size-cell').attr('data-file-size', file.size);
                } else {
                    $row.find('.file-size-display').text('-');
                    $row.find('.file-size-cell').attr('data-file-size', 0);
                }
                updateTotalFileSize();
            });

            $(document).on('click', '.btn-save-inline', function() {
                const rowId    = $(this).data('rowid');
                const $row     = $('#' + rowId);
                const activity = $row.find('.activity-input').val().trim();

                if (!activity) {
                    toastr.error('{{ lang('Activity') }} is required');
                    $row.find('.activity-input').focus();
                    return;
                }
                if (!currentPerformanceId) {
                    toastr.error('Please select a date first');
                    return;
                }

                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                const existingActivityId = $row.attr('data-activity-id');

                const formData = new FormData();
                if (existingActivityId) {
                    formData.append('id', existingActivityId);
                }
                formData.append('performance_report_id', currentPerformanceId);
                formData.append('activity', activity);
                formData.append('volume', $row.find('.volume-input').val());
                formData.append('description', $row.find('.description-input').val());
                const fileInput = $row.find('.attachment-input')[0];
                if (fileInput && fileInput.files.length > 0) {
                    formData.append('attachment', fileInput.files[0]);
                }

                fetch(`{{ config('api.lkh') }}` + '/activities', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + authorization,
                        'key': apiKey,
                    },
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success || data.id || (data.data && data.data.id)) {
                        const savedId          = (data.data && data.data.id) ? data.data.id : data.id;
                        const savedFileSize    = (data.data && data.data.file_size) ? data.data.file_size : (data.file_size ?? 0);
                        const savedAttachment  = (data.data && data.data.attachment_url) ? data.data.attachment_url : (data.attachment_url ?? null);
                        $row.attr('data-saved', 'true').attr('data-activity-id', savedId);
                        $row.find('.btn-delete-inline').attr('data-activity-id', savedId);
                        $row.find('.activity-input, .volume-input, .description-input').prop('readonly', true);
                        // Ganti kolom attachment: tampilkan link View jika ada, atau teks kosong
                        if (savedAttachment) {
                            $row.find('td:nth-child(4)').html(`<a href="${savedAttachment}" class="btn btn-sm btn-outline-secondary" data-fancybox>View</a>`);
                            $('[data-fancybox]').fancybox();
                        } else {
                            $row.find('td:nth-child(4)').html('<span class="text-muted">No file</span>');
                        }
                        if (savedFileSize) {
                            $row.find('.file-size-cell').attr('data-file-size', savedFileSize).text((parseInt(savedFileSize)/1024).toFixed(2) + ' KB');
                        }
                        updateTotalFileSize();
                        // Ganti save button dengan edit button supaya edit berikutnya kirim id (UPDATE)
                        $btn.replaceWith(`<button type="button" class="btn btn-sm btn-primary btn-edit-inline me-1" data-rowid="${rowId}" data-activity-id="${savedId}" title="Edit"><i class="fas fa-edit"></i></button>`);
                        $row.find('.btn-delete-inline').attr('data-activity-id', savedId);
                        toastr.success('{{ lang('Activity') }} saved successfully');
                        updateSubmitButton();
                    } else {
                        toastr.error(data.message || 'Failed to save activity');
                        $btn.prop('disabled', false).html('<i class="fas fa-save"></i>');
                    }
                })
                .catch(() => {
                    toastr.error('Failed to save activity');
                    $btn.prop('disabled', false).html('<i class="fas fa-save"></i>');
                });
            });

            $(document).on('click', '.btn-edit-inline', function() {
                const rowId      = $(this).data('rowid');
                const $row       = $('#' + rowId);
                const activityId = $(this).attr('data-activity-id');

                if (!activityId) {
                    toastr.error('Activity not found');
                    return;
                }

                // Make fields editable
                $row.find('.activity-input, .volume-input, .description-input').prop('readonly', false);
                $row.find('.attachment-input').prop('disabled', false);
                // tambahkan input file jika belum ada
                if ($row.find('.attachment-input').length === 0) {
                    $row.find('td:nth-child(4)').html('<input type="file" class="form-control form-control-sm attachment-input" accept=".pdf,.jpg,.jpeg,.png">');
                }

                // Change Edit button to Save
                $(this).removeClass('btn-primary btn-edit-inline').addClass('btn-success btn-save-inline').html('<i class="fas fa-save"></i>');
            });

            $(document).on('click', '.btn-delete-inline', function() {
                const rowId      = $(this).data('rowid');
                const $row       = $('#' + rowId);
                const activityId = $(this).attr('data-activity-id');

                if (!activityId) {
                    $row.remove();
                    renumberInlineRows();
                    return;
                }

                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                fetch(`{{ config('api.lkh') }}` + '/activities/' + activityId, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + authorization,
                        'key': apiKey,
                    },
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success === true) {
                        $row.remove();
                        renumberInlineRows();
                        updateTotalFileSize();
                        toastr.success('Activity deleted successfully');
                        updateSubmitButton();
                    } else {
                        toastr.error(data.message || 'Failed to delete activity');
                        $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                    }
                })
                .catch(() => {
                    toastr.error('Failed to delete activity');
                    $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                });
            });

            let submittingReportId = null;

            $('.btn-submit').on('click', function() {
                if ($('#activityTableBody tr[data-saved="true"]').length === 0) {
                    toastr.error('Please add at least one activity before submitting');
                    return;
                }
                submittingReportId = currentPerformanceId;
                $('#performanceModal').modal('hide');
            });

            // Reset modal state when closed
            $('#performanceModal').on('hidden.bs.modal', function() {
                currentPerformanceId = null;
                inlineRowCounter = 0;
                $('#activityTableBody').empty();
                $('#activityLists').addClass('d-none');
                $('#performanceReportDate').val('').prop('readonly', false);
                $('.btn-submit').addClass('d-none');
                dt_performance_reports.ajax.reload();

                if (submittingReportId) {
                    const reportId = submittingReportId;
                    submittingReportId = null;
                    Swal.fire({
                        icon: 'question',
                        title: `{{ lang('Submit Performance Report') }}`,
                        html: `
                            <div class="text-start mb-3">
                                <label class="form-label fw-semibold">{{ lang('Passphrase') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" autocomplete="off" class="form-control" id="passphrase" placeholder="{{ lang('Enter Passphrase') }}">
                                    <button type="button" class="btn btn-outline-secondary" id="btn-passphrase-eye" tabindex="-1">
                                        <i class="fas fa-eye" id="passphrase-eye-icon"></i>
                                    </button>
                                </div>
                                <div id="passphrase-error" class="text-danger small mt-1" style="display:none;">{{ lang('Passphrase is required') }}</div>
                            </div>
                            <div class="text-start">
                                <label class="form-label fw-semibold">{{ lang('Notes') }}</label>
                                <textarea class="form-control" id="notes" rows="3" placeholder="{{ lang('Optional notes...') }}"></textarea>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> {{ lang('Submit') }}',
                        cancelButtonText: '{{ lang('Cancel') }}',
                        confirmButtonColor: '#71dd37',
                        focusConfirm: false,
                        preConfirm: function() {
                            let passphrase = $('#passphrase').val().trim();
                            if (!passphrase) {
                                $('#passphrase-error').show();
                                $('#passphrase').addClass('is-invalid').focus();
                                return false;
                            }
                            return { passphrase: passphrase, notes: $('#notes').val().trim() || null };
                        },
                        didOpen: function() {
                            $('#passphrase').on('input', function() {
                                if ($(this).val().trim()) {
                                    $(this).removeClass('is-invalid');
                                    $('#passphrase-error').hide();
                                }
                            });
                            $('#btn-passphrase-eye').on('click', function() {
                                let $input = $('#passphrase');
                                let $icon  = $('#passphrase-eye-icon');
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
                            const formData = new FormData();
                            formData.append('passphrase', result.value.passphrase);
                            if (result.value.notes) formData.append('notes', result.value.notes);
                            fetch(`{{ config('api.lkh') }}` + '/performance-reports/' + reportId + '/submit', {
                                method: 'POST',
                                headers: {
                                    'Authorization': 'Bearer ' + authorization,
                                    'key': apiKey,
                                },
                                body: formData
                            })
                            .then(r => r.json())
                            .then(function(response) {
                                hideLoading();
                                if (response.success) {
                                    Swal.fire({ icon: 'success', title: '{{ lang('Submitted') }}!', text: response.message, timer: 2000, showConfirmButton: false });
                                } else {
                                    Swal.fire({ icon: 'error', title: '{{ lang('Failed') }}', text: response.message ?? '{{ lang('Something went wrong') }}' });
                                }
                                dt_performance_reports.ajax.reload();
                            })
                            .catch(function() {
                                hideLoading();
                                Swal.fire({ icon: 'error', title: '{{ lang('Failed') }}', text: '{{ lang('Something went wrong') }}' });
                            });
                        }
                    });
                }
            });
        })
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
            <a href="{{ route('performance-reports.index') }}">{{ lang('Personal Daily Performance') }}</a>
        </li>
    </ol>
</nav>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-baseline">
        <h5>
            {{ lang('Personal Daily Performance') }}
        </h5>
        <button class="btn btn-primary" type="button" id="add-performance">
            <i class="fas fa-plus"></i>
        </button>
    </div>
    <div class="card-datatable table-responsive">
        <table class="table table-bordered" id="performance-reports-table">
            <thead class="table-maritime">
                <tr>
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
                <h5 class="modal-title" id="pdfModalLabel">{{ lang('Daily Performance Report') }}</h5>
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

<div class="modal fade" id="performanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="performanceReportDate">{{ lang('Date') }}</label>
                    <input type="date" class="form-control" id="performanceReportDate" name="date">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="table-responsive d-none" id="activityLists">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:50px">#</th>
                                <th>{{ lang('Activity') }}</th>
                                <th style="width:160px">{{ lang('Volume') }}</th>
                                <th style="width:200px">{{ lang('Attachment') }}</th>
                                <th style="width:100px" class="text-center">File Size</th>
                                <th>{{ lang('Description') }}</th>
                                <th class="text-center action-buttons" style="width:120px">
                                    <button type="button" class="btn btn-sm btn-primary" id="btnAddInlineActivityRow">
                                        <i class="fas fa-plus"></i> {{ lang('Add') }}
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="activityTableBody">
                            {{-- rows appended via JS --}}
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-semibold">Total File Size:</td>
                                <td class="text-center fw-semibold" id="totalFileSize">0 KB</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success btn-submit d-none">{{ lang('Submit') }}</button>
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
            </div>
        </div>
    </div>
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
