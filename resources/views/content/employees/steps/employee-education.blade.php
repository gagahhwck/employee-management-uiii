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
                data-id="{{ $data->employee_identity_number }}"
                data-employee_name="{{ $data->fullname }}"
                data-bs-target="#educationModal">
                  <i class="fas fa-plus"></i> {{ lang('Add Data') }}
            </button>
          </div>
      </form>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-striped table-hover">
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
              {!! $item->approval_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td>
              <button
                type="button" class="btn edit-education"
                data-id="{{ $data->employee_identity_number }}"
                data-education_history_id="{{ $item->education_history_id }}"
                data-education_program_id="{{ $item->education_program_id }}"
                data-education_category="{{ $item->education_categories_id }}"
                data-program_name="{{ $item->program_name }}"
                data-school_id="{{ $item->school_id }}"
                data-school_name="{{ $item->school_name }}"
                data-final_score="{{ $item->final_score }}"
                data-start_date="{{ date('Y-m-d', strtotime($item->start_date)) }}"
                data-end_date="{{ date('Y-m-d', strtotime($item->end_date)) }}"
                data-approval_status="{{ $item->approval_status }}"
                data-approval_date="{{ date('d m Y', strtotime($item->approved_date)) }}"
                data-approval_comment="{{ $item->approval_comment }}"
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
      <a class="btn btn-sm btn-secondary" href="{{ route('employee-data.data-pegawai') }}">{{ lang('Close') }}</a>
      <button class="btn btn-sm btn-primary btn-next" data-id="4" type="button">{{ lang('Next') }}</button>
    </div>
  </div>

{{-- EDUCATION MODAL --}}
@include('content.employees.modals.education-modal')
