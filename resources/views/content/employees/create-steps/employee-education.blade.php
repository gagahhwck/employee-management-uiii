  {{-- EDUCATION --}}
  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Education') }}
      </h5>
    </div>
    <div>
      <form>
          <div class="input-group">
            <button
                type="button" class="btn btn-sm btn-primary add-education"
                data-bs-toggle="modal"
                data-id="{{ request('identity_card_number') }}"
                data-employee_name="{{ $employee[0]->name ?? '' }}"
                {{-- data-fullname-edu="{{ strtoupper($data->name) }}"
                data-front-title="{{ $data->fronttitle }}"
                data-back-title="{{ $data->backtitle }}" --}}
                data-bs-target="#educationModal">
                  <i class="fas fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
      </form>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table">
        <thead class="table-dark">
            <tr>
                <th>{{ lang('Institution') }}</th>
                <th>{{ lang('Study Program') }}</th>
                <th>{{ lang('Final Score') }}</th>
                <th>{{ lang('Start Date') }}</th>
                <th>{{ lang('End Date') }}</th>
                <th>{{ lang('Duration') . ' ('. lang('Years') . ')' }}</th>
                <th class="text-center">{{ lang('Approval Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($educations as $item)
          <tr>
            <td>{{ $item->school_name }}</td>
            <td>{{ $item->program_name }}</td>
            <td>{{ $item->final_score }}</td>
            <td>{{ date('d-F-Y', strtotime($item->start_date)) }}</td>
            <td>{{ date('d-F-Y', strtotime($item->end_date)) }}</td>
            <td>{{ $item->durasi }}</td>
            <td class="text-center">
              {!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td>
              <button
                type="button" class="btn edit-education"
                data-employee="{{ request('identity_card_number') }}"
                data-url_education="{{ api_url('/2e029f22248e8141d6cdb669198d51be/'.$item->employee_identity_number) }}"
                data-url_education_doc="{{ api_url('/4d445686022c1896439b81fd6fb2a6c5/'.$item->employee_identity_number) }}"
                data-action="{{ api_url('/8fc9070f7524bd116db7d089a3e605dc') }}"
                data-bs-toggle="modal" data-bs-target="#educationModal">
                <i class="text-warning fas fa-pen"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td class="text-center" colspan="8">{{ lang('No Data Available') }}</td>
          </tr>
          @endforelse
        </tbody>
    </table>
    <div class="text-center">
      <button class="btn btn-sm btn-primary btn-prev" data-id="2" type="button">{{ lang('Back') }}</button>
      <button class="btn btn-sm btn-primary btn-next" data-id="4" type="button">{{ lang('Next') }}</button>
    </div>
  </div>

{{-- EDUCATION MODAL --}}
@include('content.employees.create-steps.modals.education-modal')
