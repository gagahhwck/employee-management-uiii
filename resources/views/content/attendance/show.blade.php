@extends('layouts.layoutMaster')

@section('title', lang('Attendance'))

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
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Attendance') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="javascript:void(0);">{{ lang('Attendance') }}</a>
    </li>
  </ol>
</nav>
<div class="row justify-content-center">
    @foreach ($response->present_by_status as $item)
        <div class="col-xl-3 col-lg-4 col-6 mb-3">
            <div class="card card-stats mb-4 mb-xl-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ $item->name }}</h5>
                            <span class="h2 font-weight-bold mb-0">{{ $item->count }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ lang('Attendance') }}</h5>
    </div>
    <div class="card-body">
        <form class="mb-3" method="get">
            <div class="form-group row mb-3 ">
                <label for="month" class="form-control-label col-form-label col-sm-2">Month</label>
                <div class="input-group col-sm-10">
                    <input type="month" class="form-control" name="month" id="month" value="{{ request('month',date('Y-m')) }}">
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="submit" style="z-index: 0;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <div class="card-datatable table-responsive">
            <div class="table-responsive">
                <table class="table table-striped table-hover border-top">
                    <thead class="table-dark">
                        <tr>
                            <th>{{ lang('Date') }}</th>
                            <th>{{ lang('Status') }}</th>
                            <th>{{ lang('Check In') }}</th>
                            <th>{{ lang('Check Out') }}</th>
                            <th>{{ lang('Count Hours') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($response->presents as $present)
                            @php
                            $presentDate = \Carbon\Carbon::parse($present->date)->startOfDay();
                            $today = now()->startOfDay();
                            $canApply = $today->greaterThan($presentDate) && in_array($present->present_status_id, [9, 11]);
                            $checkoutUrl = route('attendance.problem.create') . '?problemType=2&date=' . date('Y-m-d', strtotime($present->date)) . '&reason=lupa%20checkout';
                            @endphp

                            <tr>
                            <td>{{ date('d/m/Y', strtotime($present->date)) }}</td>
                            <td>{{ $present->present_status->name }}</td>
                            <td>{{ $present->check_in ? date('H:i:s', strtotime($present->check_in)) : '-' }}</td>

                            <td>
                                {!! $present->check_out
                                    ? e(date('H:i:s', strtotime($present->check_out)))
                                    : ($canApply
                                        ? '<a class="btn btn-maritime" href="' . $checkoutUrl . '" target="_blank">' . lang('Checkout Request') . '</a>'
                                        : '-') !!}
                            </td>

                            <td>{{ $present->check_out ? $present->working_hours_frmtd : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                            <td colspan="5" class="text-center">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
