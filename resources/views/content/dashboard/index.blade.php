@extends('layouts/layoutMaster')
@section('title', lang('Home'))

@section('vendor-style')

@endsection

@section('vendor-script')
@endsection

@section('page-script')
<script>
  sortable();
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item active">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
  </ol>
</nav>
<div class="card mb-3">
    <div class="card-body">
      <span class="fs-3">Welcome to Employee Application</span>
      <p style="text-align:justify ">Application to manage main data for Education Staff and Lecturer employees at the Indonesian International Islamic University. This application includes personal data, employee work location, employment status, personal documents, filling in daily performance reports, and submitting leave and official travel documents. To use this application, we will immediately enter the method.</p>
    </div>
</div>
@role('Admin OKH')
<div class="row justify-content-center">
  @foreach ($response->present_by_status as $item)
  <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6 mb-4">
    <div class="card">
      <div class="card-body text-center">
        <div class="avatar avatar-md mx-auto mb-3">
          {{-- <span class="avatar-initial rounded-circle bg-label-info"></span> --}}
          {!! $item->icon !!}
        </div>
        <span class="d-block mb-1 text-nowrap">{{ $item->name }}</span>
        <h2 class="mb-0">{{ $item->count }}</h2>
      </div>
    </div>
  </div>
  @endforeach
</div>
<div class="card">
  <div class="card-header">
    <h5 class="m-0 pt-1 font-weight-bold float-left">{{ lang('Attendance') }}</h5>
  </div>
  <div class="card-body">
    <form class="mb-4">
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">{{ lang('Date') }}</label>
        <div class="col-sm-10">
          <input type="date" class="form-control" name="date" id="date" value="{{ request('date', date('Y-m-d')) }}">
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">{{ lang('Search') }}</label>
        <div class="col-sm-10">
          <input type="search" class="form-control" name="q" id="q" placeholder="Search ..." value="{{ request('q') }}">
        </div>
      </div>
      <div class="text-end">
          <button class="btn btn-outline-primary btn-loading" type="submit" style="z-index: 0;">
              <i class="fas fa-search"></i>
          </button>
          <a target="_blank" href="" class="btn btn-success" data-toggle="tooltip" title="Export Excel"><i class="fas fa-download"></i></a>
          <a href="" class="btn btn-outline-info btn-loading" data-toggle="tooltip" title="Reset"><i class="fas fa-undo"></i></a>
      </div>
    </form>
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover">
          <thead>
              <tr>
                  <th>{{ lang('NRP') }}</th>
                  <th>
                      {{ lang('Name') }}
                  </th>
                  <th><a class="th-link text-body" href="#" data-sort="present_status_id">{{ lang('Status') }}</a></th>
                  <th><a class="th-link text-body" href="#" data-sort="check_in">{{ lang('Check In') }}</a></th>
                  <th><a class="th-link text-body" href="#" data-sort="check_out">{{ lang('Check Out') }}</a></th>
                  <th>{{ lang('Working Hours') }}</th>
              </tr>
          </thead>
          <tbody>
              @forelse ($response->data as $present)
                  <tr>
                      <td><a href="{{ route('presents.user', $present->user_id) }}">{{ $present->user->username }}</a></td>
                      <td>{{ $present->user->name }}</td>
                      <td>{{ $present->present_status->name }}</td>
                      @if ($present->check_in)
                          <td>{{ date('H:i:s', strtotime($present->check_in)) }}</td>
                      @else
                          <td>-</td>
                      @endif
                      @if($present->check_out)
                          <td>{{ date('H:i:s', strtotime($present->check_out)) }}</td>
                          <td>{{ $present->working_hours_frmtd }}</td>
                      @else
                          <td>-</td>
                          <td>-</td>
                      @endif
                  </tr>
              @empty
                  <tr>
                      <td colspan="6" class="text-center">{{ lang('No Data Available') }}</td>
                  </tr>
              @endforelse
          </tbody>
      </table>
  </div>
  @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>
@endrole
@endsection
