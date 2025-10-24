@extends('layouts.layoutMaster')

@section('title', lang('Reset Device'))

@section('vendor-style')

@endsection

@section('vendor-script')

@endsection

@section('page-style')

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
      <a href="javascript:void(0)">{{ lang('Employee Attendance') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('attendance.reset-device') }}">{{ lang('Reset Device') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div class="">
        <h5>
            {{ lang('Reset Device') }}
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
            </div>
        </form>
    </div>
  </div>
  <div class="card-table">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>{{ lang('Employee') }}</th>
                <th>{{ lang('NRP') }}</th>
                <th>{{ lang('Old Device') }}</th>
                <th>{{ lang('New Device') }}</th>
                <th>{{ lang('Created At') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($response->data as $result)
              <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $result->user?->mapping_employee_user?->employee?->fullname ?? '-' }}</td>
                  <td>{{ $result->user?->mapping_employee_user?->employee?->employment_status_history?->employee_identify_number ?? '-' }}</td>
                  <td>{{ $result->old_device ?? '-' }}</td>
                  <td>{{ $result->new_device ?? '-' }}</td>
                  <td>{{ date('d M Y', strtotime($result->created_at)) }}</td>
              </tr>
              @empty
                  <tr>
                      <td colspan="7" class="text-center">{{ lang('No Data Available') }}</td>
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
                  <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">{{ lang('Close') }}</button>
              </div>
          </form>
      </div>
  </div>
</div>
@endsection
