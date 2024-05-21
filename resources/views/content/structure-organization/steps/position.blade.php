<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Position List') }}
        </h5>
    </div>
    <div>
      <form>
        <div>
          <button
              type="button" class="btn btn-sm btn-primary add-position"
              data-bs-toggle="modal"
              data-bs-target="#positionModal">
              <i class="fas fa-plus"></i> {{ lang('Add Position') }}
          </button>
        </div>
      </form>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover table-striped" id="table-position">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('Position Name') }}</th>
            <th>{{ lang('Position Parent') }}</th>
            <th>{{ lang('Parent Structure') }}</th>
            <th>{{ lang('Active Status') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($response_data as $item)
          <tr>
            <td>{{ no($response_data, $loop) }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->parentname ?? '-' }}</td>
            <td>{{ $item->worklocationname ?? '-' }}</td>
            <td class="text-center">
              {!! $item->positionactivestatus == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td>
              <button type="button" class="btn px-1 edit-jobdesc"
                data-bs-toggle="modal"
                data-bs-target="#jobDescriptionModal"
                data-position_id="{{ $item->positionid }}"
                title="{{ lang('Edit Job Description') }}">
                <i class="text-info fa-solid fa-list"></i>
              </button>
              <button type="button" class="btn px-1 edit-position"
                data-bs-toggle="modal"
                data-bs-target="#positionModal"
                data-category="{{ $item->category }}"
                data-id="{{ $item->positionid }}"
                data-name="{{ $item->name }}"
                data-desc="{{ $item->desc }}"
                data-work_location_id="{{ $item->worklocationid }}"
                data-work_location_name="{{ $item->worklocationname }}"
                data-parent_id="{{ $item->positionparentid }}"
                data-parent_name="{{ $item->parentname }}"
                data-prev_id="{{ $item->positionprevid }}"
                data-prev_name="{{ $item->positionprevname }}"
                data-main_position_status="{{ $item->positionmainstatus }}"
                data-tier_position="{{ $item->tier }}"
                data-date="{{ $item->startdate }}"
                data-org_ver_id="{{ request('id') }}"
                title="{{ lang('Edit Position') }}">
                <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="text-center">
      <button class="btn btn-sm btn-primary btn-prev" data-id="1" type="button">{{ lang('Back') }}</button>
      <a class="btn btn-sm btn-secondary" href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('Close') }}</a>
      <a class="btn btn-sm btn-success" href="{{ route('organizational-structure.data-sotk.index') }}">{{ lang('Finish') }}</a>
    </div>
  </div>
</div>

@include('content.structure-organization.modals.position-modal')
@include('content.structure-organization.modals.job-desc-modal')
