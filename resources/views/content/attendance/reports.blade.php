@extends('layouts/layoutMaster')

@section('title', lang('Present Report'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employee Absents') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('absents.reports') }}">{{ lang('Present Report') }}</a>
    </li>
  </ol>
</nav>
<div class="card mb-3 shadow-none">
  <div class="card-header">
    <div>
      <h5>
        {{ lang('Present Report') }}
      </h5>
    </div>
  </div>
  <div class="card-body">
    <form>
      <div class="row mb-3">
        <label class="col-sm-1 col-form-label">Date</label>
        <div class="col-sm-11">
          <div class="row">
            <div class="col-sm-5">
              <input class="form-control" type="date" name="date_start" id="date_start" value="{{ request('date_start', date('Y-m-d',strtotime('-1 months'))) }}">
            </div>
            <div class="col-sm-1 align-content-around">
              To
            </div>
            <div class="col-sm-6">
              <input class="form-control" type="date" name="date_end" id="date_end" value="{{ request('date_end', date('Y-m-d')) }}">
            </div>
          </div>
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-1 col-form-label">Search</label>
        <div class="col-sm-11">
          <input class="form-control" type="text" name="q" id="q" placeholder="Search..." value="{{ request('q') }}">
        </div>
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="{{ lang('search') }}"><i class="fas fa-search"></i></button>
        <a class="btn btn-success" href="{{ route('attendance.reports-excel') }}?date_start={{ request('date_start', date('Y-m-d',strtotime('-1 months'))) }}&date_end={{ request('date_end', date('Y-m-d')) }}" data-bs-toggle="tooltip" title="{{ lang('download') }}"><i class="fas fa-download"></i></a>
        <a class="btn btn-info" href="{{ route('absents.reports') }}" data-bs-toggle="tooltip" title="{{ lang('reload') }}"><i class="fas fa-sync-alt"></i></a>
      </div>
    </form>
  </div>
</div>
<div class="card shadow-none">
  <div class="card-datatable">
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
              <tr>
                <th class="p-2 align-middle">{{ lang('No') }}</th>
                <th class="p-2 align-middle">{{ lang('Employee') }}</th>
                @foreach ($response->dates as $date)
                  <th class="p-2 align-middle">{{ date('d/m/y', strtotime($date->date)) }}</th>
                @endforeach
                <th class="p-2 align-middle text-end">{{ lang('Total Working Hours') }}</th>
                <th class="p-2 align-middle text-end">{{ lang('Total Present') }}</th>
                <th class="p-2 align-middle text-end">{{ lang('Meal Allowances per Day') }}</th>
                <th class="p-2 align-middle text-end">{{ lang('Received Meal Allowances per Day') }}</th>
              </tr>
            </thead>
            <tbody>
            @php
                $food_money = setting()->food_money;
            @endphp
            @foreach ($response->data as $user)
            @php
                $total_working_hours = 0;
                $total_presents = 0;
                $received_food_money = 0;
            @endphp
            <tr>
              <td class="p-2 text-center">{{ no($response, $loop) }}</td>
              <td class="align-middle" style="text-wrap: nowrap">
                  <div class="d-inline-flex">
                      <a href="{{ $user->avatar ? minio_url($user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="avatar me-3">
                          <img alt="Image placeholder" src="{{ $user->avatar ? minio_url($user->avatar) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" class="rounded-circle" style="">
                      </a>
                      <div>
                          <span class="name mb-0 text-sm">{{ $user->name }}</span><br>
                          <span class="name mb-0 text-muted" style="font-size: 10pt">{{ $user->username }}</span>
                      </div>
                  </div>
              </td>
              @foreach ($response->dates as $date)
                <td class="p-2 text-center">
                    @php
                        $present = array_filter($user->presents, function($present) use ($date) {
                            return $present->date == $date->date;
                        });
                        $present = array_values($present);

                        if (count($present) > 0) {
                            $present = $present[0];
                            $total_working_hours += $present->working_hours;
                            if ($present->present_status_id == 9 || $present->present_status_id == 11) {
                                $total_presents += 1;
                                $received_food_money += $food_money;
                            }
                        }

                        if (isset($present->present_status_id)) {
                            $present_status = array_filter($response->present_statuses, function($present_status) use ($present) {
                                return $present_status->id == $present->present_status_id;
                            });
                            $present_status = array_values($present_status);
                            $present_status = $present_status[0];
                        } else {
                            $present_status = null;
                        }
                    @endphp
                    {{ $present_status ? $present_status->status : '-' }}
                </td>
              @endforeach
              <td class="p-2 text-end">{{ floor($total_working_hours / 3600) }}</td>
              <td class="p-2 text-end">{{ $total_presents }}</td>
              <td class="p-2 text-end">{{ number_format($food_money, 0, ',', '.') }}</td>
              <td class="p-2 text-end">{{ number_format($received_food_money, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
  </div>
  <div class="card-footer">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>
@endsection
