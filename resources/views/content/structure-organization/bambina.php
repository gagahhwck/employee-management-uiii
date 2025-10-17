<div class="card">
  {{-- <div class="card-body">
    <div class="row">
      <div class="col-md-2 text-center align-content-around">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p>{{ $personal->identify_number ?? 'No NRP yet'}}</p>
        <p>{{ $personal->positionname ?? lang('No Position yet') }}</p>
        <div class="d-inline-block mb-2">
          {{ $personal->employee_status ?? lang('No Employee Classification yet') }}
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
    </div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#nav-positions">{{ lang('Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#nav-chart">{{ lang('Chart') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="nav-positions" role="tabpanel">
          <table class="table table-hover table-striped" id="table-position-history">
            <thead class="table-maritime">
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Position') }}</th>
                <th>{{ lang('Position Type') }}</th>
                <th>{{ lang('Work Location') }}</th>
                <th>{{ lang('Work Start Date') }}</th>
                <th>{{ lang('Active Status') }}</th>
                <th>{{ lang('Action') }}</th>
              </tr>
            </thead>
            {{-- <tbody>
              @foreach ($response as $item)
              <tr>
                <td>{{ no($response, $loop) }}</td>
                <td>{{ $item->positionname }}</td>
                <td>{{ $item->positiontypename ?? '-' }}</td>
                <td>{{ $item->worklocationname }}</td>
                <td>{{ date('d M Y', strtotime($item->positionstartdate)) }} - {{ $item->positionenddate != null ? date('d M Y', strtotime($item->positionenddate)) : lang('Now') }}</td>
                <td>{!! $item->positionhistoryactivestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}</td>
                <td>
                  <button class="btn detail-position"
                  data-employee_indentity="{{ $item->employeeidentitynumber }}"
                  data-position_history_id="{{ $item->positionhistoryid }}"
                  data-position_id="{{ $item->positionid }}">
                    <i class="text-info fas fa-info-circle"></i>
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody> --}}
          </table>
        </div>
        <div class="tab-pane fade" id="nav-chart" role="tabpanel">
          <div id="chart-container"></div>
        </div>
      </div>
    </div>
  </div>
</div>
