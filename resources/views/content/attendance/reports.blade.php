@extends('layouts.layoutMaster')

@section('title', lang('Daily Report'))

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
  .sticky-cols-container {
      overflow-x: auto;
  }

  .sticky-cols-table th,
  .sticky-cols-table td {
      white-space: nowrap;
  }

  .sticky-cols-table th.sticky,
  .sticky-cols-table td.sticky {
      position: sticky;
      left: 0;
      background-color: #fff; /* Adjust as needed */
      z-index: 2; /* Ensure it's above other columns */
  }
  .sticky-cols-table th.sticky-1,
  .sticky-cols-table td.sticky-1 {
      position: sticky;
      left: 35px;
      background-color: #fff; /* Adjust as needed */
      z-index: 2; /* Ensure it's above other columns */
  }
  table thead th {
      padding: 3px;
      position: sticky;
      top: 0;
      z-index: 1;
      width: 25vw;
      background: white;
  }
</style>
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
      <a href="{{ route('attendance.reports-daily') }}">{{ lang('Present Report') }}</a>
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
        <button type="submit" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="{{ lang('search') }}"><i class="fas fa-search"></i></button>
        @permission('sipres.present.reports')
          <a class="btn btn-sm btn-success" href="{{ route('attendance.reports-excel') }}?date_start={{ request('date_start', date('Y-m-d',strtotime('-1 months'))) }}&date_end={{ request('date_end', date('Y-m-d')) }}" data-bs-toggle="tooltip" title="{{ lang('download') }}"><i class="fas fa-download"></i></a>
        @endpermission
        <a class="btn btn-sm btn-info" href="{{ route('attendance.reports-daily') }}" data-bs-toggle="tooltip" title="{{ lang('reload') }}"><i class="fas fa-sync-alt"></i></a>
      </div>
    </form>
  </div>
</div>
<div class="card">
  <div class="card-body">
    <div class="table-responsive sticky-cols-container">
      <table class="table table-bordered table-sm table-hover sticky-cols-table">
          <thead>
              <tr>
                  <th class="align-middle text-center sticky" width="5px">No</th>
                  <th class="align-middle text-center sticky-1">{{ lang('Employee') }}</th>
                  @foreach ($response->dates as $date)
                      <th class="align-middle text-center">{{ date('d-m-y', strtotime($date->date)) }}</th>
                  @endforeach
                  <th class="align-middle text-center text-wrap">{{ lang('Total Work Hours') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Absent') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Business Trip') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Leave') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Full Board') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Full Day') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Meeting in Office') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Permission') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Sick Leave') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Overtime') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Holiday') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Present') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Total Overall') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Meal Allowances per Day') }}</th>
                  <th class="align-middle text-center text-wrap">{{ lang('Received Meal Allowances per Day') }}</th>
              </tr>
          </thead>
          <tbody>
              @php
                  $food_money = setting()->food_money;
              @endphp
              @foreach ($response->data as $user)
                  @php
                      $total_working_hours = 0;
                      $total_absents = 0;
                      $total_perjadin = 0;
                      $total_cuti = 0;
                      $total_fullboard = 0;
                      $total_fullday = 0;
                      $total_meeting_in_office = 0;
                      $total_izin = 0;
                      $total_sakit = 0;
                      $total_lembur = 0;
                      $total_kehadiran = 0;
                      $total_presents = 0;
                      $total_libur = 0;
                      $total = 0;
                      $received_food_money = 0;
                  @endphp
                  <tr>
                      <td class="p-2 sticky align-middle" width="5px">{{ no($response, $loop) }}</td>
                      <td class="p-2 sticky-1 align-middle" style="text-wrap: wrap">
                          <div class="media align-items-center">
                              <div class="media-body">
                                  <a href="{{ route('presents.user', $user->username) }}" class="name mb-0 text-sm">{{ $user->name }}</a><br>
                                  <span class="name mb-0 text-muted" style="font-size: 10pt">{{ $user->nrp }}</span><br>
                                  <span class="name mb-0 d-block" style="font-size: 10pt">{{ ucwords(strtolower($user->position)) }}</span>
                              </div>
                          </div>
                      </td>
                      @foreach ($response->dates as $date)
                          <td class="p-2 align-middle text-center">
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
                                      if ($present->present_status_id == 1) {
                                          $total_absents += 1;
                                      }
                                      if ($present->present_status_id == 2) {
                                          $total_cuti += 1;
                                      }
                                      if ($present->present_status_id == 3) {
                                          $total_perjadin += 1;
                                      }
                                      if ($present->present_status_id == 4) {
                                          $total_fullboard += 1;
                                      }
                                      if ($present->present_status_id == 5) {
                                          $total_fullday += 1;
                                      }
                                      if ($present->present_status_id == 15) {
                                          $total_meeting_in_office += 1;
                                      }
                                      if ($present->present_status_id == 6) {
                                          $total_izin += 1;
                                      }
                                      if ($present->present_status_id == 7) {
                                          $total_lembur += 1;
                                      }
                                      if ($present->present_status_id == 8) {
                                          $total_libur += 1;
                                      }
                                      if ($present->present_status_id == 10) {
                                          $total_sakit += 1;
                                      }
                                      if (!in_array($present->present_status_id, [7,8])) {
                                        $total += 1;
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
                                      if (!$date->is_holiday) {
                                          $total += 1;
                                          $total_absents += 1;
                                      }
                                  }
                              @endphp
                              {{ $present_status ? $present_status->status : ($date->is_holiday ? 'L' : 'TK') }}
                          </td>
                      @endforeach
                      <td class="p-2 align-middle text-end">{{ floor($total_working_hours / 3600) }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_absents }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_perjadin }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_cuti }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_fullboard }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_fullday }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_meeting_in_office }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_izin }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_sakit }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_lembur }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_libur }}</td>
                      <td class="p-2 align-middle text-end">{{ $total_presents }}</td>
                      <td class="p-2 align-middle text-end">{{ $total }}</td>
                      <td class="p-2 align-middle text-end">{{ number_format($food_money, 0, ',', '.') }}</td>
                      <td class="p-2 align-middle text-end">{{ number_format($received_food_money, 0, ',', '.') }}</td>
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
<div class="card my-3">
  <div class="card-body">
      <h3>Present Status</h4>
      <table>
          @foreach ($response->present_statuses as $present_status)
              <tr>
                  <td>{{ $present_status->status }}</td>
                  <td width="5px">:</td>
                  <td>{{ $present_status->name }}</td>
              </tr>
          @endforeach
      </table>
  </div>
</div>
@endsection
