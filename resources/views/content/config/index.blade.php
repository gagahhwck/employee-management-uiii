@extends('layouts.layoutMaster')

@section('title', lang('Attendance Config'))
@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    ajax_remove('.delete-config', (response) => location.reload());

    $('#apply-to-all').on('click', function() {
      $('#applyToAllModal').modal('show');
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
      <a href="{{ route('attendance.configuration') }}">{{ lang('Attendance Config') }}</a>
    </li>
  </ol>
</nav>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Attendance Config') }}
      </h5>
    </div>
    <div>
      <form>
        <div class="input-group">
          <input type="text" name="q" id="q" class="form-control" placeholder="{{ lang('Search') }}" value="{{ request('q') }}">
          <button class="btn btn-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
          @permission('sipres.setting-present.store')
            <a class="btn btn-primary" href="{{ route('attendance.configuration.create') }}"><i class="fa-solid fa-plus"></i></a>
            {{-- <button class="btn btn-outline-facebook" id="apply-to-all" type="button"><i class="fa-solid fa-users-gear"></i></button> --}}
          @endpermission
        </div>
      </form>
    </div>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>{{ lang('Employee') }}</th>
          <th>{{ lang('Check In Range') }}</th>
          <th>{{ lang('Check Out Range') }}</th>
          <th>{{ lang('Day') }}</th>
          <th>{{ lang('Start Break Time') }}</th>
          <th>{{ lang('End Break Time') }}</th>
          <th>{{ lang('Work System Type') }}</th>
          <th>{{ lang('Daily meal compensation') }}</th>
          <th>{{ lang('Action') }}</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($response->data as $setting)
        <tr>
          <td>{{ $setting->user->mapping_employee_user->employee->fullname ?? '-' }}</td>
          <td>{{ date('H:i',strtotime($setting->start_check_in)) }} - {{ date('H:i',strtotime($setting->end_check_in)) }}</td>
          <td>{{ date('H:i',strtotime($setting->start_check_out)) }} - {{ date('H:i',strtotime($setting->end_check_out)) }}</td>
          <td>{{ $setting->day ? hari($setting->day) : lang('Day Not Configure') }}</td>
          <td>{{ date('H:i',strtotime($setting->break_time_start)) }}</td>
          <td>{{ date('H:i',strtotime($setting->break_time_end)) }}</td>
          <td>{{ $setting->is_wfa == '0' ? 'WFO' : 'WFA' }}</td>
          <td>{{ number_format($setting->food_money) }}</td>
          <td>
            @permission('sipres.setting-present.store')
              <a class="btn px-1" href="{{ route('attendance.configuration.edit', $setting->id) }}"><i class="text-warning fa-solid fa-pen-to-square"></i></a>
            @endpermission
            @permission('sipres.setting-present.destroy')
              <button class="btn px-1 delete-config" data-url="{{ api_url('sipres', '/setting-present/'.$setting->id) }}"><i class="text-danger fa-solid fa-trash"></i></button>
            @endpermission
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center">{{ lang('Data not found') }}</td>
        </tr>
        @endforelse
      </tbody>
    </table>
    <div class="card-footer">
      @include('_partials.pagination', ['paginator' => $response])
    </div>
  </div>
</div>

{{-- <div class="modal fade" id="applyToAllModal" tabindex="-1" aria-labelledby="applyToAllModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="applyToAllModalLabel">{{ lang('Apply to All') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
        <button type="button" class="btn btn-primary">{{ lang('Save changes') }}</button>
      </div>
    </div>
  </div>
</div> --}}
@endsection
