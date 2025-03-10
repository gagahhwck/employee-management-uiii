@extends('layouts/layoutMaster')

@section('title', lang('Yearly Report'))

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
      <a href="{{ route('attendance.reports-yearly') }}">{{ lang('Present Report') }}</a>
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
        <label class="col-sm-1 col-form-label">Year</label>
        <div class="col-sm-11">
          <input class="form-control" type="number" name="year" id="year" value="{{ request('year', date('Y')) }}">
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
        <a class="btn btn-sm btn-success" href="{{ route('attendance.reports-excel-yearly') }}?year={{ request('year', date('Y')) }}" data-bs-toggle="tooltip" title="{{ lang('download') }}"><i class="fas fa-download"></i></a>
        <a class="btn btn-sm btn-info" href="{{ route('attendance.reports-yearly') }}" data-bs-toggle="tooltip" title="{{ lang('reload') }}"><i class="fas fa-sync-alt"></i></a>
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
            <th>{{ lang('Total Not present') }}</th>
            <th>{{ lang('Total Present') }}</th>
            <th>{{ lang('Total Late') }}</th>
            <th>{{ lang('Total Combine') }}</th>
            {{-- @foreach ($response->present_statuses as $present_status)
              <th class="align-middle text-center text-wrap">{{ lang('Total') }} {{ lang($present_status->name) }}</th>
            @endforeach --}}
            <th class="align-middle text-center text-wrap">{{ lang('Total Overall') }}</th>
          </tr>
        </thead>
        <tbody>
          @php
            $total_not_present = 0;
            $total_present = 0;
            $total_late = 0;
            $total_combine = 0;
            $total = 0;
          @endphp
          @foreach ($response->data as $user)
            @foreach ($user->presents as $present)
              @php
                if ($present->name == 'Tanpa Keterangan') {
                  $total_not_present += $present->count;
                }
                if ($present->name == 'Masuk') {
                  $total_present += $present->count;
                }
                if ($present->name == 'Telat') {
                  $total_late += $present->count;
                }
                if (!in_array($present->name, ['Cuti', 'Dinas Luar (Perjadin)', 'Full Board', 'Izin', 'Full Day','Lembur'])) {
                  $total_combine += $present->count;
                }
                if (!in_array($present->status, ['L', 'LM'])) {
                    $total += $present->count;
                  }
              @endphp
            @endforeach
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
              <td>{{ $total_not_present }}</td>
              <td>{{ $total_present }}</td>
              <td>{{ $total_late }}</td>
              <td>{{ $total_combine }}</td>
              <td>{{ $total }}</td>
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
