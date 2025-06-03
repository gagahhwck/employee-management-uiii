
<div class="row justify-content-center">
  @foreach ($response->present_by_status as $item)
    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6 mb-4">
      <div class="card">
        <div class="card-body text-center">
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
          <div class="input-group">
            <input type="search" class="form-control" name="q" id="q" placeholder="Search ..." value="{{ request('q') }}">
            <input type="hidden" name="tab" value="attendance">
            <button class="btn btn-outline-primary btn-loading" type="submit" style="z-index: 0;">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </div>
    </form>
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover" >
          <thead>
              <tr>
                  <th>{{ lang('Employee') }}</th>
                  <th><a class="th-link text-body" href="#" data-sort="present_status_id">{{ lang('Status') }}</a></th>
                  <th><a class="th-link text-body" href="#" data-sort="check_in">{{ lang('Check In') }}</a></th>
                  <th><a class="th-link text-body" href="#" data-sort="check_out">{{ lang('Check Out') }}</a></th>
                  <th>{{ lang('Working Hours') }}</th>
              </tr>
          </thead>
          <tbody>
              @forelse ($response->data as $present)
                <tr>
                  <td>
                      <div class="d-inline-flex">
                          @if (hasPermission('ema.admin-photo-attendance'))
                            <a href="{{ $present->photo_url ? minio_url($present->photo_url) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="avatar me-3">
                              <img alt="Image placeholder" src="{{ $present->photo_url ? minio_url($present->photo_url) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" class="rounded-circle" style="object-fit:cover; object-position: top">
                            </a>
                          @endif
                          <div>
                              <a class="mb-0" href="{{ hasPermission('ema.employee-attendance-edit') ? route('presents.user', $present->user->username) : '#' }}" title="Click to Detail" data-bs-toggle="tooltip">
                                  {{ $present->user->name }}
                              </a>
                              <div class="name mb-0 text-muted" style="font-size: 10pt">{{ $present->user->mapping_employee_user?->employment_status_history?->employee_identify_number ?? '-' }}</div>
                          </div>
                      </div>
                  </td>
                  <td>{{ $present->present_status->name ?? "" }}</td>
                  @if ($present->check_in)
                      <td>
                        <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ str_replace('[', '', str_replace(']','', $present->point_check_in)) }}">
                          {{ date('H:i:s', strtotime($present->check_in)) }}
                        </a>
                      </td>
                  @else
                      <td>-</td>
                  @endif
                  @if($present->check_out)
                      <td>
                        <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ str_replace('[', '', str_replace(']','', $present->point_check_out)) }}">
                          {{ date('H:i:s', strtotime($present->check_out)) }}
                        </a>
                      </td>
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
