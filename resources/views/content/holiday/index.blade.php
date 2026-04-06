@extends('layouts.layoutMaster')

@section('title', lang('Holiday'))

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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
    <script>
        function showLoading() {
           $('#loadingOverlay').fadeIn(200);
        }

        function hideLoading() {
            $('#loadingOverlay').fadeOut(200);
        }
        $('document').ready(function() {
            let dt_holiday;

            dt_holiday = $('#holidayTable').DataTable({
                processing: false,
                serverSide: true,
                ajax: function(data, callback, settings){
                    showLoading();

                    let columnNames = ['date', 'description'];
                    let sortCol = data.order && data.order.length ? columnNames[data.order[0].column] : 'date';
                    let sortDir = data.order && data.order.length ? data.order[0].dir : 'desc';
                    $.ajax({
                        url: "{{ api_url('sipres', 'holidays') }}",
                        type: 'GET',
                        data: {
                            year: $('#yearFilter').val() || new Date().getFullYear(),
                            month: $('#monthFilter').val() || new Date().getMonth() + 1,
                            date_from: $('#dateFrom').val() || null,
                            date_to: $('#dateTo').val() || null,
                            q: data.search.value,
                            get_all: true,
                            sort: sortCol,
                            order: sortDir,
                            page: Math.floor(data.start / data.length) + 1,
                            per_page: data.length,
                        },
                        success: function(response){
                            hideLoading();
                            console.log(response);  
                            callback({
                                data: response.data.map(function(item){
                                    return {
                                        date: item.date ? moment(item.date).format('DD MMMM YYYY') : '',
                                        description: item.description,
                                        action: `
                                            @permission('sipres.holiday.store')
                                                <a href="#holidayModal" class="mx-2 edit-holiday" title="Edit" data-bs-toggle="modal"
                                                    data-toggle="tooltip" data-id="${item.id}"
                                                    data-date="${item.date}" data-description="${item.description}">
                                                    <i class="fas fa-edit text-warning"></i>
                                                </a>
                                            @endpermission
                                            @permission('sipres.holiday.destroy')
                                                <a href="#" class="remove" title="Delete" data-bs-toggle="tooltip"
                                                    data-url="{{ api_url('sipres', 'holidays/') }}${item.id}">
                                                    <i class="text-danger fas fa-trash"></i>
                                                </a>
                                            @endpermission
                                        `
                                    }
                                }),
                                recordsTotal: response.total,
                                recordsFiltered: response.total,
                            });
                        },
                        error: function(xhr){
                            hideLoading();
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON ? xhr.responseJSON.message : 'An error occurred while fetching data.'
                            });
                        },
                    });
                },
                columns: [
                    { data: 'date', name: 'date' },
                    { data: 'description', name: 'description' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                order: [[0, 'desc']],
            });

            // Populate year dropdown
            const currentYear = new Date().getFullYear();
            const currentMonth = new Date().getMonth() + 1;
            const $yearFilter = $('#yearFilter');
            const $monthFilter = $('#monthFilter');

            for (let y = currentYear; y >= 2022; y--) {
                $yearFilter.append(new Option(y, y, y === currentYear, y === currentYear));
            }

            const monthNames = [
                '{{ lang('January') }}', '{{ lang('February') }}', '{{ lang('March') }}',
                '{{ lang('April') }}', '{{ lang('May') }}', '{{ lang('June') }}',
                '{{ lang('July') }}', '{{ lang('August') }}', '{{ lang('September') }}',
                '{{ lang('October') }}', '{{ lang('November') }}', '{{ lang('December') }}'
            ];
            monthNames.forEach((name, i) => {
                const m = i + 1;
                $monthFilter.append(new Option(name, m, m === currentMonth, m === currentMonth));
            });

            $yearFilter.add($monthFilter).on('change', function () {
                dt_holiday.ajax.reload();
            });

            $('#dateFrom, #dateTo').on('change', function () {
                dt_holiday.ajax.reload();
            });

            $('#syncHolidayButton').on('click', function() {
                Swal.fire({
                    title: `{{ lang('Sync Holidays') }}`,
                    text: `{{ lang('Are you sure you want to sync holidays this year ${new Date().getFullYear()}? This will fetch the latest holiday data.') }}`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: `{{ lang('Yes, Sync') }}`,
                    cancelButtonText: `{{ lang('Cancel') }}`
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoading();
                        $.ajax({
                            url: "{{ config('api.sipres') . '/holiday-sync' }}",
                            type: 'POST',
                            data: {
                                year: new Date().getFullYear(),
                            },
                            success: function(response) {
                                hideLoading();
                                Swal.fire({
                                    icon: 'success',
                                    title: `{{ lang('Success') }}`,
                                    text: response.message || `{{ lang('Holidays synced successfully.') }}`
                                });
                                dt_holiday.ajax.reload();
                            },
                            error: function(xhr) {
                                hideLoading();
                                Swal.fire({
                                    icon: 'error',
                                    title: `{{ lang('Error') }}`,
                                    text: xhr.responseJSON ? xhr.responseJSON.message : `{{ lang('An error occurred while syncing holidays.') }}`
                                });
                            }
                        });
                    }
                });
            });

            $('.add-holiday').click(function() {
                $("#holidayModalLabel").html("{{ lang('Add Holiday') }}");
                $("#id").val("");
                $("#date").val("");
                $("#description").val("");
                $("#holidayModal .invalid-feedback").html("");
                $("#holidayModal .form-control").removeClass("is-invalid");
            });
            
            $(document).on('click', '.edit-holiday', function() {
                $("#holidayModalLabel").html("{{ lang('Edit Holiday') }}");
                $("#id").val($(this).data('id'));
                $("#date").val($(this).data('date'));
                $("#description").val($(this).data('description'));
                $("#holidayModal .invalid-feedback").html("");
                $("#holidayModal .form-control").removeClass("is-invalid");
            });
            
            ajax_submit("#form-holiday", (response) => {
                $("#holidayModal").modal('hide');
                dt_holiday.ajax.reload();
            });
            ajax_remove('.remove', (response) => {
                dt_holiday.ajax.reload();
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
                <a href="javascript:void(0)">{{ lang('Employee Attendance') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <a href="{{ route('attendance.holiday') }}">{{ lang('Holiday') }}</a>
            </li>
        </ol>
    </nav>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div>
                <h5>
                    {{ lang('Holiday') }}
                </h5>
            </div>
            <div>
                @permission('sipres.holiday.store')
                    <a href="#holidayModal" data-bs-toggle="modal" class="btn btn-primary add-holiday"><i class="fas fa-plus"></i></a>
                @endpermission
                @permission('sipres.holiday.sync')
                <button class="btn btn-facebook" type="button" id="syncHolidayButton">
                    <i class="fas fa-sync"></i>
                </button>
                @endpermission
            </div>
        </div>
        <div class="card-body py-2">
            <div class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label mb-1">{{ lang('Month') }}</label>
                    <select id="monthFilter" class="form-select"></select>
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1">{{ lang('Year') }}</label>
                    <select id="yearFilter" class="form-select"></select>
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1">{{ lang('Date From') }}</label>
                    <input type="date" id="dateFrom" class="form-select">
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1">{{ lang('Date To') }}</label>
                    <input type="date" id="dateTo" class="form-select">
                </div>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="table table-striped table-bordered" id="holidayTable">
                <thead class="table-maritime">
                    <tr>
                        <th>{{ lang('Date') }}</th>
                        <th>{{ lang('Description') }}</th>
                        <th>{{ lang('Action') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <div class="modal fade" id="holidayModal" tabindex="-1" aria-labelledby="holidayModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-holiday" action="{{ api_url('sipres', 'holidays') }}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="holidayModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id" name="id">
                        <div class="mb-3">
                            <label for="date">{{ lang('Date') }} <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="date" class="form-control"
                                placeholder="Entry Activity" autocomplete="off">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="mb-3">
                            <label for="text">{{ lang('Description') }}</label>
                            <textarea class="form-control" name="description" id="description" placeholder="description holiday"></textarea>
                            <span class="invalid-feedback"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">{{ lang('Save') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ lang('Close') }}</button>
                    </div>
                </form>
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
