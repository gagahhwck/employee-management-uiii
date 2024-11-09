  {{-- BANK --}}
  <div class="d-flex justify-content-between align-items-baseline">
    <div>
      <h5>
          {{ lang('Bank') }}
      </h5>
    </div>
    <div>
      <form>
          <div class="input-group">
            <button
                type="button" class="btn btn-sm btn-primary add-bank"
                data-bs-toggle="modal"
                data-id="{{ $data->employee_identity_number }}"
                data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}"
                data-bs-target="#modalBank">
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
                <th>{{ lang('Bank Name') }}</th>
                <th>{{ lang('Account Number') }}</th>
                <th>{{ lang('Owner Name') }}</th>
                <th class="text-center">{{ lang('Main Status') }}</th>
                <th class="text-center">{{ lang('Active Status') }}</th>
                <th class="text-center">{{ lang('Approval Status') }}</th>
                <th>{{ lang('Action') }}</th>
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($bank as $item)
          <tr>
            <td>{{ $item->bank_name }}</td>
            <td>{{ $item->account_number }}</td>
            <td>{{ $item->account_name }}</td>
            <td class="text-center">
              {!! $item->main_priority_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td class="text-center">
              {!! $item->active_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td class="text-center">
              {!! $item->approvement_status == 1 ? '<span class="badge bg-success"><i class="fa-solid fa-check"></i></span>' : '<span class="badge bg-danger"><i class="fa-solid fa-x"></i></span>'!!}
            </td>
            <td>
              <button
                type="button" class="btn edit-bank"
                data-bs-toggle="modal"
                data-employee_bank_id="{{ $item->employee_bank_id }}"
                data-id="{{ $data->employee_identity_number }}"
                data-bank_id="{{ $item->bank_id }}"
                data-bank_name="{{ $item->bank_name }}"
                data-account_number="{{ $item->account_number }}"
                data-account_name="{{ $item->account_name }}"
                data-main_priority_status="{{ $item->main_priority_status }}"
                data-document_id="{{ $item->document_id }}"
                data-permission="{{ hasPermission('old-admin-sdm') ? 1 : 0 }}"
                data-bs-target="#modalBank">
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
      <button class="btn btn-sm btn-primary btn-prev" data-id="3" type="button">{{ lang('Back') }}</button>
      <a class="btn btn-sm btn-secondary" href="{{ route('employee-data.data-pegawai') }}">{{ lang('Close') }}</a>
      <button class="btn btn-sm btn-primary btn-next" data-id="5" type="button">{{ lang('Next') }}</button>
    </div>
  </div>

{{-- BANK MODAL --}}
@include('content.employees.modals.bank-modal')
