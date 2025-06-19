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
        $('document').ready(function() {
            ajax_submit("#form-holiday", (response) => location.href = baseUrl + '/hari-libur');
            ajax_remove('.remove', (response) => location.href = baseUrl + '/hari-libur');

            $(".add-holiday").click(function() {
                $("#holidayModalLabel").html("Add Holiday");
                $("#holidayModal form")[0].reset();
                $("#holidayModal .invalid-feedback").html("");
                $("#holidayModal .form-control").removeClass("is-invalid");
            });

            $(".edit-holiday").click(function() {
                $("#holidayModalLabel").html("Edit Holiday");
                $("#id").val($(this).data('id'));
                $("#date").val($(this).data('date'));
                $("#description").val($(this).data('description'));
                $("#holidayModal .invalid-feedback").html("");
                $("#holidayModal .form-control").removeClass("is-invalid");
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
            <div class="">
                <h5>
                    {{ lang('Holiday') }}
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
                        @permission('ema.admin-holiday-create')
                            <a href="#holidayModal" data-bs-toggle="modal" class="btn btn-primary add-holiday"><i
                                    class="fas fa-plus"></i></a>
                        @endpermission
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('Date') }}</th>
                            <th>{{ lang('Description') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                                <td>{{ date('d F Y', strtotime($item->date)) }}</td>
                                <td>{{ $item->description }}</td>
                                <td class="align-middle">
                                    @permission('ema.admin-holiday-edit')
                                        <a href="#holidayModal" class="mx-2 edit-holiday" title="Edit" data-bs-toggle="modal"
                                            data-toggle="tooltip" data-id="{{ $item->id }}"
                                            data-date="{{ $item->date }}" data-description="{{ $item->description }}">
                                            <i class="fas fa-edit text-warning"></i>
                                        </a>
                                    @endpermission
                                    @permission('ema.admin-holiday-destroy')
                                        <a href="#" class="remove" title="Delete" data-bs-toggle="tooltip"
                                            data-url="{{ api_url('holidays/' . $item->id) }}">
                                            <i class="text-danger fas fa-trash"></i>
                                        </a>
                                    @endpermission
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ lang('No Data Available') }}</td>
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

    <div class="modal fade" id="holidayModal" tabindex="-1" aria-labelledby="holidayModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-holiday" action="{{ api_url('holidays') }}" method="post">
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

@endsection
