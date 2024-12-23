@extends('layouts/layoutMaster')

@section('title', lang('Manage Discharge'))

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

@endsection

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-style1">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}">{{ lang('Home') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <a href="{{ route('discharge.manage') }}">{{ lang('Manage Discharge') }}</a>
            </li>
        </ol>
    </nav>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-baseline">
            <div class="">
                <h5>
                    {{ lang('Manage Discharge') }}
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
                        <button class="btn btn-primary">{{ lang('Add') }}</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-datatable">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('No') }}</th>
                            <th>{{ lang('NRP') }}</th>
                            <th>{{ lang('Fullname') }}</th>
                            <th>{{ lang('Last Position') }}</th>
                            <th>{{ lang('Work Location') }}</th>
                            <th>{{ lang('Profession') }}</th>
                            <th>{{ lang('Functional Position') }}</th>
                            <th>{{ lang('Retiring') }}</th>
                            <th>{{ lang('Discharge Category') }}</th>
                            <th>{{ lang('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->data as $item)
                            <tr>
                              <td>{{ no($response,$loop) }}</td>
                              <td>{{ $item->employeeidentifynumber }}</td>
                              <td>{{ $item->fullname }}</td>
                              <td>{{ $item->positionname }}</td>
                              <td>{{ $item->worklocation }}</td>
                              <td>{{ $item->employeetypename }}</td>
                              <td>{{ $item->employmentfunctionname }}</td>
                              <td>{{ $item->workduration }}</td>
                              <td>{{ $item->employeedischargetypename }}</td>
                              <td>
                                <button class="btn btn-danger" type="button"><i class="fa-solid fa-ban"></i></button>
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
            {{-- @include('_partials.pagination', ['paginator' => $response]) --}}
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
