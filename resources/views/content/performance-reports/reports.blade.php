@extends('layouts.layoutMaster')

@section('title', 'Reports')

@section('vendor-style')
  <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
  <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
  <script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script>
  $(document).ready(function(){
    $('#unit').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.name,
              text: item.name,
          }
        })
    }));

    $('#employee').select2(data_select2({
      placeholder: 'Select',
      url: "{{ config('api.ema') }}" + '/employees?include=mapping_employee_user.user&active_status=1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.mapping_employee_user.user.username,
              text: item.fullname,
          }
        })
    }));

    $('.daily-activities').click(function(){
      let id = $(this).data('id');
      $.get("{{ config('api.lkh') }}" + '/performance-reports/' + id, function(response){
        $('#result').html('');
        response.data.activities.map(function(item){
          $('#result').append(`
            <tr>
              <td>${item.activity ?? '-'}</td>
              <td>${item.volume ?? '-'}</td>
              <td class="text-break" style="word-break: break-word;">${item.description ?? '-'}</td>
              <td>${item.attachment ? '<a href="'+storage_url(item.attachment)+'" data-fancybox>File</a>' : '-'}</td>
            </tr>
          `);
        });
        $('#activityModal').modal('show');
      });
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
                <a href="{{ route('performance-reports.index') }}">{{ lang('Daily Performance') }}</a>
            </li>
            <li class="breadcrumb-item active">
                <a href="{{ route('performance-reports.report') }}">{{ lang('Montly Reports') }} </a>
            </li>
        </ol>
    </nav>
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">{{ lang('Reports') }}</h4>
        <form class="d-flex w-50 gap-2" onchange="this.submit()">
          <select class="form-select" name="created_by" id="employee"></select>
          <select class="form-select" name="unit" id="unit"></select>
          <div class="input-group">
            <input class="form-control" type="month" name="date" value="{{ request()->date }}">
            <a class="btn btn-outline-secondary" href="{{ route('performance-reports.report') }}"><i class="fa-solid fa-rotate"></i></a>
          </div>
        </form>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>{{ lang('Employee') }}</th>
              <th>{{ lang('Date') }}</th>
              <th>{{ lang('Volume') }}</th>
              <th>{{ lang('Note') }}</th>
              <th>{{ lang('Status') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($response->data as $item)
            <tr>
              <td>{{ no($response,$loop) }}</td>
              <td>
                <div class="d-flex align-items-center">
                    <a class="me-2" href="{{ $item->create_by?->avatar ? minio_url($item->create_by?->avatar) : '/storage/noavatar.png' }}" data-fancybox>
                        <img src="{{ $item->create_by?->avatar ? minio_url($item->create_by?->avatar) : '/storage/noavatar.png' }}" alt="Profile Picture" class="profile-img" style="width: 50px; height: 50px;">
                    </a>
                    <div>
                        {{ isset($item->create_by) ? $item->create_by?->name : '' }}<br>
                        <span class="text-muted">{{ $item->create_by?->mapping_employee_user->employee->employment_status_history->employee_identify_number ?? '' }}</span><br>
                        <span class="text-muted" style="font-size: 12px">{{ $item->create_by?->mapping_employee_user->employee->position_history->position->detail_name ? ucwords(strtolower($item->create_by?->mapping_employee_user->employee->position_history->position->detail_name)) : '' }}</span>
                    </div>
                </div>
              </td>
              <td>{{ hari(date('N', strtotime($item->date))) }}, {{ tgl($item->date) }}</td>
              <td><button class="btn daily-activities {{ count($item->activities) == 0 ? 'disabled' : '' }}" data-id="{{ $item->id }}">{{ count($item->activities).' '.lang('activity') }}</button></td>
              <td>{{ $item->notes ?? '-' }}</td>
              <td>{!! $item->status_display !!}</td>
            </tr>
            @empty
            <tr>
              <td class='text-center' colspan="6">{{ lang('No Activites') }}</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer clearfix py-0">
        @include('_partials.pagination', ['paginator' => $response])
      </div>
    </div>

    <div class="modal fade" id="activityModal" tabindex="-1" aria-labelledby="activityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="activityModalLabel">{{ lang('Activities') }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>{{ lang('Activity') }}</th>
                      <th>{{ lang('Volume') }}</th>
                      <th>{{ lang('Description') }}</th>
                      <th>{{ lang('Attachment') }}</th>
                    </tr>
                  </thead>
                  <tbody id="result">
                  </tbody>
                </table>
              </div>
              <div class="modal-footer">
                  <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
              </div>
            </div>
        </div>
    </div>
@endsection
